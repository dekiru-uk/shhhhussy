# Shhhhussy

A tiny WordPress must-use plugin that disables the email notifications sent after automatic plugin and theme updates.

## Installation

WordPress only loads must-use plugins from the top level of `mu-plugins`, not from subfolders, so a clone needs the small loader file copied next to it.

### With git (recommended)

From `wp-content/mu-plugins/` (create it if it doesn't exist):

```sh
git clone https://github.com/dekiru-uk/shhhhussy.git
cp shhhhussy/shhhhussy-loader.php .
```

Which gives you:

```
mu-plugins/
├── shhhhussy-loader.php
└── shhhhussy/
    ├── README.md
    ├── shhhhussy-loader.php
    └── shhhhussy.php
```

Copy the loader rather than symlinking it, and keep the folder name as `shhhhussy`, or it won't find the plugin.

To update, run `git pull` inside `mu-plugins/shhhhussy/`.

### Without git

Copy `shhhhussy.php` straight into `wp-content/mu-plugins/`. The loader isn't needed.

### Check it's loaded

Shhhhussy should be listed in the admin under **Plugins → Must-Use**. There is nothing to activate or configure.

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

Delete `shhhhussy-loader.php` and the `shhhhussy` folder from `wp-content/mu-plugins/`, or just `shhhhussy.php` if you installed without git.

## Licence

GPL-2.0-or-later
