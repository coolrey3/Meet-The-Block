# Security Policy

## Supported Versions

Currently supported versions with security updates:

| Version | Supported          |
| ------- | ------------------ |
| main    | :white_check_mark: |

## Reporting a Vulnerability

We take security seriously. If you discover a security vulnerability in Meet The Block, please report it responsibly.

### How to Report

**DO NOT** open a public GitHub issue for security vulnerabilities.

Instead, please report security issues via:

1. **Email**: Create an issue marked as "Security" and we'll reach out
2. **GitHub Security Advisory**: Use GitHub's private vulnerability reporting feature

### What to Include

Please include:

- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if you have one)
- Your contact information

### Response Timeline

- **Initial Response**: Within 48 hours
- **Status Update**: Within 7 days
- **Fix Timeline**: Depends on severity
  - Critical: 1-7 days
  - High: 7-30 days
  - Medium: 30-90 days
  - Low: Best effort

### Security Best Practices for Users

When deploying Meet The Block:

1. **Always use HTTPS** - Never transmit user data over HTTP
2. **Keep PHP Updated** - Use the latest stable PHP version
3. **Sanitize Inputs** - The codebase includes basic validation, but add your own layers
4. **Use Prepared Statements** - If adding database functionality
5. **Rate Limiting** - Implement rate limiting on form submissions
6. **CSRF Protection** - Add CSRF tokens to forms
7. **Content Security Policy** - Add appropriate CSP headers
8. **Regular Updates** - Keep dependencies updated
9. **Monitor Logs** - Watch for suspicious activity
10. **Backup Regularly** - Maintain regular backups of data

## Known Security Considerations

This is a legacy codebase with the following known security considerations:

### Current Issues

1. **No Input Sanitization**: The original code lacks proper input validation and sanitization
2. **No CSRF Protection**: Forms don't include CSRF tokens
3. **No Rate Limiting**: No protection against form spam or brute force
4. **SQL Injection Risk**: If database is added without prepared statements
5. **XSS Vulnerabilities**: User input is not escaped in output

### Improvements Made

- Added Validator class with input sanitization methods
- Documented security best practices
- Provided deployment security checklist

### Recommended Improvements

Before production deployment:

```php
// Example: Secure form processing
<?php
session_start();

// CSRF Protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }
}

// Input Validation
require_once 'vendor/autoload.php';
use MeetTheBlock\Validator;

$firstname = Validator::sanitize($_POST['firstname'] ?? '');
$lastname = Validator::sanitize($_POST['lastname'] ?? '');
$address = Validator::sanitize($_POST['address'] ?? '');

if (!Validator::isValidName($firstname)) {
    die('Invalid first name');
}

if (!Validator::isValidName($lastname)) {
    die('Invalid last name');
}

if (!Validator::isValidAddress($address)) {
    die('Invalid address');
}

// Rate Limiting (example using simple file-based approach)
$ip = $_SERVER['REMOTE_ADDR'];
$rate_limit_file = "/tmp/rate_limit_$ip";
$max_requests = 5;
$time_window = 3600; // 1 hour

// ... implement rate limiting logic ...
?>
```

## Acknowledgments

We appreciate security researchers who responsibly disclose vulnerabilities. Contributors will be acknowledged (with permission) in our security advisories.

## Questions?

For non-security questions, please open a regular GitHub issue or discussion.

Thank you for helping keep Meet The Block secure! 🔒
