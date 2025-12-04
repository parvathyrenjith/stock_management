# Stock Management System

A production-ready Stock Management System built with Yii 1.1 Framework and AdminLTE theme. Features customer management, inventory control, and sales tracking with Docker support.

## Features

### Authentication
- ✅ Secure admin login/logout with password hashing (`password_hash`/`password_verify`)
- ✅ Session-based authentication using Yii's CWebUser
- ✅ Protected admin routes (only logged-in admins can access)
- ✅ Remember-me functionality
- ✅ Login rate limiting/throttling

### Customer Management
- ✅ Full CRUD: list, view, create, update, delete
- ✅ Server-side & client-side validation
- ✅ Search/filter by name, email, phone
- ✅ Pagination and sorting
- ✅ Cannot delete customers with existing sales

### Stock/Inventory Management
- ✅ Full CRUD for products/stock items
- ✅ Track product name, quantity, price
- ✅ Real-time stock level indicators
- ✅ Cannot delete products with existing sales

### Sales Management
- ✅ Create sales with multiple items
- ✅ Auto-fetch customer details on selection
- ✅ Real-time stock availability display
- ✅ Automatic stock reduction on sale
- ✅ Stock restoration on sale deletion
- ✅ Insufficient stock validation

### AdminLTE Integration
- ✅ Modern responsive AdminLTE theme
- ✅ Bootstrap 4 components
- ✅ Font Awesome icons
- ✅ DataTables integration

---

## Quick Start with Docker (Recommended)

### Prerequisites

#### Install Docker on Ubuntu/Debian
```bash
# Update package index
sudo apt-get update

# Install prerequisites
sudo apt-get install -y apt-transport-https ca-certificates curl gnupg lsb-release

# Add Docker's official GPG key
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Set up stable repository
echo "deb [arch=$(dpkg --print-architecture) signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker Engine
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io

# Install Docker Compose
sudo apt-get install -y docker-compose

# Add your user to docker group (logout/login required)
sudo usermod -aG docker $USER

# Verify installation
docker --version
docker-compose --version
```

#### Install Docker on macOS
```bash
# Download Docker Desktop from https://www.docker.com/products/docker-desktop
# Or use Homebrew:
brew install --cask docker
```

#### Install Docker on Windows
1. Download Docker Desktop from https://www.docker.com/products/docker-desktop
2. Run the installer and follow the prompts
3. Enable WSL 2 if prompted

### Docker Setup

1. **Clone the repository**
```bash
git clone <repository-url>
cd stock_management
```

2. **Start the containers**
```bash
docker-compose up -d --build
```

3. **Wait for MySQL to initialize** (about 30 seconds on first run)
```bash
docker-compose logs -f db
# Wait until you see "ready for connections"
# Press Ctrl+C to exit logs
```

4. **Access the application**
- **Application:** http://localhost:8080
- **phpMyAdmin:** http://localhost:8081

5. **Login credentials**
- Username: `admin`
- Password: `admin123`

### Docker Commands

```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# View logs
docker-compose logs -f

# View specific container logs
docker-compose logs -f app
docker-compose logs -f db

# Restart application
docker-compose restart app

# Rebuild after code changes
docker-compose restart app

# Full rebuild (clears database)
docker-compose down -v
docker-compose up -d --build

# Enter container shell
docker-compose exec app bash

# Access MySQL CLI
docker-compose exec db mysql -u root -pflock6454 stock_management
```

### Docker Configuration

**docker-compose.yml services:**
| Service | Port | Description |
|---------|------|-------------|
| app | 8080 | PHP/Apache Application |
| db | 3307 | MySQL 8.0 Database |
| phpmyadmin | 8081 | Database Management UI |

**Environment Variables (docker-compose.yml):**
```yaml
# Application
DB_HOST: db
DB_NAME: stock_management
DB_USER: root
DB_PASSWORD: flock6454

# MySQL
MYSQL_ROOT_PASSWORD: flock6454
MYSQL_DATABASE: stock_management
```

---

## Manual Installation (Without Docker)

### System Requirements

- PHP 7.4+ (with extensions: pdo, pdo_mysql, gd, zip)
- MySQL 5.7+ or MariaDB 10.3+
- Apache with mod_rewrite OR Nginx
- Composer (PHP dependency manager)

### Step 1: Install PHP and Required Extensions

#### Ubuntu/Debian
```bash
sudo apt-get update
sudo apt-get install -y php php-cli php-fpm php-mysql php-gd php-zip php-mbstring php-xml php-curl
```

#### macOS (with Homebrew)
```bash
brew install php@7.4
```

### Step 2: Install MySQL

#### Ubuntu/Debian
```bash
sudo apt-get install -y mysql-server
sudo mysql_secure_installation
```

#### Start MySQL
```bash
sudo systemctl start mysql
sudo systemctl enable mysql
```

### Step 3: Install Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### Step 4: Install Yii Framework

```bash
cd stock_management/protected
composer install
```

Or manually install Yii:
```bash
composer require yiisoft/yii:"1.1.*"
```

### Step 5: Create Database

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE stock_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exit MySQL
exit;

