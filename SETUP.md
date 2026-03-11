# Setup Guide

Complete setup instructions for new developers joining the Meet The Block project.

## Prerequisites

Before you begin, ensure you have:

- **PHP 7.4+** (8.3 recommended)
  ```bash
  php --version
  ```

- **Composer 2.x**
  ```bash
  composer --version
  ```

- **Git**
  ```bash
  git --version
  ```

## Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block
```

### 2. Install Dependencies

```bash
composer install
```

This will:
- Download all required packages
- Generate `composer.lock` (first time only)
- Install dev tools (PHPUnit, PHPStan, etc.)
- Set up PSR-4 autoloading

Expected output:
```
Installing dependencies from lock file (including require-dev)
...
Generating autoload files
```

### 3. Setup Git Hooks (Recommended)

```bash
./scripts/setup-hooks.sh
```

Or using Make:
```bash
make setup-hooks
```

This configures automatic code quality checks before each commit.

### 4. Verify Installation

Run the test suite:
```bash
composer test
```

Expected output:
```
PHPUnit 9.6.x by Sebastian Bergmann and contributors.

...                                                                 3 / 3 (100%)

Time: 00:00.123, Memory: 6.00 MB

OK (3 tests, 8 assertions)
```

Run quality checks:
```bash
composer quality
```

### 5. Start Development Server (Optional)

```bash
php -S localhost:8000
```

Visit: http://localhost:8000/meettheblock.html

## Quick Start with Makefile

If you prefer using Make commands:

```bash
# Complete initialization
make init

# Verify everything works
make test
make quality
```

## Troubleshooting

### PHP Not Found

**macOS (Homebrew):**
```bash
brew install php
```

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install php php-cli php-mbstring php-xml php-curl
```

**Windows:**
Download from [php.net](https://www.php.net/downloads.php)

### Composer Not Found

**Install Composer globally:**
```bash
# Download installer
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

# Install
php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# Clean up
php -r "unlink('composer-setup.php');"

# Verify
composer --version
```

Or visit: https://getcomposer.org/download/

### Composer Install Fails

**Clear cache and retry:**
```bash
composer clear-cache
rm -rf vendor composer.lock
composer install
```

**Memory limit errors:**
```bash
php -d memory_limit=-1 /usr/local/bin/composer install
```

### Permission Errors

**Make scripts executable:**
```bash
chmod +x scripts/setup-hooks.sh
chmod +x .githooks/pre-commit
```

### Tests Fail

**Clear test cache:**
```bash
rm -rf .phpunit.result.cache
composer test
```

**Missing vendor directory:**
```bash
composer install
```

## What Gets Installed

### Production Dependencies
Currently: None (standalone application)

### Development Dependencies

1. **PHPUnit 9.6** - Testing framework
2. **PHP_CodeSniffer 3.7** - Code style checker (PSR-12)
3. **PHPStan 1.10** - Static analysis
4. **Psalm 5.18** - Type checker
5. **PHPMD 2.14** - Mess detector
6. **PHP-CS-Fixer 3.40** - Code formatter

Total install size: ~15-20 MB

## Next Steps

After setup is complete:

1. **Read Documentation**
   - [DEVELOPMENT.md](DEVELOPMENT.md) - Development workflow
   - [CONTRIBUTING.md](CONTRIBUTING.md) - Contribution guidelines
   - [SECURITY.md](SECURITY.md) - Security practices

2. **Explore the Code**
   - Check `src/` for source code
   - Review `tests/` for test examples
   - Read `composer.json` for available scripts

3. **Run Quality Checks**
   ```bash
   make quality      # All checks
   make test         # Just tests
   make coverage     # With coverage
   ```

4. **Create Your First Feature**
   ```bash
   git checkout -b feature/my-feature
   # Make changes
   make check-all
   git commit -m "feat: add my feature"
   ```

## IDE Setup

### VS Code

Recommended extensions:
- PHP Intelephense
- PHP Debug
- PHPUnit Test Explorer
- EditorConfig

Settings:
```json
{
  "php.validate.executablePath": "/usr/bin/php",
  "phpstan.enabled": true,
  "phpcs.enable": true,
  "phpcs.standard": "PSR12"
}
```

### PHPStorm

1. File → Settings → PHP
2. Set PHP Language Level: 7.4+
3. Enable Code Sniffer (phpcs.xml)
4. Enable PHPStan
5. Enable PHPUnit (phpunit.xml.dist)

## Development Workflow

```bash
# 1. Create branch
git checkout -b feature/new-feature

# 2. Make changes
# ... edit files ...

# 3. Run checks
make quality
make test

# 4. Commit (hooks run automatically)
git add .
git commit -m "feat: add feature"

# 5. Push
git push origin feature/new-feature

# 6. Create PR
gh pr create
```

## Getting Help

- **Issues**: [GitHub Issues](https://github.com/coolrey3/Meet-The-Block/issues)
- **Documentation**: Check the `/docs` folder
- **Code Examples**: Review existing tests
- **Ask Questions**: Open a discussion on GitHub

## Success! 🎉

You're all set up! Start by running:

```bash
make help
```

To see all available commands, or dive into [DEVELOPMENT.md](DEVELOPMENT.md) for detailed guides.
