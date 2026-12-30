<?php
/*
Ad Rotator WordPress integration tests
https://kpumuk.info/projects/wordpress-plugins/ad-rotator
*/

class WidgetWPTest extends WP_UnitTestCase
{
    public function set_up()
    {
        parent::set_up();

        register_sidebar(array('id' => 'ads', 'name' => 'Ads', 'before_widget' => '', 'after_widget' => ''));
        wp_set_current_user(self::factory()->user->create(array('role' => 'administrator')));
    }

    public function tear_down()
    {
        unregister_sidebar('ads');

        parent::tear_down();
    }

    public function test_saved_widget_shows_an_ad_in_its_sidebar()
    {
        $this->saveWidget('Sponsors', "<p>first ad</p>\n<!--more-->\n<p>second ad</p>");

        ob_start();
        dynamic_sidebar('ads');
        $html = ob_get_clean();

        $this->assertStringContainsString('Sponsors', $html);
        $this->assertSame(1, substr_count($html, '<p>first ad</p>') + substr_count($html, '<p>second ad</p>'));
        $this->assertStringNotContainsString('<!--more-->', $html);
    }

    public function test_newly_added_widget_without_settings_logs_nothing()
    {
        $messages = array();
        set_error_handler(function ($level, $message) use (&$messages) {
            $messages[] = $message;
            return true;
        });

        try {
            // The Widgets screen asks for the form and a preview before anything is saved.
            $request = new WP_REST_Request('POST', '/wp/v2/widget-types/ad_rotator/encode');
            $response = rest_do_request($request);
            the_widget('Ad_Rotator_Widget');
        } finally {
            restore_error_handler();
            $this->setOutputCallback('__return_empty_string');
        }

        $this->assertSame(200, $response->get_status());
        $this->assertSame(array(), $messages);
    }

    public function test_user_with_unfiltered_html_saves_ad_code_exactly()
    {
        $code = "<script>show(\"ad\", 'C:\\\\ads');</script>\n<!--more-->\n<iframe src=\"https://example.com/\"></iframe>";

        $this->assertSame($code, $this->saveWidget('', $code)['text']);
    }

    public function test_user_without_unfiltered_html_saves_quotes_and_backslashes_exactly()
    {
        $this->denyUnfilteredHtml();
        $code = "<a href=\"https://example.com/\">it's C:\\ads</a>\n<!--more-->\n<p>second</p>";

        $this->assertSame($code, $this->saveWidget('', $code)['text']);
    }

    public function test_user_without_unfiltered_html_cannot_save_scripts()
    {
        $this->denyUnfilteredHtml();

        $text = $this->saveWidget('', '<p>ad</p><!--more--><script>alert(1)</script><p>other</p>')['text'];

        $this->assertStringNotContainsString('<script', $text);
        $this->assertStringContainsString('<p>ad</p><!--more-->', $text);
    }

    public function test_form_escapes_saved_values()
    {
        $widget = new Ad_Rotator_Widget();
        $widget->_set(2);

        ob_start();
        $widget->form(array('title' => 'A "quoted" title', 'text' => '</textarea><script>alert(1)</script>'));
        $html = ob_get_clean();

        $this->assertStringContainsString('value="A &quot;quoted&quot; title"', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    private function denyUnfilteredHtml()
    {
        add_filter('user_has_cap', function ($capabilities) {
            $capabilities['unfiltered_html'] = false;
            return $capabilities;
        });
    }

    /**
     * Save a widget the way the Widgets screen does and return its stored settings.
     */
    private function saveWidget($title, $text)
    {
        $request = new WP_REST_Request('POST', '/wp/v2/widget-types/ad_rotator/encode');
        $request->set_param('number', 2);
        $request->set_param(
            'form_data',
            http_build_query(array('widget-ad_rotator' => array(2 => array('title' => $title, 'text' => $text))))
        );
        $encoded = rest_do_request($request);
        $this->assertSame(200, $encoded->get_status(), wp_json_encode($encoded->get_data()));

        $request = new WP_REST_Request('POST', '/wp/v2/widgets');
        $request->set_body_params(
            array(
                'id_base' => 'ad_rotator',
                'sidebar' => 'ads',
                'instance' => $encoded->get_data()['instance'],
            )
        );
        $response = rest_do_request($request);
        $this->assertSame(201, $response->get_status(), wp_json_encode($response->get_data()));

        $settings = get_option('widget_ad_rotator');
        $number = (int) substr($response->get_data()['id'], strlen('ad_rotator-'));

        return $settings[$number];
    }
}
