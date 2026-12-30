=== MCP Abilities - Broken Link Checker ===
Contributors: basicus
Tags: mcp, ai, broken links, seo
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 8.0
Requires Plugins: broken-link-checker
Stable tag: 0.1.12
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Broken Link Checker abilities for MCP: inspect links, repair URLs, auto-fix redirects, and clear the local queue.

== Description ==

This plugin registers MCP abilities for the WordPress Abilities API so automation tools can interact with Broken Link Checker local data.

Included abilities:

* `blc/list-tables`
* `blc/list-broken-links`
* `blc/get-notification-settings`
* `blc/add-notification-recipient`
* `blc/replace-url-in-content`
* `blc/edit-acf-link` (preview or replace one scanned ACF URL with local Broken Link Checker 2.4.15.3 or later)
* `blc/edit-divi-link` (preview, replace or unlink matching click destinations in one post with the local Divi parser in Broken Link Checker 2.4.15.2 or later)
* `blc/auto-fix-broken-links`
* `blc/clear-queue`
* `blc/delete-links` (remove selected stale BLC records by `link_id`)
* `blc/mark-false-positives` (mark selected findings after checking their destination)

Requires:

* WordPress 6.9 or newer with the Abilities API
* MCP Adapter plugin (to expose abilities over MCP)
* Broken Link Checker plugin (for BLC functionality)

Download the stable plugin ZIP from https://downloads.devenia.com/mcp-abilities-blc.zip.

== Installation ==

For update notifications in WordPress, install [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). The updater is optional. You choose which plugins update automatically through WordPress.

1. Use WordPress 6.9 or newer so the Abilities API is available.
2. Install and activate MCP Adapter.
3. Install and activate Broken Link Checker.
4. Install and activate this plugin.

== Changelog ==

= 0.1.12 =

* Preview and replace one scanned ACF link in a Flexible Content row. The local checker rescans the post while other rows keep their links.

= 0.1.11 =
* Preview, change or remove Divi click destinations in one post while keeping image sources, ordinary links and excerpts intact.

= 0.1.10 =
* Add one dismissible Plugins-screen reminder when Devenia MCP Updater is missing or inactive, with persistent install or activate links. Automatic updates remain your choice in WordPress.

= 0.1.9 =
* Preserve backslashes in content and excerpts when saving URL replacements, including escaped block JSON.
* Accept an empty queue-cleanup result when automatic repair runs without queue cleanup.

= 0.1.7 =
* Keep development-only contract tools out of release packages.

= 0.1.6 =

* Register the plugin-owned Broken Link Checker category before link-repair abilities.

= 0.1.5 =
* Clarify the plugin summary.
* Align public release identity with the Basicus author/contributor rule.

= 0.1.4 =
* Add BLC notification settings abilities for reading recipients and adding an email recipient across legacy and modern BLC options.

= 0.1.3 =
* Add `blc/delete-links` for deleting stale BLC records (and related instances) by `link_id`.

= 0.1.1 =
* Improve BLC availability detection by accepting detected BLC tables on sites where runtime symbols are not exposed.

= 0.1.0 =
* Initial release with BLC list/fix/queue MCP abilities.
