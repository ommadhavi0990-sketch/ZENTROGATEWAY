# ZENTRO Google indexing checklist

## Included in this package
- Public homepage and docs have route-specific titles and descriptions, matching canonical URLs, and Open Graph URL metadata.
- `robots.txt` points to the live XML sitemap.
- `sitemap.xml` lists only the public homepage and developer documentation. Login, dashboard, checkout, API, and admin URLs are intentionally excluded.
- Existing noindex protections for private/utility pages are preserved.

## Publish and request indexing
1. Upload the contents of `FAMAPI-preview/` to the live web root, preserving `robots.txt`, `sitemap.xml`, `.htaccess`, and PHP files.
2. Open `https://zentrogateway-xa17.onrender.com/sitemap.xml` and confirm it returns XML with status 200. Open `/robots.txt` and confirm it contains the sitemap line.
3. Add and verify `zentrogateway-xa17.onrender.com` in Google Search Console. A Domain property requires DNS verification; a URL-prefix property can be verified using one of Google's offered methods.
4. In Search Console, submit `https://zentrogateway-xa17.onrender.com/sitemap.xml`. Then use URL Inspection for the homepage and `/docs`, check Google's live test/canonical, and request indexing for those URLs.
5. Monitor Page indexing and Sitemap reports. Google may take days or weeks to crawl, and submitting a URL or sitemap does not guarantee indexing or a particular ranking.

Do not include private, account-specific, payment, or API URLs in the sitemap. Do not keyword-stuff the pages. Google does not use the `meta keywords` tag for ranking; useful original content, crawlability, a clear canonical domain, and trust signals matter more.
