# Meet The Block

[![CI](https://github.com/coolrey3/Meet-The-Block/actions/workflows/ci.yml/badge.svg)](https://github.com/coolrey3/Meet-The-Block/actions/workflows/ci.yml)

Meet The Block is a neighborhood address verification system that helps residents connect with their neighbors through a simple postcard verification process.

## Features

- Address registration and verification
- First and last name validation
- User-friendly web interface
- Postcard verification code system

## Requirements

- PHP 7.4 or higher
- Web server (Apache, Nginx, etc.)
- Composer (for development dependencies)

## Installation

### For Production

1. Clone the repository:
```bash
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block
```

2. Configure your web server to serve the project directory

3. Access `meettheblock.html` in your browser

### For Development

1. Clone the repository:
```bash
git clone https://github.com/coolrey3/Meet-The-Block.git
cd Meet-The-Block
```

2. Install development dependencies:
```bash
composer install
```

3. Run the development server:
```bash
php -S localhost:8000
```

4. Visit `http://localhost:8000/meettheblock.html` in your browser

## Project Structure

```
Meet-The-Block/
├── meettheblock.html      # Main registration form
├── verifyaddress.php      # Address verification logic
├── submittedaddress.php   # Post-submission handler
├── leapyear.php          # Utility script
├── test.html             # Test page
├── styles.css            # Styling
├── src/                  # Source code (PSR-4 autoloaded)
├── tests/                # PHPUnit tests
├── vendor/               # Composer dependencies (not in git)
└── .github/workflows/    # CI/CD configuration
```

## Development

### Running Tests

Run the full test suite:
```bash
composer test
```

Run tests with coverage report:
```bash
composer test:coverage
```

### Code Style

Check code style:
```bash
composer lint
```

Auto-fix code style issues:
```bash
composer lint:fix
```

### Continuous Integration

This project uses GitHub Actions for CI/CD. On every push and pull request:

- Tests run against PHP 7.4, 8.0, 8.1, and 8.2
- Code style is checked against PSR-12 standards
- Coverage reports are generated

## How It Works

1. **Registration**: Users enter their name and address on the main form
2. **Validation**: The system validates required fields
3. **Verification**: A confirmation message is displayed with instructions
4. **Postcard**: Users receive a postcard with a verification code (implementation pending)

## Security Considerations

⚠️ **Important**: This is a legacy codebase. Before deploying to production:

1. Sanitize all user inputs to prevent XSS attacks
2. Use prepared statements to prevent SQL injection
3. Implement CSRF protection
4. Add rate limiting to prevent abuse
5. Use HTTPS for all communications
6. Validate and sanitize email addresses if implemented

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Contribution Guidelines

- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Keep commits focused and atomic

## License

MIT License - feel free to use this project for your neighborhood initiatives!

## Roadmap

- [ ] Database integration for address storage
- [ ] Email notification system
- [ ] Admin dashboard for verification management
- [ ] Mobile-responsive design improvements
- [ ] API for third-party integrations
- [ ] Multi-language support

## Support

For issues, questions, or suggestions, please [open an issue](https://github.com/coolrey3/Meet-The-Block/issues) on GitHub.

## Acknowledgments

Built with ❤️ for bringing neighborhoods together.
