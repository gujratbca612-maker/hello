# Ecommerce Suite (Core PHP 8 + MySQL + Razorpay)

## Project Structure

- `app/Core` - framework-like core (DB, auth, session, CSRF, validation, view, logger)
- `app/Models` - data access layer using PDO prepared statements
- `app/Services` - business logic (auth, cart, checkout, Razorpay)
- `app/Controllers` - request handlers (user and admin)
- `app/Views` - UI templates
- `public/assets` - CSS/JS
- `admin` - admin endpoints
- `webhook` - Razorpay webhook endpoint
- `storage/logs` - application logs

## Setup

1. Install Composer dependencies:
   ```bash
   composer install
   ```
2. Configure environment in `.env`:
   - `APP_URL=http://localhost/auth-system`
   - `DB_HOST=localhost`
   - `DB_PORT=3306`
   - `DB_NAME=ecommerce_app`
   - `DB_USER=root`
   - `DB_PASS=`
   - `RAZORPAY_KEY_ID=...`
   - `RAZORPAY_KEY_SECRET=...`
   - `RAZORPAY_WEBHOOK_SECRET=...`
3. Ensure Apache `mod_rewrite` is enabled.
4. Open application:
   - `http://localhost/auth-system/register.php`

## Razorpay Integration

- Online payment checkout uses backend Razorpay order creation and signature verification.
- Payment verify endpoint: `payment_verify.php`
- Webhook endpoint: `webhook/razorpay.php`
- Webhook signature is validated using `RAZORPAY_WEBHOOK_SECRET`.

## Admin Access

Create an admin account by updating role for an existing user:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-admin-email@example.com';
```

Admin panel URLs:
- `admin/index.php`
- `admin/products.php`
- `admin/orders.php`

## Security Controls Included

- PDO prepared statements only
- Session-based auth and session ID regeneration on login
- CSRF token validation on all POST forms
- Output escaping via `htmlspecialchars`
- Role-based route protection (`admin` / `user`)
- Transaction-safe order placement with rollback on failure
- Razorpay payment signature verification
- Razorpay webhook signature verification
- Checkout idempotency tokens to prevent duplicate order submission
- Apache hardening rules in `.htaccess`
