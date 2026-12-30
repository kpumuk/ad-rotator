<?php
/*
WordPress stand-ins for the unit tests, which run without WordPress
*/

define('ABSPATH', dirname(__DIR__) . '/');

$GLOBALS['wp_actions'] = array();
$GLOBALS['wp_registered_widget_classes'] = array();
$GLOBALS['wp_can_unfiltered_html'] = false;

class WP_Widget
{
    public $id_base;
    public $name;

    // Both parameters are required, as in WordPress.
    public function __construct($id_base, $name, $widget_options = array(), $control_options = array())
    {
        $this->id_base = $id_base;
        $this->name = $name;
    }
}

function __($text) { return $text; }
function add_action($name, $function) { $GLOBALS['wp_actions'][$name][] = $function; }
function register_widget($class) { $GLOBALS['wp_registered_widget_classes'][$class] = new $class(); }
function apply_filters($name, $value) { return $value; }
function current_user_can($capability) { return 'unfiltered_html' === $capability && $GLOBALS['wp_can_unfiltered_html']; }
function wp_kses_post($text) { return 'filtered:' . $text; }

require_once dirname(__DIR__) . '/adrotator.php';
