# Makefile for Meet The Block
# Provides convenient shortcuts for common development tasks

.PHONY: help install update test coverage lint lint-fix analyse psalm phpmd cs-fix quality check-all clean setup-hooks

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-20s\033[0m %s\n", $$1, $$2}'

install: ## Install composer dependencies
	composer install

update: ## Update composer dependencies
	composer update

test: ## Run test suite
	composer test

coverage: ## Generate test coverage report
	composer test:coverage
	@echo "Coverage report generated in coverage/ directory"

lint: ## Check code style with PHP_CodeSniffer
	composer lint

lint-fix: ## Auto-fix code style issues
	composer lint:fix

analyse: ## Run PHPStan static analysis
	composer analyse

psalm: ## Run Psalm static analysis
	composer psalm

phpmd: ## Run PHP Mess Detector
	composer phpmd

cs-fix: ## Fix code style with PHP-CS-Fixer
	composer cs-fix

quality: ## Run all quality checks (lint, analyse, psalm)
	composer quality

check-all: ## Run all checks (quality + tests)
	composer check-all

clean: ## Remove generated files
	rm -rf vendor
	rm -rf coverage
	rm -rf build
	rm -f composer.lock
	rm -f .phpunit.result.cache
	rm -f .php-cs-fixer.cache

setup-hooks: ## Install Git hooks
	./scripts/setup-hooks.sh

init: install setup-hooks ## Initialize development environment
	@echo "✅ Development environment ready!"
	@echo "Run 'make test' to verify everything works"
