# Header Injector

Manage the code that goes inside your MyBB 1.8 forum’s HTML `<head>` from one place in the Admin CP. Add your analytics script or site verification tag once and it stays in place when you switch, import or reinstall a compatible theme.

## How it works

On each page load, MyBB renders the visitor’s theme. Header Injector then uses the `global_end` hook to append your saved code to the end of the rendered `headerinclude`. Your theme templates stay unchanged, so **you’ll see the code in the browser’s page source, but not in the template editor**.

The plugin reads settings MyBB already has in memory. It makes no extra database queries to insert the snippets. Any external scripts you add can still affect how quickly the page loads in a browser.

## Installation

1. Upload the contents of `Upload/` to your MyBB forum root.
2. Go to **Admin CP → Configuration → Plugins** and select **Install & Activate** for **Header Injector**.
3. Open **Configuration → Settings → Header Injector**.
4. Fill in either or both fields and save your changes. Leave a field blank to disable it.

| Setting | What to paste |
| --- | --- |
| **Analytics and tracking code** | The complete tracking snippet from a provider such as Google Analytics or Matomo, including the `<script>` tags. |
| **Additional head HTML** | Other tags intended for the `<head>`, such as the Google AdSense loader, a verification `<meta>` tag, a stylesheet link or custom JavaScript. |

The analytics snippet comes first. Tags in **Additional head HTML** follow in the order you enter them. Visible content such as an ad banner belongs in the page body.

**Only use trusted code.** Administrators who can edit these settings can run JavaScript in visitors’ browsers. The plugin inserts raw HTML and does not evaluate PHP or MyBB template expressions.

## Example and verification

Suppose you uploaded a script to `jscripts/custom.js` in your forum directory. If the forum is at the domain root, paste this into **Additional head HTML** and save.

```html
<script src="/jscripts/custom.js" defer></script>
```

For a forum at `/forum/`, use `/forum/jscripts/custom.js` instead.

Open a public forum page, choose **View Page Source** and search for `custom.js`. You should find it once inside `<head>`. Switch themes and reload to check the same script appears without editing the new theme.

- **Missing code?** Check that the page uses MyBB’s standard `{$headerinclude}` variable inside `<head>`. Custom pages that bypass normal rendering may omit the snippets. The Admin CP is excluded.
- **Duplicate code?** Remove old copies from your theme or other plugins. Header Injector skips a field only when its entire trimmed contents already appear exactly in the rendered `headerinclude`. Different formatting or extra tags in the same field can prevent a match.

## Updates and removal

- **Updating the plugin** — Upload the updated files, then deactivate and reactivate to refresh the settings labels. Your saved code is preserved.
- **Changing themes** — No plugin reactivation is needed.
- **Deactivating** — Stops injection and keeps your settings.
- **Uninstalling** — Deletes the plugin settings and saved snippets. Any code added manually to themes stays in place.

## Development

Run `php tests/header_injector_test.php` from the repository root for isolated settings and rendering checks.

Copyright 2026 SickProdigy. GPL-3.0-only.
