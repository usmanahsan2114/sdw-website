# Maintenance Mode Documentation

## Overview
This maintenance system automatically redirects visitors to a maintenance page when:
1. **index.html is missing or renamed** - The site will show maintenance page
2. **Manual maintenance mode is enabled** - You can manually enable maintenance mode

## Files Created

### 1. `maintenance.html`
- Beautiful maintenance page matching your site's theme
- Responsive design for all devices
- Includes contact information
- Auto-refresh option (commented out, can be enabled)

### 2. `.htaccess` (Updated)
- Apache rewrite rules for automatic redirection
- Checks if `index.html` exists
- Supports manual maintenance mode via `.maintenance` flag file
- Allows assets (CSS, JS, images) to load normally
- Sets proper 503 HTTP status code

### 3. `maintenance-check.php`
- PHP fallback script (if .htaccess doesn't work)
- Can be used as alternative method

## How to Use

### Method 1: Automatic (When index.html is Missing)
The system automatically shows maintenance page if `index.html` doesn't exist. No action needed!

### Method 2: Manual Maintenance Mode

#### Enable Maintenance Mode:
1. Create an empty file named `.maintenance` in the root directory:
   ```bash
   touch .maintenance
   ```
   Or on Windows:
   ```cmd
   type nul > .maintenance
   ```

2. The site will immediately redirect all traffic to `maintenance.html`

#### Disable Maintenance Mode:
1. Delete the `.maintenance` file:
   ```bash
   rm .maintenance
   ```
   Or on Windows:
   ```cmd
   del .maintenance
   ```

2. The site will return to normal operation

## Testing

### Test Maintenance Mode:
1. **Rename index.html temporarily:**
   ```bash
   mv index.html index.html.bak
   ```
2. Visit your website - you should see the maintenance page
3. **Restore index.html:**
   ```bash
   mv index.html.bak index.html
   ```

### Test Manual Maintenance:
1. Create `.maintenance` file in root
2. Visit your website - should show maintenance page
3. Delete `.maintenance` file
4. Site should return to normal

## Important Notes

- **Assets are NOT blocked** - CSS, JS, images, fonts will still load during maintenance
- **503 Status Code** - Properly tells search engines the site is temporarily unavailable
- **Retry-After Header** - Tells search engines to check back in 1 hour
- **No impact on existing pages** - Only affects root and missing pages

## Troubleshooting

### If maintenance page doesn't show:

1. **Check .htaccess is enabled:**
   - Ensure `mod_rewrite` is enabled on your Apache server
   - Check Apache error logs

2. **Check file permissions:**
   - Ensure `maintenance.html` is readable
   - Ensure `.htaccess` is readable

3. **Use PHP fallback:**
   - If .htaccess doesn't work, you can use `maintenance-check.php`
   - Rename `index.html` to `index.html.bak`
   - Create `index.php` that includes `maintenance-check.php`

### If you're stuck in maintenance mode:

1. Check if `.maintenance` file exists - delete it
2. Ensure `index.html` exists in root directory
3. Check `.htaccess` syntax for errors

## Customization

### Edit maintenance.html:
- Change colors, text, or styling
- Update contact information
- Modify animations
- Add your logo (already configured)

### Change maintenance message:
Edit the content in `maintenance.html`:
```html
<p class="message">
  Your custom message here...
</p>
```

## Security

- The `.maintenance` file should be in `.gitignore` if using Git
- Don't commit sensitive information in maintenance.html
- The maintenance page is publicly accessible

## Browser Compatibility

- Works on all modern browsers
- Gracefully degrades on older browsers
- Mobile responsive design

## Support

For issues or questions, contact:
- Email: info@fsdcpak.com
- Phone: +92515177639

