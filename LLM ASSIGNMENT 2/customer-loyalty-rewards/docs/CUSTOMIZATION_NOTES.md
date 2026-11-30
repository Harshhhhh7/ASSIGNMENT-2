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
Project Developer & Attribution

Developed By: Harsh Brahmbhatt

Project Name: PerkPoint Rewards Management System

Project Type: Academic Project

This project was developed and customized by Harsh Brahmbhatt as an academic project. It includes customer loyalty management, reward points tracking, reward redemption, an admin dashboard, and a responsive user interface.
