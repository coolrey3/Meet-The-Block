# Contributing to Meet The Block

Thank you for your interest in contributing to Meet The Block! This document provides guidelines and instructions for contributing.

## Getting Started

1. Fork the repository on GitHub
2. Clone your fork locally
3. Set up the development environment
4. Create a feature branch
5. Make your changes
6. Run tests and linters
7. Submit a pull request

## Development Environment Setup

### Prerequisites

- PHP 7.4 or higher
- Composer
- Git

### Installation

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/Meet-The-Block.git
cd Meet-The-Block

# Install dependencies
composer install

# Run tests to verify setup
composer test
```

## Coding Standards

This project follows PSR-12 coding standards.

### Running the Linter

```bash
# Check code style
composer lint

# Auto-fix issues
composer lint:fix
```

### Best Practices

- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions small and focused
- Follow the Single Responsibility Principle
- Write self-documenting code

## Testing

All new features should include tests.

### Writing Tests

Tests are located in the `tests/` directory and use PHPUnit.

Example test structure:
```php
<?php

namespace MeetTheBlock\Tests;

use PHPUnit\Framework\TestCase;

class MyFeatureTest extends TestCase
{
    public function testSomething(): void
    {
        // Arrange
        $expected = 'expected value';
        
        // Act
        $actual = myFunction();
        
        // Assert
        $this->assertEquals($expected, $actual);
    }
}
```

### Running Tests

```bash
# Run all tests
composer test

# Run with coverage
composer test:coverage

# Run specific test file
vendor/bin/phpunit tests/MyFeatureTest.php
```

## Pull Request Process

1. **Create a Feature Branch**
   ```bash
   git checkout -b feature/my-new-feature
   ```

2. **Make Your Changes**
   - Write clean, readable code
   - Follow coding standards
   - Add/update tests
   - Update documentation

3. **Commit Your Changes**
   ```bash
   git add .
   git commit -m "feat: add amazing new feature"
   ```

   Use conventional commit messages:
   - `feat:` for new features
   - `fix:` for bug fixes
   - `docs:` for documentation changes
   - `test:` for test additions/changes
   - `refactor:` for code refactoring
   - `style:` for formatting changes
   - `chore:` for maintenance tasks

4. **Push to Your Fork**
   ```bash
   git push origin feature/my-new-feature
   ```

5. **Open a Pull Request**
   - Go to the original repository on GitHub
   - Click "New Pull Request"
   - Select your fork and branch
   - Fill in the PR template
   - Submit for review

### PR Checklist

Before submitting your PR, ensure:

- [ ] Code follows PSR-12 standards (`composer lint` passes)
- [ ] All tests pass (`composer test` succeeds)
- [ ] New features have tests
- [ ] Documentation is updated
- [ ] Commit messages are clear and follow conventions
- [ ] PR description explains what and why

## Code Review Process

1. A maintainer will review your PR
2. Address any feedback or requested changes
3. Once approved, a maintainer will merge your PR
4. Your contribution will be included in the next release!

## Reporting Bugs

Found a bug? Please [open an issue](https://github.com/coolrey3/Meet-The-Block/issues/new) with:

- Clear title and description
- Steps to reproduce
- Expected vs actual behavior
- PHP version and environment details
- Screenshots if applicable

## Feature Requests

Have an idea? [Open an issue](https://github.com/coolrey3/Meet-The-Block/issues/new) with:

- Clear description of the feature
- Use case and benefits
- Any implementation ideas

## Questions?

Feel free to open an issue with the "question" label or reach out to the maintainers.

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

Thank you for contributing! 🎉
