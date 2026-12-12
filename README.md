# Easy-Commerce

PHP furniture storefront for SDC310L.

## Local setup

1. Start MySQL or MariaDB. For a fresh installation, import
   `ecommerce-store/database/ecommerce_store.sql` in phpMyAdmin. The import
   creates the database and includes five seed products.
2. Use PHP 8.1 or newer with the PDO MySQL extension enabled. Configure an
   account with SELECT access to the store database. Set connection values in
   the terminal that starts PHP. For example, in PowerShell:

   ```powershell
   $env:DB_USER = 'store_reader'
   $env:DB_PASSWORD = '<your local password>'
   php -S 127.0.0.1:8000 -t ecommerce-store/public
   ```

   Optional settings are `DB_HOST` (default `127.0.0.1`), `DB_PORT` (default
   `3306`), and `DB_NAME` (default `ecommerce_store`). For Apache, set the
   same variables in the local server configuration and serve the public
   directory.
3. Open http://127.0.0.1:8000/ to view the catalog.

## Week 3 shopping flow

Update a product quantity in the catalog or cart. Enter zero or use Remove to
delete the cart entry. The cart reads product prices from the database and uses
the PHP session for quantities. The order summary applies 5% tax and 10%
shipping to the pre-tax subtotal, rounding each charge to cents. Complete
Checkout clears the session cart and returns to the catalog. Checkout is a
course simulation with no payment or persistent order.

The Week 2 schema and SQL export are used as-is.

## Week 4 MVC review

The store was organized around Model–View–Controller during the earlier
phases. Week 4 retains that structure.

- `public/index.php` is the front controller. It routes requests to the catalog,
  cart, or checkout, validates the form token for POST requests, and selects
  the view or redirect.
- `app/controllers` loads the catalog, validates and applies cart updates,
  and completes simulated checkout.
- `app/models` handles database connectivity, product queries, and cart totals.
- `app/views` renders the storefront pages, shared layout, and order summary.

## Final storefront update

1. Home is a separate landing page with database-backed department tiles.
2. Categories filters the catalog by Electronics, Furniture, Gaming, or Home & Kitchen.
3. The catalog uses a responsive product card grid with labeled image placeholders.
4. Compact cart rows link back to the corresponding catalog cards.
5. Add to cart adds one unit per click. The cart handles quantity changes and removal.

After importing the original schema on a fresh setup, import
`ecommerce-store/database/categorized_catalog.sql` into the same database.
It adds 45 historical catalog listings and links the five original products
to Furniture. Prices and stock counts are for demo use. The import preserves
existing products and skips names already present.

## Project Summary

Easy-Commerce is a PHP furniture storefront for SDC310L. It uses a
Model–View–Controller structure, PDO for MariaDB access, and PHP sessions
to maintain each shopper's cart. The base SQL seeds five products. The categorized catalog import expands a fresh setup to 50 products. Shoppers can change quantities, remove products, review a total
including 5% tax and 10% shipping on the subtotal, and complete a simulated
checkout that clears the cart.

Week 5 verification used PHP 8.2 and an isolated MariaDB instance.
The existing SQL export imported successfully. HTTP integration checks
covered the catalog, quantity validation, cart persistence and removal,
totals, and checkout. The database schema stayed the same.
