# MCP Abilities - Broken Link Checker

Find the page behind a broken-link report, inspect a proposed destination, and preview the content affected by a URL replacement through your MCP client. This add-on works with Broken Link Checker's local WordPress data.

[![Release](https://img.shields.io/badge/version-0.1.12-blue.svg)](https://devenia.com/plugins/mcp-abilities-blc/)
[![License: GPL v2 or later](https://img.shields.io/badge/license-GPLv2%2B-blue.svg)](https://spdx.org/licenses/GPL-2.0-or-later.html)
[![WordPress](https://img.shields.io/badge/WordPress-6.9%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple.svg)](https://www.php.net/)

**Stable tag:** 0.1.12

**Tested up to:** 7.2

**License:** GPLv2 or later

**Tags:** mcp, ai, broken links, seo

## What It Does

- Lists recorded broken links, available source references and suggested redirect targets.
- Changes or removes a Divi click destination in one post while keeping the image file and other links intact.
- Previews or replaces literal URL text in post content and excerpts, filtered by post type and status.
- Uses recorded redirect targets to prepare or apply several replacements.
- Reads notification settings and adds an explicitly selected recipient.
- Separately clears local queue data, deletes selected stale records, or marks selected findings as false positives.

A shorter report is not proof that a visitor can follow the right link. The add-on does not run a new scan or decide whether a replacement page fulfils the original link's purpose.

## The Real Workflow

1. Identify the exact WordPress site and list its recorded findings.
2. Read the source page. A sizing-chart link should lead to the correct chart, not merely a working shop homepage.
3. Verify the destination and preview replacements with `dry_run: true`.
4. Review all affected content and excerpts, then use the appropriate write operation.
5. Read each update result for errors. Open the saved pages and follow the links.
6. Let Broken Link Checker check again. Remove stale findings only after the content is correct.

## Why This Feels Different

The client can connect a recorded finding to its source and preview the scope of a replacement within WordPress. Source references help explain what needs attention; per-post results show what was changed or failed.

Redirect suggestions remain suggestions. The add-on uses stored BLC data and validates candidate URL structure; it does not independently establish that the destination is current, returns HTTP 200, or contains the correct information.

## Before vs After

| Before | With the add-on |
| --- | --- |
| A broken-link row has to be traced back to the content. | The client can request source references and instance counts. |
| The reach of a replacement is unclear. | A dry run lists affected posts and replacement counts. |
| Queue cleanup can be confused with repair. | Content replacement, queue cleanup and record deletion are separate operations. |

## Who It Is For

WordPress maintainers and agencies using MCP who need to inspect and repair known findings from the local Broken Link Checker scanner. This is not an interface to the separate cloud scanner.

## Requirements

- WordPress 6.9 or newer, including the built-in Abilities API.
- PHP 8.0 or newer.
- Broken Link Checker with local scanner data available.
- WordPress MCP Adapter to expose the abilities to the client.
- An authenticated WordPress account with the permissions needed for the selected operation.

The core operations use WordPress and local BLC tables/options. They do not require an external repair service. The MCP client supplies the AI connection.

## Documentation

- [Product page](https://devenia.com/plugins/mcp-abilities-blc/)
- [Stable plugin ZIP](https://downloads.devenia.com/mcp-abilities-blc.zip)
- [WordPress Abilities API](https://developer.wordpress.org/apis/abilities-api/)
- [WordPress MCP Adapter](https://github.com/WordPress/mcp-adapter/)
- [Broken Link Checker](https://wordpress.org/plugins/broken-link-checker/)

## Start Here

Connect the MCP Adapter on the intended site, activate this add-on and discover the available abilities. Begin with `blc/list-broken-links`. Keep the scope small enough to read every source and verify each destination.

## Public Abilities

| Ability | Behaviour |
| --- | --- |
| `blc/list-tables` | Reports available local BLC tables. |
| `blc/list-broken-links` | Lists stored broken-link findings with optional source references. |
| `blc/get-notification-settings` | Reads supported BLC notification settings. |
| `blc/add-notification-recipient` | Adds an email recipient to supported settings; can preview and optionally enable a schedule. |
| `blc/replace-url-in-content` | Replaces literal URL text in selected post content and excerpts, or previews the affected posts. |
| `blc/edit-acf-link` | Preview or replace one scanned ACF URL, including a nested Flexible Content link. Requires local BLC, settings access and permission to edit that field. |
| `blc/edit-divi-link` | Previews, replaces or removes matching Divi click destinations in one post using Broken Link Checker's local parser. |
| `blc/auto-fix-broken-links` | Applies or previews replacements from recorded redirect suggestions; can also clear queues. |
| `blc/clear-queue` | Empties detected local queue tables and optionally removes BLC transients. |
| `blc/delete-links` | Deletes selected BLC link records and their related instances. |
| `blc/mark-false-positives` | Marks selected link IDs as false positives and optionally dismissed. |

For an ACF source with `container_type` set to `acf_field` and `parser_type` set to `acf`, pass the numeric `instance_id`, numeric `container_id` as `post_id`, the exact `container_field`, the current `old_url` and the intended HTTP or HTTPS `new_url`. Review the preview, then set `dry_run` to false. Refresh the scan if the row moved. A saved replacement requests a local rescan.

## Examples

Inspect a small set and include the source references:

```json
{"limit":10,"offset":0,"include_instances":true}
```

Pass that object to `blc/list-broken-links`.

Preview a verified replacement with `blc/replace-url-in-content`:

```json
{
  "old_url":"https://example.org/old-sizing-chart",
  "new_url":"https://example.org/sizing-chart",
  "post_types":["post","page"],
  "statuses":["publish"],
  "dry_run":true
}
```

This operation matches literal text, including matching portions of longer URLs. Inspect the complete affected content. It does not rewrite every storage location, such as menus or custom fields.

To change only the click destination in Divi, use `blc/edit-divi-link` with the local parser in Broken Link Checker 2.4.15.2 or later. It handles Image, Button and Post Title shortcodes and supported Divi 5 Image blocks. For example, preview a change in post 42:

```json
{"post_id":42,"action":"replace","old_url":"https://example.org/guide","new_url":"https://example.org/help"}
```

Use the exact destination stored in the module. For a replacement, supply a full HTTP or HTTPS URL. To remove the click destination, set `action` to `unlink` and omit `new_url`. All matching Divi destinations in that post change together. The operation leaves the excerpt and ordinary HTML links alone.

The default preview returns `changed: true` if the post would change. Set `dry_run` to `false` to save. Only a verified write returns `updated: true`. If the local parser is unavailable, the operation returns an error.

To inspect recorded redirect mappings without saving or clearing the queues, pass `{"limit":10,"dry_run":true,"clear_queue":false}` to `blc/auto-fix-broken-links`. Check each destination independently before using it. A dry run's update counts describe proposed changes, not saved changes.

## Safety and Ownership

Most inspection and maintenance actions require `manage_options`. Direct content replacement requires `edit_posts` and `edit_pages`. Each actual post write also checks `edit_post`. Divi previews and edits require all three permissions. Auto-fix requires `manage_options` and `edit_posts`, with the same per-post write check.

Review per-post errors even when the enclosing response reports success. Replacements can affect several posts. Queue cleanup is broader than one repaired link and does not change page content. Deleting a BLC row removes a record, not the link from its source. A false-positive flag is appropriate only after checking the actual destination.

Adding a notification recipient changes who may receive email from BLC. Obtain approval for the exact recipient before changing those settings.

## Installation


For update notifications in WordPress, install [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). The updater is optional. You choose which plugins update automatically through WordPress.

1. Use a supported WordPress and PHP version.
2. Install Broken Link Checker and make its local scanner data available.
3. Install WordPress MCP Adapter and configure the authenticated client connection.
4. Install this add-on from the [stable ZIP](https://downloads.devenia.com/mcp-abilities-blc.zip).
5. Discover the abilities and begin with a read-only inspection.

## Recent Changes

### 0.1.12

- Preview and replace one scanned ACF link in a Flexible Content row. The local checker rescans the post while other rows keep their links.

### 0.1.11

Preview, change or remove a Divi click destination in a single post without replacing the same text in image sources, regular links or excerpts.

### 0.1.10

Add one dismissible Plugins-screen reminder when Devenia MCP Updater is missing or inactive, with persistent install or activate links. Automatic updates remain your choice in WordPress.

### 0.1.9

- Preserve backslashes in content and excerpts when saving URL replacements through WordPress, including escaped block JSON.
- Accept a null queue-cleanup result when automatic repair runs without queue cleanup.
- Document all nine abilities and the difference between link repair and report maintenance.

### 0.1.7

- Exclude development files from the installable package.

### 0.1.6

- Register the Broken Link Checker ability category before the abilities.

## Contributing

Keep changes focused on the public ability behaviour. Include an example that demonstrates the problem and a check of the resulting WordPress operation.

## License and Author

GPLv2 or later. By [basicus](https://profiles.wordpress.org/basicus/).

## Links

[Product page](https://devenia.com/plugins/mcp-abilities-blc/) · [Download](https://downloads.devenia.com/mcp-abilities-blc.zip) · [WordPress post updates](https://developer.wordpress.org/reference/functions/wp_update_post/)
