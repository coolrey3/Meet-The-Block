# Deployment Guide

This guide covers deploying Meet The Block to various hosting environments.

## Table of Contents

- [Prerequisites](#prerequisites)
- [Shared Hosting](#shared-hosting)
- [VPS/Dedicated Server](#vpsdedicated-server)
- [Docker Deployment](#docker-deployment)
- [Environment Configuration](#environment-configuration)
- [Security Checklist](#security-checklist)

## Prerequisites

- PHP 7.4 or higher
- Web server (Apache or Nginx)
- Write permissions for web server user
- (Optional) SSL certificate for HTTPS

## Shared Hosting

### Via FTP/SFTP

1. **Upload Files**
   ```bash
   # Exclude development files
   - Do NOT upload: vendor/, .git/, tests/, .github/
   - Upload: *.php, *.html, *.css files
   ```

2. **Configure Web Server**
   - Set document root to project directory
   - Ensure PHP version is 7.4+
   - Enable `.htaccess` if using Apache

3. **Set Permissions**
   ```bash
   chmod 755 /path/to/project
   chmod 644 /path/to/project/*.php
   chmod 644 /path/to/project/*.html
   ```

4. **Test**
   - Visit your domain
   - Test the registration form
   - Verify form submission works

### Via cPanel

1. **File Manager**
   - Upload ZIP file
   - Extract in public_html
   - Delete ZIP file

2. **PHP Version**
   - Select PHP 7.4+ in MultiPHP Manager

3. **Directory Protection** (Optional)
   - Password protect admin areas if added

## VPS/Dedicated Server

### Apache Setup

1. **Install Apache and PHP**
   ```bash
   # Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php
   
   # CentOS/RHEL
   sudo yum install httpd php
   ```

2. **Clone Repository**
   ```bash
   cd /var/www
   sudo git clone https://github.com/coolrey3/Meet-The-Block.git
   sudo chown -R www-data:www-data Meet-The-Block
   ```

3. **Configure Virtual Host**
   ```apache
   <VirtualHost *:80>
       ServerName meettheblock.example.com
       DocumentRoot /var/www/Meet-The-Block
       
       <Directory /var/www/Meet-The-Block>
           Options -Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/meettheblock_error.log
       CustomLog ${APACHE_LOG_DIR}/meettheblock_access.log combined
   </VirtualHost>
   ```

4. **Enable Site and Restart**
   ```bash
   sudo a2ensite meettheblock.conf
   sudo systemctl restart apache2
   ```

### Nginx Setup

1. **Install Nginx and PHP-FPM**
   ```bash
   # Ubuntu/Debian
   sudo apt install nginx php-fpm
   
   # CentOS/RHEL
   sudo yum install nginx php-fpm
   ```

2. **Configure Nginx**
   ```nginx
   server {
       listen 80;
       server_name meettheblock.example.com;
       root /var/www/Meet-The-Block;
       index meettheblock.html index.php;
       
       location / {
           try_files $uri $uri/ =404;
       }
       
       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
       }
       
       location ~ /\.ht {
           deny all;
       }
   }
   ```

3. **Restart Services**
   ```bash
   sudo systemctl restart nginx
   sudo systemctl restart php7.4-fpm
   ```

## Docker Deployment

### Dockerfile

Create `Dockerfile`:
```dockerfile
FROM php:7.4-apache

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Expose port
EXPOSE 80
```

### Docker Compose

Create `docker-compose.yml`:
```yaml
version: '3.8'

services:
  web:
    build: .
    ports:
      - "8080:80"
    volumes:
      - ./:/var/www/html
    environment:
      - PHP_DISPLAY_ERRORS=Off
```

### Deploy

```bash
# Build and run
docker-compose up -d

# View logs
docker-compose logs -f

# Stop
docker-compose down
```

## Environment Configuration

### PHP Settings

Create `.htaccess` (Apache):
```apache
# Security headers
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"

# PHP settings
php_flag display_errors Off
php_value error_reporting 0
php_value upload_max_filesize 10M
php_value post_max_size 10M

# Disable directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "\.(git|env|lock)">
    Require all denied
</FilesMatch>
```

### Environment Variables

For sensitive configuration, use environment variables:

```php
<?php
// config.php
$config = [
    'db_host' => getenv('DB_HOST') ?: 'localhost',
    'db_name' => getenv('DB_NAME') ?: 'meettheblock',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
];
```

## Security Checklist

Before going live, ensure:

- [ ] **HTTPS Enabled** - Use SSL/TLS certificate
- [ ] **Input Validation** - Sanitize all user inputs
- [ ] **Error Handling** - Disable display_errors in production
- [ ] **File Permissions** - 755 for directories, 644 for files
- [ ] **Remove Development Files** - No .git, tests, or dev dependencies
- [ ] **Rate Limiting** - Prevent form spam
- [ ] **CSRF Protection** - Add tokens to forms
- [ ] **Security Headers** - X-Frame-Options, CSP, etc.
- [ ] **Database Security** - Use prepared statements
- [ ] **Backup Strategy** - Regular automated backups
- [ ] **Update PHP** - Keep PHP and dependencies updated
- [ ] **Monitor Logs** - Set up error and access log monitoring

## SSL/HTTPS Setup

### Let's Encrypt (Free)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Get certificate
sudo certbot --apache -d meettheblock.example.com

# Auto-renewal (runs automatically)
sudo systemctl status certbot.timer
```

### Force HTTPS

Add to `.htaccess`:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## Monitoring

### Health Check Endpoint

Create `health.php`:
```php
<?php
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'php_version' => phpversion(),
    'timestamp' => time()
]);
```

### Log Monitoring

```bash
# Watch error logs
tail -f /var/log/apache2/error.log

# Or for Nginx
tail -f /var/log/nginx/error.log
```

## Troubleshooting

### Common Issues

**500 Internal Server Error**
- Check error logs
- Verify file permissions
- Check .htaccess syntax

**Form Not Submitting**
- Verify PHP is processing
- Check form action URLs
- Review POST data handling

**CSS Not Loading**
- Check file paths
- Verify MIME types
- Clear browser cache

## Support

For deployment issues:
- Check [GitHub Issues](https://github.com/coolrey3/Meet-The-Block/issues)
- Review server error logs
- Verify PHP configuration

---

**Note**: This is a basic deployment guide. For production environments, consider additional security measures, monitoring, and backup solutions.
