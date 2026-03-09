# Shopify Product Stats — Laravel Backend API

A Laravel 11 REST API that receives product view and purchase events from a Shopify Extension, stores them in MySQL, and exposes stats per product per day.

## Architecture

```
Shopify Extension (React)
    │
    ├── POST /api/product/view       → Increment views_today
    ├── POST /api/product/purchase   → Increment purchases_today
    └── GET  /api/product/{id}/stats → Fetch today's stats

Standalone React Frontend
    └── Same endpoints above
```

## Tech Stack

- **PHP** 8.2+
- **Laravel** 11
- **MySQL** 8.0+
- **Web Server**: Nginx or Apache

---

## Local Development Setup

### 1. Clone the Repository

```bash
git clone <your-repo-url> shopify-product-stats-backend
cd shopify-product-stats-backend
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:

```env
DB_DATABASE=shopify_product_stats
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```

### 4. Create Database and Run Migrations

```bash
# Create the database first (MySQL)
mysql -u root -p -e "CREATE DATABASE shopify_product_stats;"

# Run migrations
php artisan migrate

# Seed 3 products
php artisan db:seed
```

### 5. Start the Development Server

```bash
php artisan serve
```

The API is now available at `http://localhost:8000`

---

## API Endpoints

### `POST /api/product/view`

Track that a user viewed a product page.

**Request Body:**
```json
{
  "product_id": 1
}
```

**Response:**
```json
{
  "message": "Product view recorded.",
  "product_id": 1,
  "views_today": 5,
  "purchases_today": 2
}
```

---

### `POST /api/product/purchase`

Track that a user clicked "Add to Cart".

**Request Body:**
```json
{
  "product_id": 1
}
```

**Response:**
```json
{
  "message": "Product purchase recorded.",
  "product_id": 1,
  "views_today": 5,
  "purchases_today": 3
}
```

---

### `GET /api/product/{id}/stats`

Get today's stats for a product.

**Response:**
```json
{
  "product_id": 1,
  "views_today": 25,
  "purchases_today": 4
}
```

---

### `GET /api/products`

List all 3 seeded products.

**Response:**
```json
{
  "data": [
    { "id": 1, "title": "Premium Wireless Headphones", "price": "129.99", ... },
    { "id": 2, "title": "Ergonomic Mechanical Keyboard", "price": "89.99", ... },
    { "id": 3, "title": "Smart Desk Lamp", "price": "49.99", ... }
  ]
}
```

---

### `GET /api/product/{id}`

Get a single product with today's stats.

---

## Ubuntu Server Deployment

### Prerequisites

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install nginx php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip composer mysql-server -y
```

### 1. Upload Project

```bash
# Via git
git clone <your-repo-url> /var/www/shopify-product-stats-backend
cd /var/www/shopify-product-stats-backend
composer install --no-dev --optimize-autoloader
```

### 2. Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/shopify-product-stats-backend
sudo chmod -R 755 /var/www/shopify-product-stats-backend
sudo chmod -R 775 storage bootstrap/cache
```

### 3. Configure Environment

```bash
cp .env.example .env
# Edit .env with production DB credentials and APP_URL
nano .env
php artisan key:generate
```

### 4. Set Up Database

```bash
sudo mysql -e "CREATE DATABASE shopify_product_stats;"
sudo mysql -e "CREATE USER 'laraveluser'@'localhost' IDENTIFIED BY 'strongpassword';"
sudo mysql -e "GRANT ALL ON shopify_product_stats.* TO 'laraveluser'@'localhost';"
php artisan migrate --force
php artisan db:seed --force
```

### 5. Configure Nginx

Create `/etc/nginx/sites-available/shopify-api`:

```nginx
server {
    listen 80;
    server_name candidate.api.example.com;
    root /var/www/shopify-product-stats-backend/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/shopify-api /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

### 6. Set Up SSL (HTTPS) — Required for Shopify

```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d candidate.api.example.com
```

### 7. Optimize for Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Database Schema

```sql
-- products
CREATE TABLE products (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shopify_product_id VARCHAR(255) UNIQUE,
    title         VARCHAR(255) NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    description   TEXT,
    image_url     VARCHAR(255),
    created_at    TIMESTAMP,
    updated_at    TIMESTAMP
);

-- product_stats
CREATE TABLE product_stats (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id       BIGINT UNSIGNED NOT NULL,
    views_today      INT UNSIGNED DEFAULT 0,
    purchases_today  INT UNSIGNED DEFAULT 0,
    date             DATE NOT NULL,
    created_at       TIMESTAMP,
    updated_at       TIMESTAMP,
    UNIQUE (product_id, date),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
```

---

## Testing the API

```bash
# Track a view
curl -X POST http://localhost:8000/api/product/view \
  -H "Content-Type: application/json" \
  -d '{"product_id": 1}'

# Track a purchase
curl -X POST http://localhost:8000/api/product/purchase \
  -H "Content-Type: application/json" \
  -d '{"product_id": 1}'

# Get stats
curl http://localhost:8000/api/product/1/stats

# List all products
curl http://localhost:8000/api/products
```

---

## Project Structure

```
app/
  Http/
    Controllers/
      Api/
        ProductController.php   ← All API logic
  Models/
    Product.php
    ProductStat.php
database/
  migrations/
    ..._create_products_table.php
    ..._create_product_stats_table.php
  seeders/
    ProductSeeder.php           ← Seeds 3 products
routes/
  api.php                       ← All API routes
config/
  cors.php                      ← CORS configuration
```
