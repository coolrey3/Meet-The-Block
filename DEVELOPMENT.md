# Development Guide

This guide covers setting up your development environment and using the available tooling for Meet The Block.

## Quick Start

```bash
# Clone the repository
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block

# Install dependencies
composer install

# Setup Git hooks (recommended)
./scripts/setup-hooks.sh

# Run tests
composer test

# Check code quality
composer quality
```

## Prerequisites

- PHP 7.4 or higher (PHP 8.3 recommended)
- Composer 2.x
- Git

## Development Tools

This project uses several tools to maintain code quality:

### Testing
- **PHPUnit**: Unit and integration testing
  ```bash
  composer test                 # Run all tests
  composer test:coverage        # Generate coverage report
  ```

### Code Style
- **PHP_CodeSniffer**: PSR-12 compliance checking
  ```bash
  composer lint                 # Check code style
  composer lint:fix             # Auto-fix style issues
  ```

- **PHP-CS-Fixer**: Advanced code formatting
  ```bash
  composer cs-fix               # Fix code style automatically
  ```

### Static Analysis
- **PHPStan**: Static analysis at maximum level
  ```bash
  composer analyse              # Run PHPStan analysis
  ```

- **Psalm**: Additional static analysis with type checking
  ```bash
  composer psalm                # Run Psalm analysis
  ```

### Code Quality
- **PHPMD**: Detects code smells and potential issues
  ```bash
  composer phpmd                # Run mess detector
  ```

### All-in-One Commands
```bash
composer quality                # Run all quality checks
composer check-all              # Run quality + tests
```

## Git Hooks

Pre-commit hooks automatically run before each commit to ensure code quality:

### Installing Hooks
```bash
./scripts/setup-hooks.sh
```

This configures Git to use hooks from `.githooks/` directory.

### What the Pre-Commit Hook Checks
1. PHP syntax errors
2. PSR-12 code style compliance
3. PHPStan static analysis

### Bypassing Hooks (Not Recommended)
```bash
git commit --no-verify
```

## Project Structure

```
Meet-The-Block/
├── .github/
│   └── workflows/          # GitHub Actions CI/CD
├── .githooks/              # Git hooks
├── scripts/                # Utility scripts
├── src/                    # Source code
│   └── Validator.php       # Example class
├── tests/                  # Test files
│   └── ValidatorTest.php   # Example tests
├── vendor/                 # Composer dependencies (gitignored)
├── coverage/               # Test coverage reports (gitignored)
├── composer.json           # Dependencies and scripts
├── phpunit.xml.dist        # PHPUnit configuration
├── phpcs.xml               # PHP_CodeSniffer configuration
├── phpstan.neon            # PHPStan configuration
├── psalm.xml               # Psalm configuration
└── .php-cs-fixer.php       # PHP-CS-Fixer configuration
```

## Configuration Files

### PHPUnit (`phpunit.xml.dist`)
- Test configuration
- Coverage settings
- Bootstrap file

### PHP_CodeSniffer (`phpcs.xml`)
- PSR-12 standard enforcement
- File paths to check
- Exclusion patterns

### PHPStan (`phpstan.neon`)
- Analysis level: max
- Paths to analyze
- Type checking rules

### Psalm (`psalm.xml`)
- Error level: 3
- Find unused code
- Type coverage

### PHP-CS-Fixer (`.php-cs-fixer.php`)
- PSR-12 compliance
- Additional formatting rules
- Array syntax preferences

## Workflow

### 1. Create a Feature Branch
```bash
git checkout -b feature/your-feature-name
```

### 2. Make Changes
Write your code following PSR-12 standards.

### 3. Run Quality Checks
```bash
composer quality
```

### 4. Run Tests
```bash
composer test
```

### 5. Commit Changes
The pre-commit hook will automatically run checks:
```bash
git add .
git commit -m "feat: add new feature"
```

### 6. Push and Create PR
```bash
git push origin feature/your-feature-name
gh pr create
```

## CI/CD Pipeline

GitHub Actions automatically runs on every push and PR:

### Test Job
- Tests against PHP 7.4, 8.0, 8.1, 8.2, 8.3
- Generates coverage reports
- Uploads to Codecov

### Code Quality Job
- PHP_CodeSniffer
- PHPStan
- Psalm
- PHPMD

### Security Job
- Composer security audit
- Checks for vulnerable dependencies

## Troubleshooting

### Composer Install Fails
```bash
# Clear cache and reinstall
rm -rf vendor composer.lock
composer install
```

### PHPStan Errors
```bash
# Generate baseline to ignore existing issues
vendor/bin/phpstan analyse --generate-baseline
```

### Tests Failing Locally
```bash
# Clear test cache
rm -rf .phpunit.result.cache
composer test
```

### Pre-commit Hook Issues
```bash
# Reinstall hooks
./scripts/setup-hooks.sh

# Or temporarily bypass (not recommended)
git commit --no-verify
```

## Best Practices

1. **Write Tests First**: Follow TDD principles
2. **Keep Functions Small**: Single responsibility
3. **Document Complex Logic**: Add PHPDoc comments
4. **Run Quality Checks**: Before every commit
5. **Follow PSR Standards**: PSR-4, PSR-12
6. **Type Everything**: Use strict types and type hints
7. **Handle Errors**: Don't suppress errors silently

## Resources

- [PSR-12: Extended Coding Style](https://www.php-fig.org/psr/psr-12/)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)
- [Psalm Documentation](https://psalm.dev/docs/)

## Getting Help

- Check [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidelines
- Review existing code for examples
- Open an issue for questions or bugs
- Read the [README.md](README.md) for project overview
