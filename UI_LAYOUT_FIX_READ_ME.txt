ARGENTSPHERE UI LAYOUT RELIABILITY FIX
Build date: August 6, 2026

Problem fixed
- ArgentSphere depended on external Bootstrap and Bootstrap Icons CDN files.
- When the browser, local network, firewall, DNS, or CDN did not load those files,
  pages appeared as unformatted HTML: overlapping navigation, open dropdown lists,
  broken cards, missing spacing, and missing icons.

What changed
- Bootstrap CSS and JavaScript are now stored locally in assets/vendor/bootstrap/.
- Bootstrap Icons are now stored locally in assets/vendor/bootstrap-icons/.
- Shared header/footer and every standalone PHP page now use local assets.
- Newer Bootstrap utility classes used by ArgentSphere have a local compatibility layer.
- Icon names unavailable in the bundled font were replaced with supported equivalents.
- The service-worker cache version was increased so browsers receive the repaired assets.
- The internal release-integrity manifest was regenerated.

After replacing the old files
1. Stop and restart Apache.
2. Open ArgentSphere in the browser.
3. Press Ctrl+F5 once to force a full refresh.
4. If an installed PWA still shows the old layout, close all ArgentSphere tabs and reopen it.
5. Do not delete the assets/vendor folder.

Expected result
- Sidebar, top navigation, notifications, profile menu, buttons, forms, cards,
  grids, spacing, and icons display correctly even when external CDNs are unavailable.
