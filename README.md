# Meet The Block

[![CI](https://github.com/coolrey3/Meet-The-Block/actions/workflows/ci.yml/badge.svg)](https://github.com/coolrey3/Meet-The-Block/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/coolrey3/Meet-The-Block/branch/master/graph/badge.svg)](https://codecov.io/gh/coolrey3/Meet-The-Block)

Meet The Block is a neighborhood address verification system that helps residents connect with their neighbors through a simple postcard verification process.

## Features

- Address registration and verification
- First and last name validation
- User-friendly web interface
- Postcard verification code system
- Modern PHP development tooling
- Comprehensive test coverage
- Automated CI/CD pipeline

## Requirements

- PHP 7.4 or higher (PHP 8.3 recommended)
- Web server (Apache, Nginx, etc.)
- Composer 2.x (for development)

## Installation

### For Production

1. Clone the repository:
```bash
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block
```

2. Install dependencies (production only):
```bash
composer install --no-dev --optimize-autoloader
```

3. Configure your web server to serve the project directory

4. Access `meettheblock.html` in your browser

### For Development

1. Clone the repository:
```bash
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block
```

2. Install all dependencies (including dev tools):
```bash
composer install
```

3. Setup Git hooks (recommended):
```bash
make setup-hooks
# or
./scripts/setup-hooks.sh
```

4. Run the development server:
```bash
php -S localhost:8000
```

5. Visit `http://localhost:8000/meettheblock.html` in your browser

## Quick Start (Makefile)

This project includes a Makefile for common tasks:

```bash
make help          # Show all available commands
make init          # Initialize dev environment (install + setup hooks)
make test          # Run tests
make coverage      # Generate coverage report
make quality       # Run all quality checks
make check-all     # Run everything (quality + tests)
```

## Project Structure

```
Meet-The-Block/
├── .github/
│   └── workflows/        # CI/CD pipelines
├── .githooks/            # Git hooks (pre-commit)
├── scripts/              # Utility scripts
├── src/                  # Source code (PSR-4 autoloaded)
│   └── Validator.php     # Example validator class
├── tests/                # PHPUnit tests
│   └── ValidatorTest.php # Example tests
├── meettheblock.html     # Main registration form
├── verifyaddress.php     # Address verification logic
├── submittedaddress.php  # Post-submission handler
├── leapyear.php          # Utility script
├── test.html             # Test page
├── styles.css            # Styling
├── composer.json         # Dependencies and scripts
├── composer.lock         # Locked dependency versions
├── phpunit.xml.dist      # PHPUnit configuration
├── phpcs.xml             # PHP_CodeSniffer config
├── phpstan.neon          # PHPStan config
├── psalm.xml             # Psalm config
├── .php-cs-fixer.php     # PHP-CS-Fixer config
├── Makefile              # Development shortcuts
├── DEVELOPMENT.md        # Detailed dev guide
├── CONTRIBUTING.md       # Contribution guidelines
├── DEPLOYMENT.md         # Deployment instructions
└── SECURITY.md           # Security best practices
```

## Development Tools

This project uses modern PHP development tools:

### Testing
- **PHPUnit**: Unit and integration testing with coverage

### Code Style
- **PHP_CodeSniffer**: PSR-12 compliance
- **PHP-CS-Fixer**: Advanced code formatting

### Static Analysis
- **PHPStan**: Static analysis (level: max)
- **Psalm**: Type checking and bug detection

### Code Quality
- **PHPMD**: Code smell detection

### Commands

```bash
# Testing
composer test              # Run tests
composer test:coverage     # With coverage report

# Code Style
composer lint              # Check style
composer lint:fix          # Auto-fix style issues
composer cs-fix            # Advanced fixes

# Static Analysis
composer analyse           # Run PHPStan
composer psalm             # Run Psalm

# Code Quality
composer phpmd             # Mess detection

# All-in-One
composer quality           # All quality checks
composer check-all         # Quality + tests
```

See [DEVELOPMENT.md](DEVELOPMENT.md) for detailed development guide.

## Development Workflow

### Using Git Hooks

Pre-commit hooks automatically check:
- PHP syntax errors
- PSR-12 code style
- Static analysis (PHPStan)

Install with:
```bash
./scripts/setup-hooks.sh
```

### Creating Features

1. Create feature branch:
```bash
git checkout -b feature/your-feature
```

2. Make changes and ensure quality:
```bash
make quality
make test
```

3. Commit (hooks run automatically):
```bash
git add .
git commit -m "feat: add new feature"
```

4. Push and create PR:
```bash
git push origin feature/your-feature
gh pr create
```

## Continuous Integration

GitHub Actions automatically runs on every push and PR:

### Test Pipeline
- Tests against PHP 7.4, 8.0, 8.1, 8.2, 8.3
- Generates coverage reports
- Uploads to Codecov

### Code Quality Pipeline
- PHP_CodeSniffer (PSR-12)
- PHPStan (maximum level)
- Psalm (strict mode)
- PHPMD (code smells)

### Security Pipeline
- Composer audit for vulnerabilities
- Dependency security checks

## How It Works

1. **Registration**: Users enter their name and address on the main form
2. **Validation**: The system validates required fields
3. **Verification**: A confirmation message is displayed with instructions
4. **Postcard**: Users receive a postcard with a verification code (implementation pending)

## Security Considerations

⚠️ **Important**: Before deploying to production, see [SECURITY.md](SECURITY.md) for:
- Input sanitization
- SQL injection prevention
- CSRF protection
- Rate limiting
- HTTPS requirements
- Email validation

## Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for:
- Code of conduct
- Development workflow
- Coding standards
- Pull request process
- Testing requirements

Quick checklist:
- ✅ Follow PSR-12 standards
- ✅ Write tests for new features
- ✅ Pass all quality checks (`make quality`)
- ✅ Update documentation
- ✅ Keep commits focused and atomic

## Documentation

- [DEVELOPMENT.md](DEVELOPMENT.md) - Development environment setup
- [CONTRIBUTING.md](CONTRIBUTING.md) - How to contribute
- [DEPLOYMENT.md](DEPLOYMENT.md) - Deployment instructions
- [SECURITY.md](SECURITY.md) - Security best practices

## License

MIT License - feel free to use this project for your neighborhood initiatives!

## Roadmap

- [ ] Database integration for address storage
- [ ] Email notification system
- [ ] Admin dashboard for verification management
- [ ] Mobile-responsive design improvements
- [ ] API for third-party integrations
- [ ] Multi-language support
- [ ] OAuth/SSO authentication
- [ ] Geocoding integration
- [ ] Analytics dashboard

## Support

For issues, questions, or suggestions:
- [Open an issue](https://github.com/coolrey3/Meet-The-Block/issues)
- Check [DEVELOPMENT.md](DEVELOPMENT.md) for troubleshooting
- Review existing issues before creating new ones

## Acknowledgments

Built with ❤️ for bringing neighborhoods together.

---

**Note**: After cloning, run `composer install` to generate `composer.lock` with exact dependency versions.
