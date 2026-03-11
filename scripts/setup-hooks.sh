#!/bin/bash
#
# Setup Git hooks for Meet The Block
# Run this after cloning the repository

set -e

echo "Setting up Git hooks..."

# Configure Git to use custom hooks path
git config core.hooksPath .githooks

echo "✅ Git hooks configured!"
echo ""
echo "Pre-commit hook will run automatically before each commit."
echo "It checks:"
echo "  - PHP syntax"
echo "  - Code style (PHPCS)"
echo "  - Static analysis (PHPStan)"
echo ""
echo "To skip checks (not recommended): git commit --no-verify"
