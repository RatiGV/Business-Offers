# Business Offers - repo rules
- Never create a new repository; all work goes into this repo.
- Each site lives in its own subfolder.
- When creating a new site subfolder, always copy into it:
  - root `.gitignore`
  - `.templates/.htaccess`, `.templates/.user.ini`, `.templates/php.ini` (exact copies)
- Partner logos: always use the partner company's existing official logo, copied from the provided reference website (never redraw or recreate it).
- Header smartacademy.ge link: use an external-link (redirect) icon after the text, never a dot; icon uses `currentColor` so it matches the button's text color in each design.
- Lead form: every site gets the form from `.templates/lead-form/` placed between the "როგორ ვისარგებლო" (#how) section and the "გაქვს კითხვები?" (#contact) section: `section.html` -> index.html, `form.css` -> appended to style.css, `form.js` -> assets/js/form.js (loaded after app.js), `send.php` -> site root with `__COMPANY__` replaced by the partner company name. Mails go to business@smartacademy.ge, subject "Business Offer Request - Name Surname - Company - Course".
- og:image: every site uses the shared Smart Academy image `.templates/og/og-image.png` (source `.templates/og/og-image.html`), copied to `assets/img/og-image.png` of every site folder that has `assets/`, with og:url `https://business.smartacademy.ge/<folder>/`, fb:app_id `2274464596122860` (from smartacademy.ge), og:image as full URL `https://business.smartacademy.ge/<folder>/assets/img/og-image.png` (+ width/height) and twitter:card meta tags. Exceptions: `BGoffer/` uses the orange BOG version (`.templates/og/og-bgoffer.html`, #FF6022); `partnership/` uses its own cover (`.templates/og/og-partnership.html`, #0592AB).
