# EazzyBizzy - Multi-Vendor E-Commerce Platform

A complete, production-ready multi-vendor e-commerce store built with **Pure PHP 8.2+**, **MySQL**, **Tailwind CSS**, and **PayPal Checkout**.

## Features

- **Multi-Vendor System**: Vendors can register, manage their own products, and view sales
- **Customer Experience**: Browse, search, filter products, add to cart, and checkout
- **PayPal Integration**: Full PayPal Checkout SDK v2 integration (sandbox ready)
- **Responsive Design**: Mobile-first UI with Tailwind CSS via CDN
- **Admin Panel**: Manage categories, users, and orders
- **AJAX Cart**: Add/remove/update cart items without page reload
- **Secure**: PDO prepared statements, password hashing, CSRF protection, input sanitization

## Tech Stack

| Technology | Purpose |
|------------|---------|
| PHP 8.2+ | Backend language |
| MySQL 8.0+ | Database |
| Composer | Dependency management |
| Tailwind CSS (CDN) | Styling |
| Font Awesome 6 (CDN) | Icons |
| Google Fonts (Inter) | Typography |
| PayPal JS SDK | Payment processing |

## Installation

### 1. Clone or Download

```bash
cd /var/www/html
git clone <repo-url> eazzybizzy
cd eazzybizzy
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Edit `.env` and set your database credentials and PayPal sandbox keys:

```env
DB_HOST=localhost
DB_DATABASE=eazzybizzy
DB_USERNAME=root
DB_PASSWORD=your_password

PAYPAL_CLIENT_ID=YOUR_SANDBOX_CLIENT_ID
PAYPAL_SECRET=YOUR_SANDBOX_SECRET
PAYPAL_MODE=sandbox
```

**Get PayPal Sandbox Credentials:**
1. Go to [https://developer.paypal.com/dashboard/](https://developer.paypal.com/dashboard/)
2. Log in with your PayPal account
3. Create a new app (or use default)
4. Copy the **Client ID** and **Secret** into your `.env`

### 4. Import Database

```bash
mysql -u root -p < setup.sql
```

Or use phpMyAdmin to import `setup.sql`.

### 5. Set Permissions

```bash
chmod 755 public/uploads/products
chmod 644 .env
```

### 6. Configure Web Server

**Apache:** Point your document root to `eazzybizzy/public/`. If using a subdirectory, update `APP_URL` in `.env`.

**Simple .htaccess for Apache (optional):**

```apache
# In public/.htaccess
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

**Nginx:**
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 7. Access the Application

```
http://localhost/eazzybizzy/public/index.php
```

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@eazzybizzy.com | admin123 |
| Vendor (TechWorld) | tech@eazzybizzy.com | vendor123 |
| Vendor (FashionHub) | fashion@eazzybizzy.com | vendor123 |
| Vendor (HomeComfort) | home@eazzybizzy.com | vendor123 |
| Customer | john@example.com | customer123 |

## Project Structure

```
eazzybizzy/
├── public/
│   ├── index.php          # Front controller
│   ├── assets/            # Static assets (if any)
│   └── uploads/           # Product images
│       └── products/
├── app/
│   ├── config/
│   │   ├── config.php     # App config & env loader
│   │   └── Database.php   # PDO singleton
│   ├── controllers/       # All controllers
│   ├── models/            # All models
│   ├── views/             # All view templates
│   │   ├── layouts/
│   │   ├── partials/
│   │   ├── auth/
│   │   ├── product/
│   │   ├── vendor/
│   │   ├── admin/
│   │   └── checkout/
│   ├── services/
│   │   └── PayPalService.php
│   └── helpers/
│       └── functions.php  # Global helpers
├── vendor/                # Composer dependencies
├── composer.json
├── .env.example
├── .env
└── setup.sql              # Database schema + sample data
```

## Routing

All requests go through `public/index.php`. Routes are defined as query parameters:

| URL | Page |
|-----|------|
| `?page=home` | Homepage |
| `?page=category&slug=electronics` | Category listing |
| `?page=product&slug=product-slug` | Product detail |
| `?page=search&q=keyword` | Search results |
| `?page=cart` | Shopping cart |
| `?page=checkout` | Checkout |
| `?page=login` | Login |
| `?page=register` | Register |
| `?page=vendor/dashboard` | Vendor dashboard |
| `?page=admin/dashboard` | Admin dashboard |

## PayPal Integration

The checkout uses PayPal's latest **JavaScript SDK** with server-side order creation and capture:

1. **Client-side**: PayPal button renders on checkout page
2. **Create Order**: AJAX call to `?page=checkout/create-paypal-order` creates a PayPal order via REST API
3. **Capture**: After buyer approval, `?page=checkout/capture-paypal-order` captures the payment and creates the database order
4. **Success**: Redirect to `?page=checkout/success&id=ORDER_ID`

To switch to **live mode**:
1. Get live credentials from PayPal Developer Dashboard
2. Update `.env`: `PAYPAL_MODE=live` and add live Client ID/Secret
3. Update the PayPal script URL in `checkout/index.php` to use live client ID

## Security Features

- **PDO Prepared Statements**: All database queries use prepared statements to prevent SQL injection
- **Password Hashing**: Uses `password_hash()` with bcrypt
- **CSRF Protection**: Tokens on all forms and AJAX requests
- **Input Sanitization**: `htmlspecialchars()` for output, `filter_var()` for emails
- **File Upload Validation**: MIME type checking, size limits, extension whitelist
- **Session Security**: HTTP-only cookies, secure settings
- **Role-Based Access**: Middleware-style checks in controllers

## Customization

### Brand Colors
Edit the Tailwind config in `app/views/layouts/main.php`:

```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f0fdfa',
                    500: '#14b8a6',  // Change this
                    600: '#0d9488',  // And this
                }
            }
        }
    }
}
```

### Categories
Add new categories via the **Admin Panel** (`?page=admin/categories`) or directly in the database.

## Troubleshooting

**"Database connection failed"**
- Check `.env` credentials
- Ensure MySQL is running
- Verify database `eazzybizzy` exists

**"Class not found" errors**
- Run `composer dump-autoload`
- Ensure `vendor/autoload.php` exists

**PayPal button not showing**
- Check browser console for JS errors
- Verify `PAYPAL_CLIENT_ID` is set in `.env`
- Ensure you're using a valid sandbox client ID

**Images not loading**
- Ensure `public/uploads/products/` is writable
- Check `APP_URL` in `.env` matches your actual URL

## License

MIT License - Free for personal and commercial use.

## Support

For issues or questions, contact support@eazzybizzy.com
