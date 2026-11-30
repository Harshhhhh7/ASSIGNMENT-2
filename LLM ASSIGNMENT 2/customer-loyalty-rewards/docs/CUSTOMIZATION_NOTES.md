# Customization Notes — PerkPoint Rewards

## Changes made
1. Rebranded the application as PerkPoint Rewards.
2. Changed the shared theme to a teal, soft-green and warm-gold palette while preserving existing page structure.
3. Updated shared navigation and footer branding.
4. Added `public/faq.php`, a responsive Help & FAQs page using the shared layout and Bootstrap accordion component.
5. Updated `APP_NAME`, `BASE_URL`, asset cache version and setup URLs.

## Files changed or added
- `app/config/app.php`
- `app/includes/header.php`
- `public/index.php`
- `public/faq.php` (new)
- `public/assets/css/style.css`
- `README.md`
- `docs/CUSTOMIZATION_NOTES.md` (new)

## Verification
The PHP files were syntax-checked with the PHP CLI. A live end-to-end test still requires a local XAMPP/MySQL environment, importing `database/schema.sql`, and creating an administrator account.

## Attribution
Adapted from Paresh Munjani's Customer Loyalty Rewards System. Core business logic and database schema remain based on the original project.
