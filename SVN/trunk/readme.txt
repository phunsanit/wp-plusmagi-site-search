=== PlusMagi Post Archives ===
Contributors: plusmagi
Tags: archives, select box, dropdown, post archives, monthly archives
Requires at least: 5.3
Tested up to: 7.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, clean-code WordPress plugin to display your monthly/yearly archives in a simple dropdown select box.

== Description ==

PlusMagi Post Archives provides a simple shortcode to display your post archives in a clean select box (dropdown). It is designed to be lightweight, fast, and easy to use.

Key features:
* Organized monthly archives grouped by year.
* Automatic redirect on selection using minimal Vanilla JS.
* Highly compatible with any WordPress theme.
* Developer-friendly clean code structure.

== Installation ==

1. Upload the `plusmagi-post-archives` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Use the shortcode `[plusmagi_archives]` in your posts or pages.

== Shortcode Usage ==

Use the following shortcode:
`[plusmagi_archives]`

Available attributes:
* `type`: 'monthly' (default), 'yearly', 'daily'.
* `label`: Default text for the dropdown (default: 'Select Month').
* `count`: Show post count (1) or not (0) (default: 1).

Example:
`[plusmagi_archives type="yearly" label="Pick a Year" count="1"]`

== Screenshots ==

1. Archives select box in action.

== Changelog ==

= 1.1.0 =
* Initial clean code refactor.
* Added yearly grouping in dropdown.
* Optimized performance with caching.

