# Shhhhussy

A tiny WordPress must-use plugin that disables the email notifications sent after automatic plugin and theme updates.

## Installation

Copy `shhhhussy.php` into `wp-content/mu-plugins/`, creating the folder if it doesn't exist.

Put the file directly in `mu-plugins`, not in a subfolder: WordPress only loads must-use plugins from the top level. There is nothing to activate or configure. It appears in the admin under **Plugins → Must-Use**.

## What it does

| Email | Sent? |
| --- | --- |
| Plugin auto-update succeeded or failed | No |
| Theme auto-update succeeded or failed | No |
| WordPress core update | Yes |
| Emails from your host or other plugins | Yes |

Updates themselves still run as normal.

**Failure emails are silenced too.** WordPress uses the same filters for both, so check on failed updates another way.

## How it works

It returns `false` from two core filters, available since WordPress 5.5:

- `auto_plugin_update_send_email`
- `auto_theme_update_send_email`

## Uninstalling

Delete `shhhhussy.php` from `wp-content/mu-plugins/`.

## Licence

GPL-2.0-or-later