# Import schema
mysql -u root -p stock_management < sql/schema.sql
```

### Step 6: Configure Application

Edit `protected/config/main.php`:
```php
'db' => array(
    'connectionString' => 'mysql:host=127.0.0.1;port=3306;dbname=stock_management',
    'username' => 'root',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
),
```

### Step 7: Set Permissions

```bash
chmod -R 755 protected/runtime
chmod -R 755 assets
mkdir -p protected/runtime
mkdir -p assets
```

### Step 8: Run with PHP Built-in Server (Development)

```bash
cd stock_management
php -S localhost:8080
```

Access: http://localhost:8080

### Step 9: Configure Apache (Production)

```bash
# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Create virtual host `/etc/apache2/sites-available/stock_management.conf`:
```apache
<VirtualHost *:80>
    ServerName stock.local
    DocumentRoot /var/www/stock_management
    
    <Directory /var/www/stock_management>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/stock_error.log
    CustomLog ${APACHE_LOG_DIR}/stock_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite stock_management.conf
sudo systemctl reload apache2
```

### Step 10: Configure Nginx (Alternative)

```nginx
server {
    listen 80;
    server_name stock.local;
    root /var/www/stock_management;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ ^/(protected|themes/\w+/views) {
        deny all;
    }
}
```

---

## Default Login Credentials

- **Username:** `admin`
- **Password:** `admin123`

⚠️ **Change these credentials immediately in production!**

---

## File Structure

```
stock_management/
├── assets/                     # Published assets (auto-generated)
├── docker/
│   └── php/
│       └── php.ini            # PHP configuration for Docker
├── protected/
│   ├── components/
│   │   ├── AdminController.php    # Base controller
│   │   ├── AdminIdentity.php      # Authentication
│   │   └── LoginForm.php          # Login form model
│   ├── config/
│   │   └── main.php               # Application configuration
│   ├── controllers/
│   │   ├── CustomerController.php # Customer CRUD
│   │   ├── StockController.php    # Stock/Inventory CRUD
│   │   ├── SaleController.php     # Sales management
│   │   └── SiteController.php     # Login/logout/error
│   ├── messages/
│   │   └── en/
│   │       └── admin.php          # English translations
│   ├── models/
│   │   ├── AdminUser.php          # Admin user model
│   │   ├── Customer.php           # Customer model
│   │   ├── Stock.php              # Stock/Product model
│   │   ├── Sale.php               # Sale model
│   │   └── SaleItem.php           # Sale item model
│   ├── runtime/                   # Logs, cache (writable)
│   ├── vendor/                    # Composer dependencies
│   └── views/
│       ├── customer/              # Customer views
│       ├── stock/                 # Stock views
│       ├── sale/                  # Sale views
│       ├── layouts/               # Layout templates
│       └── site/                  # Login, error views
├── sql/
│   └── schema.sql                 # Database schema
├── .htaccess                      # Apache rewrite rules
├── docker-compose.yml             # Docker Compose configuration
├── Dockerfile                     # Docker image definition
├── index.php                      # Application entry point
└── README.md                      # This file
```

---

## Database Schema

### Tables

| Table | Description |
|-------|-------------|
| admin_users | Admin user accounts |
| customers | Customer information |
| stocks | Product/inventory items |
| sales | Sales transactions |
| sale_items | Items in each sale |

### Relationships

- `sales.customer_id` → `customers.id`
- `sale_items.sale_id` → `sales.id`
- `sale_items.stock_id` → `stocks.id`

---

## Configuration Options

### Database Configuration
Edit `protected/config/main.php`:
```php
'db' => array(
    'connectionString' => 'mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1') . ';port=3306;dbname=' . (getenv('DB_NAME') ?: 'stock_management'),
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: 'your_password',
    'charset' => 'utf8mb4',
),
```

### Login Throttling
```php
'params' => array(
    'loginThrottle' => array(
        'maxAttempts' => 5,
        'lockoutTime' => 900,  // 15 minutes
    ),
),
```

### Pagination
```php
'params' => array(
    'defaultPageSize' => 20,
    'pageSizeOptions' => array(10, 20, 50, 100),
),
```

---

## Security Recommendations

1. **Change default credentials** immediately
2. **Set `YII_DEBUG` to `false`** in `index.php` for production
3. **Enable HTTPS** and configure secure cookies
4. **Regular backups** of database
5. **Keep framework updated**

---

## Troubleshooting

### Docker Issues

**Container not starting:**
```bash
docker-compose logs -f
```

**Database connection error:**
```bash
# Wait for MySQL to fully start
docker-compose logs -f db
# Look for "ready for connections"
```

**Permission issues:**
```bash
docker-compose exec app chmod -R 777 /var/www/html/protected/runtime
docker-compose exec app chmod -R 777 /var/www/html/assets
```

### Manual Installation Issues

**"Class Yii not found":**
```bash
cd protected
composer install
```

**Database connection failed:**
- Verify MySQL is running: `sudo systemctl status mysql`
- Check credentials in `protected/config/main.php`

**Permission denied:**
```bash
chmod -R 755 protected/runtime assets
```

---

## License

This project is open-source and available under the MIT License.

## Support

For issues and feature requests, please create an issue in the repository.
