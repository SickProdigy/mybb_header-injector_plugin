# Header Injector

Keep analytics scripts and custom head HTML across MyBB 1.8 theme imports and reinstalls. The plugin stores settings in MyBB and changes rendered output without editing templates.

## Setup

1. Upload the contents of `Upload/` to the forum root.
2. In **Admin CP → Configuration → Plugins**, install and activate **Header Injector**.
3. Open **Configuration → Settings → Header Injector**.
4. Paste your provider’s complete snippet, including script tags, into **Analytics and tracking code**. Use **Additional head HTML** for advertising scripts such as the Google AdSense loader and other head-compatible tags. Save changes.

Only grant settings access to administrators trusted to run JavaScript for visitors. Snippets are raw HTML. MyBB template variables and PHP are not evaluated. Remove old hard-coded trackers before enabling them here. Only identical snippets in the rendered headerinclude are skipped.

## Adding a JavaScript file

For a forum installed at the domain root, put a tag like this in **Additional head HTML** after uploading the file to the indicated path.

```html
<script src="/jscripts/custom.js" defer></script>
```

Adjust the path for a forum installed in a subdirectory. You can also paste inline scripts, meta tags and link tags. Save changes to update all themes on the next page load.

## Scope and removal

At `global_end`, Header Injector appends the analytics snippet followed by the additional HTML to the rendered `headerinclude`. It leaves the visible page layout untouched. Pages that omit `headerinclude` or render it outside the global scope may skip the snippets. Admin CP is excluded.

To refresh the field labels after updating an existing installation, deactivate and reactivate the plugin. Saved snippets are preserved.

Deactivate to pause injection while keeping settings. Uninstall deletes the settings. Manually added theme snippets remain in place.

Run `php tests/header_injector_test.php` for isolated lifecycle and rendering checks.

Copyright 2026 SickProdigy. GPL-3.0-only.
