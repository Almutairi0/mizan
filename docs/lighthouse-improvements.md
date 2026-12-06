# Lighthouse improvements (section 4 of the report)

Run the "before" audit first, on the code as it is. Then apply both changes on the
`feature/lighthouse-fixes` branch, merge the pull request, and run the "after" audit
under the same conditions (same page, same device mode, same machine).

How to audit: open the Dashboard in Chrome, press F12, open the **Lighthouse** tab,
tick Performance, Accessibility, Best practices and SEO, choose Mobile (then Desktop),
click **Analyze page load**. Use an Incognito window so extensions do not affect the score.

## Improvement 1: meta description (SEO)

Lighthouse audit: *Document does not have a meta description*.

In `app/views/layouts/header.php`, add this line under the viewport meta tag:

```html
<meta name="description" content="Mizan helps you track income and expenses, set monthly budgets per category and see your balance each month.">
```

## Improvement 2: text compression and caching (Performance)

Lighthouse audits: *Enable text compression* and *Serve static assets with an efficient cache policy*.

Create `public/.htaccess`:

```apache
# Compress HTML, CSS and JavaScript
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css application/javascript text/javascript
</IfModule>

# Let browsers keep CSS and JavaScript for 30 days
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 30 days"
    ExpiresByType application/javascript "access plus 30 days"
    ExpiresByType text/javascript "access plus 30 days"
</IfModule>
```

XAMPP ships both modules. If the audit still flags them, open
`C:\xampp\apache\conf\httpd.conf`, make sure these lines are not commented out, and restart Apache:

```
LoadModule deflate_module modules/mod_deflate.so
LoadModule expires_module modules/mod_expires.so
```

Note: this only works under Apache (XAMPP). PHP's built-in server ignores `.htaccess`,
so run the before/after audits on XAMPP.

## Optional third improvement

Move `<script src="assets/js/validation.js">` from the footer into `<head>` with `defer`.
It keeps the script from blocking rendering and lets the browser download it earlier.
