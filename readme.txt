=== Ad Rotator ===
Contributors: kpumuk
Tags: ads, advertisements, widget, rotate, sidebar
Requires at least: 4.6
Requires PHP: 7.0
Tested up to: 7.2
Stable tag: 2.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A simple widget that shows a random ad, or any other piece of HTML, from a list you provide.

== Description ==

Ad Rotator is a simple WordPress widget that displays random HTML code from a list of HTML chunks separated with `<!--more-->`. Each time a page is generated, the widget picks one of the chunks. You can add as many Ad Rotator widgets as you like.

If your site uses a page cache, visitors see the same ad until the cached page is refreshed.

= Support =

If you have any suggestions, found a bug, or just wanted to say "thank you", feel free to email me at [kpumuk@kpumuk.info](mailto:kpumuk@kpumuk.info).

If you want to contribute code, see the *Development* section.

= Migrating from the AdRotator plugin =

AdRotator is a simple file-based ad rotation plugin that Angsuman Chakraborty developed a long time ago. It happens to have the same name as this plugin from WordPress' point of view, so clicking the upgrade link on your *Plugins* page could replace it with Ad Rotator. Your theme then fails with the error `'getad()' function is undefined`.

To fix it, update your theme to use the Ad Rotator widget. First, register a widget area in the `functions.php` file of your theme:

    add_action('widgets_init', function () {
      register_sidebar(array(
        'name' => 'Ad area',
        'id' => 'ad-area',
        'before_widget' => '',
        'after_widget' => '',
        'before_title' => '',
        'after_title' => ''
      ));
    });

Then find all calls to the `getad` function in your theme, and replace each of them with this one:

    dynamic_sidebar('ad-area');

You can replace `ad-area` with any name that suits you, as long as it is the same in both places.

Finally, open the *Appearance > Widgets* page in *Site Admin* and add an Ad Rotator widget to the new area. In AdRotator files every line is a separate ad. In the Ad Rotator widget, separate ads with `<!--more-->`, so each of them may contain more than one line.

Sorry for the confusion!

== Installation ==

1. Install **Ad Rotator** from the *Plugins > Add Plugin* page in *Site Admin*, or unpack the plugin files to the `wp-content/plugins/ad-rotator` directory.
2. Activate **Ad Rotator** on the *Plugins* page.
3. Go to the *Appearance > Widgets* page and add as many Ad Rotator widgets to your sidebars as you wish. Separate HTML chunks with `<!--more-->` and save your changes.

The *Widgets* page is available only when your theme has widget areas. Block themes usually do not have them.

== Frequently Asked Questions ==

= How do I enter several ads in a single text box? =

Separate your ads with `<!--more-->`.

= How many ads can one widget handle? =

There is no limit.

= Can I use Google AdSense code as one of my ads? =

Yes, you can use any HTML, including ad network scripts, if your account is allowed to post unfiltered HTML. Administrators are by default, except on multisite networks, where only super admins are. For everyone else, WordPress removes scripts and other unsafe code when the widget is saved.

= WordPress shows the `'getad()' function is undefined` error =

See *Migrating from the AdRotator plugin* in the plugin description.

== Screenshots ==

1. Ad Rotator widget configuration.
2. Sidebar with Ad Rotator widgets.

== Changelog ==

= 2.0.5 (December 30, 2026) =
* The plugin can now be translated on WordPress.org.
* The plugin now requires WordPress 4.6 or newer.

= 2.0.4 (December 30, 2026) =
* Fixed fatal error on PHP 8 caused by the old PHP 4 style constructor (Isuru Ratnayake).
* Register the widget on `widgets_init` so it is available to sidebars.
* Replaced deprecated `attribute_escape()` with `esc_attr()`.
* Fixed backslashes added to ads saved by users who are not allowed to post unfiltered HTML. Ads that already have them need to be corrected and saved again.
* Fixed PHP warnings logged when a widget has no settings yet, and errors logged when the plugin file is requested directly.
* The plugin now requires WordPress 2.9 and PHP 7.0 or newer.
* Corrected the instructions for migrating from the AdRotator plugin.

= 2.0.3 (July 30, 2009) =
* Fixed problem with backslashes appearing inside HTML (thanks to Maxx Kremer).

= 2.0.2 (July 29, 2009) =
* Added section *Migrating from AdRotator plugin* in readme.txt.

= 2.0.1 (July 29, 2009) =
* Fixed Installation section in readme.txt.
* Filter out HTML when user has no rights to edit unfiltered HTML.

= 2.0.0 (July 29, 2009) =
* Completely rewritten using new WordPress 2.8 widgets API.
* Readme file and couple of screenshots added.

= 1.0.1 (March 31, 2007) =
* Plugin home page updated.

= 1.0.0 (May 1, 2006) =
* Initial plugin implementation.

== Development ==

The source code of this plugin is available in both Git and SVN:

* [GitHub](https://github.com/kpumuk/ad-rotator)
* [WordPress SVN repository](https://plugins.svn.wordpress.org/ad-rotator/)

Feel free to check it out, make your changes, and send me a pull request on GitHub. You can also email patches, suggestions, and bug reports to [kpumuk@kpumuk.info](mailto:kpumuk@kpumuk.info).
