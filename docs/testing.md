# Testing

Run everything here before a release. The automated suites need the local WordPress (`npm run wp-env start`, Docker).

## Automated checks

| Check | Command | Covers |
| --- | --- | --- |
| PHP coding standards | `npm run lint:php` | WordPress Coding Standards, PHP 8.1+ compatibility. |
| JS build | `npm run build` | The committed `modules/*/build/` must not change afterwards (`git status`). |
| Unit tests | `npm run test:php` | `Geometry`, `Placeholders`, settings schema and migration, `TemplateHierarchy`. |
| End-to-end tests | `npm run test:e2e` | Button, shortcode and PDF Button block, print page in block and classic themes, download and view modes, page breaks, title/featured image settings, template hierarchy, password-protected posts, settings REST validation. |
| Plugin Check | `npm run dist`, then `mkdir -p dist/check && unzip -qo dist/quireo-pdf.zip -d dist/check && npm run wp-env run cli -- wp plugin check /var/www/html/wp-content/plugins/quireo-pdf/dist/check/quireo-pdf` | wordpress.org requirements, on the release zip (not the working copy, which has dev files). Expected: "Checks complete. No errors found." |

Run `npm run build` before the e2e tests if the JS changed, because the tests load `build/`. To run a single test: `npm run test:e2e -- tests/e2e/specs/export.spec.js -g "classic theme"`.

## Demo content

The demo builds one page on the dev site (`http://localhost:8888`) and sets it as the homepage: a recipe with an image, the ingredients beside a facts table, and the method on its own PDF page. It uses only core blocks, so both versions have the same content:

| Command | Theme |
| --- | --- |
| `npm run demo:seed` | Twenty Twenty-Five (block) |
| `npm run demo:seed:classic` | Twenty Twenty-One (classic) |

It also sets the site title ("Quireo Demo") and the plugin settings: header logo and title, footer site name and page numbers.

Each seed replaces the other one. `npm run demo:clean` removes the demo content and restores the site title, settings and front page. It doesn't switch the theme back.

In WordPress Playground (`npm run playground`) the block demo is seeded, and Twenty Twenty-One is installed so you can switch to it. The blueprints also install Twenty Twenty-Five, which the block demo needs, because Playground only bundles the current default theme.

## Manual QA checklist

Run it in a real browser (Chrome, Firefox and Safari if possible) on both demos. Open each downloaded PDF.

### Block theme demo (`npm run demo:seed`)

- [ ] The homepage is the recipe, and its button downloads `Roasted-tomato-soup.pdf`: 2 pages, with the logo and title in the header, and the site name and page number in the footer.
- [ ] Page 1 has the title, the image, and the ingredients beside the "At a glance" table. "Method" starts page 2 (`quireo-pdf-page-break`), and there are no blank pages.
- [ ] The PDF contains only the content: no site header, navigation or footer.
- [ ] The "Cook's tip" box keeps its background, padding and rounded corners.
- [ ] Text in the PDF can be selected and searched.

### Classic theme demo (`npm run demo:seed:classic`)

- [ ] Twenty Twenty-One is active, and the homepage is the same recipe.
- [ ] The PDF uses Twenty Twenty-One's styles (title, headings, table), and the masthead, menu and footer are absent. It has 3 pages because the headings are larger.

### Other content (not in the demo)

Create a post for each of these and export it:

- [ ] Galleries, cover blocks, quotes and theme patterns look like the page.
- [ ] Synced patterns are in the PDF.
- [ ] A page with a custom template, such as "Page No Title", exports only its content.
- [ ] Embeds, video and audio: every embed is a link box to the original.
- [ ] Latin, Greek and Cyrillic text renders. Other scripts are expected to be missing (see [limitations](limitations.md)).
- [ ] Classic-editor HTML (no blocks): paragraphs, lists, a captioned image and a table render, and a heading with the `quireo-pdf-page-break` class starts a new page.

### Button, shortcode and block

- [ ] The "Download PDF" button appears at the end of posts and pages (both are enabled by the demo) and shows progress while it works.
- [ ] `[quireo_pdf_button label="…" id="…"]` on a page: the custom label works, and `id` downloads the other post.
- [ ] **Button action → Open the PDF in a new tab**: the button opens a tab that shows the PDF, and its download link saves it with the right name. Allow pop-ups if the browser asks.
- [ ] `[quireo_pdf_button action="view"]` and `action="download"` override the setting.
- [ ] With a post type unchecked in **Show button on**, its posts have no automatic button.
- [ ] **PDF Button** block on a page: a custom label works, and **Button action** set to view with a **Post ID** opens that post's PDF in a new tab.
- [ ] In the editor, the **PDF Button** block shows the default label as a placeholder, and the label, **Button action** and **Post ID** settings are saved. A post with the block has no automatic button.

### Settings

- [ ] Paper: A4 and Letter produce the right page size (Document Properties in the PDF viewer).
- [ ] Margins: 0 and 50 mm change the content width.
- [ ] Show the post title off: no title in the PDF. Show the featured image on: the image appears below the title.
- [ ] Header logo (PNG and JPEG) appears at the left of the header and is scaled to the logo height.
- [ ] Header and footer slots show `{title}`, `{site}`, `{date}`, `{url}`, `${currentPage}` and `${totalPages}` correctly on every page.
- [ ] Header spacing, font sizes and text color change the header and footer.
- [ ] Hide the header and footer on the first page works.
- [ ] Invalid values (margin 99, a bad color) are rejected, and reloading the page shows the saved values.

### Direct URLs and fallback

- [ ] `?quireo_pdf_print=1` downloads, `&quireo_pdf_mode=view` shows the PDF in the tab, and `&quireo_pdf_mode=print` opens the print dialog.
- [ ] Block `modules/Export/assets/vendor/dompdf/` in DevTools (Network → Block request URL) and click the button: the print dialog opens instead.

### Privacy

- [ ] Logged out, `?quireo_pdf_print=1` on a draft or private post returns a 404.
- [ ] A password-protected post shows no button and its print URL shows the password form. After entering the password, the button appears and the PDF downloads.
- [ ] `curl -sI 'http://localhost:8888/?p=ID&quireo_pdf_print=1' -L` shows `X-Robots-Tag: noindex, nofollow` and `Cache-Control: private, no-store`.

### Clean-up and logs

- [ ] `npm run demo:clean` removes the demo and restores the site title, front page and settings.
- [ ] `npm run wp-env run cli cat wp-content/debug.log` has no notices, warnings or deprecations from `quireo-pdf`.
- [ ] No errors in the browser console on posts and on the print page.
