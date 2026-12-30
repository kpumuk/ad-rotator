<?php
/*
Ad Rotator plugin unit tests
https://kpumuk.info/projects/wordpress-plugins/ad-rotator
*/

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/test_helper.php';

class WidgetTest extends TestCase
{
    public function testRegistersWidgetOnWidgetsInit()
    {
        foreach ($GLOBALS['wp_actions']['widgets_init'] as $function) {
            call_user_func($function);
        }

        $widget = $GLOBALS['wp_registered_widget_classes']['Ad_Rotator_Widget'];
        $this->assertSame('ad_rotator', $widget->id_base);
        $this->assertSame('Ad Rotator', $widget->name);
    }

    public function testShowsOneAdAtATimeAndEventuallyAllOfThem()
    {
        $seen = array();
        for ($i = 0; $i < 200; $i++) {
            $seen[$this->render(array('title' => '', 'text' => "first\n<!--more-->\nsecond\n<!--more-->\nthird"))] = true;
        }
        ksort($seen);

        $this->assertSame(
            array(
                '[<div class="widget_ad_rotator">first</div>]',
                '[<div class="widget_ad_rotator">second</div>]',
                '[<div class="widget_ad_rotator">third</div>]',
            ),
            array_keys($seen)
        );
    }

    public function testShowsTitleInThemeMarkup()
    {
        $this->assertSame(
            '[<h2>Sponsors</h2><div class="widget_ad_rotator">ad</div>]',
            $this->render(array('title' => 'Sponsors', 'text' => 'ad'))
        );
    }

    public function testFiltersHtmlOnlyForUsersWhoCannotPostRawHtml()
    {
        $widget = new Ad_Rotator_Widget();
        $new = array('title' => '<b>Title</b>', 'text' => '<script>ad()</script>');

        $GLOBALS['wp_can_unfiltered_html'] = true;
        $trusted = $widget->update($new, array());
        $GLOBALS['wp_can_unfiltered_html'] = false;
        $restricted = $widget->update($new, array());

        $this->assertSame(array('title' => 'Title', 'text' => '<script>ad()</script>'), $trusted);
        $this->assertSame(array('title' => 'Title', 'text' => 'filtered:<script>ad()</script>'), $restricted);
    }

    private function render($instance)
    {
        $args = array(
            'before_widget' => '[',
            'after_widget' => ']',
            'before_title' => '<h2>',
            'after_title' => '</h2>',
        );

        ob_start();
        $widget = new Ad_Rotator_Widget();
        $widget->widget($args, $instance);

        return ob_get_clean();
    }
}
