# PerkPoint — Customer Loyalty Rewards System

A PHP + MySQL e-commerce demo for a factory that sells boxed physical products. Customers register, shop, simulate checkout, and automatically receive loyalty points after successful payment. The factory owner manages orders and products from an admin dashboard.

## Features
- Customer registration/login with password hashing.
- Product catalogue, shopping cart, stock tracking and checkout.
- Simulated successful/failed payment (no real card details or money).
- Automatic points: **10 points for every ₹100 spent**, rounded down to a whole point.
- Customer wallet, order history and points ledger.
- Admin dashboard with sales, customer, order and points summaries.
- Order cancellation/refund reverses earned points and restores stock.
- Prepared SQL statements, CSRF tokens, server-side validation and database transactions.
- Duplicate reward protection: one earned and one reversed ledger transaction per order/type, plus order status checks.

## Requirements
- Windows + XAMPP (Apache and MySQL), or PHP 8.0+ and MySQL 8.0+.
- PHP extensions `pdo_mysql` and `openssl` enabled.
- Internet is only needed for the optional Google Fonts import; the app itself is local.

## Setup in XAMPP
1. Copy the `loyalty-rewards-system` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `config.php`. Default XAMPP settings are `DB_USER=root`, `DB_PASS=''`. Change them if your MySQL password differs.
4. Visit `http://localhost/loyalty-rewards-system/install.php` once. It creates the database, tables, sample products and demo admin.
5. Open `http://localhost/loyalty-rewards-system/`.
6. After successful installation, delete `install.php` or rename it so it cannot be run again.

### Demo admin account
- Email: `admin@perkpoint.test`
- Password: `Admin@123`

Create a customer account using the Register page to test the shopping journey.

## Demo flow
1. Register a customer and log in.
2. Add products to cart and open checkout.
3. Click **Simulate successful payment**. The app marks the order paid and credits points in the same database transaction.
4. Open **My rewards** and verify the points and transaction history.
5. Cancel the paid order from My Orders (or refund it from Admin). Verify points are reversed and inventory restored.
6. Repeat checkout and click **Simulate failed payment**. No points should be awarded and reserved stock should be restored.
7. Log in as admin to inspect the dashboard and add products.

## Points formula
`points = FLOOR(paid_order_total / 100 * 10)`

Example: ₹1,299.00 earns 129 points. Points are calculated on the successful order total before any shipping/tax because this demo does not implement shipping or tax.

## Important limitations / honest demo scope
- The payment screen is a **simulation**, not a live payment gateway. Do not use this for real payments.
- The store is a simplified direct-to-customer factory shop. It assumes every order in this demo is delivered by the factory after payment; there is no courier integration.
- Refund is full-order only. Partial refunds, returns, coupon codes, points redemption, email OTP and production deployment hardening are outside this classroom version.
- This version assumes the points wallet is not spent/redeemed. Therefore a refund can reverse the points earned for that order without handling spent rewards.
- The system has no QR code because the customer purchases directly on the website and the paid order itself is the proof of purchase.

## Project structure
```text
loyalty-rewards-system/
├── assets/                 # CSS and small JS interactions
├── includes/               # shared header/footer
├── tests/                  # manual test plan
├── config.php              # database connection and helper functions
├── schema.sql              # database schema
├── install.php             # one-time setup and demo data
├── index.php               # storefront
├── register.php, login.php # authentication
├── cart.php, checkout.php  # cart and demo checkout
├── success.php             # payment success screen
├── dashboard.php            # customer wallet and orders
├── admin.php                # factory owner dashboard
└── cancel_order.php         # refund/cancellation and point reversal
```

## Security notes
Passwords use PHP `password_hash()` / `password_verify()`. SQL values use PDO prepared statements. State-changing forms use a session CSRF token. Checkout and refund updates use InnoDB transactions and row locks. For production, also add HTTPS, rate limiting, email verification, audit logging, stronger admin account setup, secure cookie settings, backups and a real payment provider with verified server-side webhooks.

## GitHub submission / meaningful commits
Do not submit a single final-code commit. After copying the project into a Git repository, commit meaningful milestones, for example:
```bash
git init
git add config.php schema.sql install.php
git commit -m "Set up database schema and installer"
git add register.php login.php logout.php includes/
git commit -m "Add customer and admin authentication"
git add index.php cart.php assets/
git commit -m "Build product storefront and shopping cart"
git add checkout.php success.php
git commit -m "Add simulated checkout and automatic rewards"
git add dashboard.php admin.php cancel_order.php
git commit -m "Add rewards dashboard and refund point reversal"
git add README.md ASSUMPTIONS.md ARCHITECTURE.md AI_LOG.md tests/ .env.example
git commit -m "Document architecture assumptions and test plan"
```
Remove the leading space before `git commit` if copying the final three command lines; it is harmless in most shells but not needed.

## Assignment files
See `ASSUMPTIONS.md`, `ARCHITECTURE.md`, `AI_LOG.md`, `.env.example`, and `tests/MANUAL_TEST_PLAN.md` for the written submission requirements.
