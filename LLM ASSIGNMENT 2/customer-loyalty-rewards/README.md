# PerkPoint Rewards

PerkPoint Rewards is a customized academic web application for managing a points-based customer loyalty program. Customers can register, redeem unique package codes, track points, browse rewards and receive voucher codes. Administrators manage products, reward options, codes, customers and activity.

## Customizations in this edition

- New PerkPoint branding and a refreshed teal-and-gold responsive visual theme.
- Updated shared navigation, page titles and footer branding.
- Added a customer-facing **Help & FAQs** page with answers about code redemption, points and rewards.
- Added a matching FAQ accordion and support panel.
- Updated local application path and setup documentation for the `perkpoint-rewards` folder.

## Important project acknowledgement

This edition is an adaptation of the original **Customer Loyalty Rewards System** project by **Paresh Munjani** (original repository: `https://github.com/pareshmunjani/customer-loyalty-rewards`). The original PHP application structure and core loyalty workflow are retained. The changes listed above are the customizations in this edition. If submitting this for coursework, follow your institution's collaboration and source-attribution rules and be prepared to explain the code.

## Technology stack

- Core PHP 8.1+
- MySQL / MariaDB with PDO
- HTML, CSS, JavaScript
- Bootstrap 5.3
- XAMPP for local development

## Setup (XAMPP)

1. Extract this folder into `C:\xampp\htdocs\customer-loyalty-rewards`.
2. Start Apache and MySQL in XAMPP.
3. Create a database named `customer_loyalty_db` in phpMyAdmin.
4. Import `database/schema.sql`.
5. Check `app/config/database.php` and update credentials if your local MySQL setup differs.
6. Open `http://localhost/customer-loyalty-rewards/public/admin/create-admin.php` and create the first administrator.
7. Customer home: `http://localhost/customer-loyalty-rewards/public/`
8. Admin login: `http://localhost/customer-loyalty-rewards/public/admin/login.php`
9. Help & FAQs: `http://localhost/customer-loyalty-rewards/public/faq.php`

## Notes

- PHP and MySQL must be running before opening the application.
- Each reward code is intended to be redeemed once.
- A valid package code does not independently verify the retail purchase.
- Do not publish real passwords, private customer data or generated production codes.
- Review `docs/setup.md` and `docs/MANUAL_TEST_PLAN.md` before deployment.
