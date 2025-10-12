# Contributing to Firecrawl PHP SDK

Thank you for considering contributing to the Firecrawl PHP SDK! This document outlines the process for contributing to this project.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [Development Setup](#development-setup)
- [Making Changes](#making-changes)
- [Testing](#testing)
- [Code Quality](#code-quality)
- [Submitting Changes](#submitting-changes)
- [Coding Standards](#coding-standards)

## Code of Conduct

This project adheres to a code of conduct. By participating, you are expected to uphold this code. Please be respectful and considerate in your interactions with other contributors.

## Getting Started

1. **Fork the repository** on GitHub
2. **Clone your fork** locally:
   ```bash
   git clone https://github.com/YOUR-USERNAME/firecrawl-php-sdk.git
   cd firecrawl-php-sdk
   ```
3. **Add the upstream repository**:
   ```bash
   git remote add upstream https://github.com/HelgeSverre/firecrawl-php-sdk.git
   ```

## Development Setup

### Requirements

- PHP 8.3 or higher
- Composer
- Git

### Installation

1. **Install dependencies**:

   ```bash
   composer install
   ```

2. **Set up environment variables** (for running tests against the real API):
   ```bash
   cp .env.example .env
   # Edit .env and add your FIRECRAWL_API_KEY
   ```

### Using Docker (Recommended)

If you prefer to use Docker for a consistent development environment:

```bash
# Build the Docker image
make build

# Run tests
make test

# Run tests with coverage
make coverage

# Open a shell in the container
make shell

# Format code
docker compose run --rm runner composer format

# Run static analysis
docker compose run --rm runner composer analyse
```

## Making Changes

1. **Create a new branch** for your feature or bug fix:

   ```bash
   git checkout -b feature/your-feature-name
   # or
   git checkout -b fix/your-bug-fix
   ```

2. **Make your changes** following our [coding standards](#coding-standards)

3. **Write or update tests** for your changes

4. **Update documentation** if needed (README.md, inline comments, etc.)

## Testing

Run the test suite to ensure your changes don't break existing functionality:

```bash
# Run all tests
composer test

# Run tests with coverage
composer coverage

# Run type coverage check
composer type-coverage

# Run specific test file
vendor/bin/pest tests/Unit/FirecrawlClientTest.php
```

### Writing Tests

- Place unit tests in `tests/Unit/`
- Place integration tests in `tests/Integration/`
- Use descriptive test names that explain what is being tested
- Follow the Arrange-Act-Assert pattern
- Use Pest's syntax for clarity

Example:

```php
it('can scrape a URL with options', function () {
    // Arrange
    $client = new FirecrawlClient(apiKey: 'test-key');
    $options = new ScrapeOptions(formats: [Format::Markdown]);

    // Act
    $result = $client->scrape('https://example.com', $options);

    // Assert
    expect($result)->toBeInstanceOf(Document::class);
});
```

## Code Quality

We maintain high code quality standards. Before submitting your PR, please ensure:

### 1. Code Style (PSR-12)

Format your code using Laravel Pint:

```bash
composer format
```

### 2. Static Analysis (PHPStan)

Run PHPStan to catch potential issues:

```bash
composer analyse
```

All code must pass PHPStan level 6 with no errors.

### 3. Type Coverage

Check type coverage:

```bash
composer type-coverage
```

Aim for high type coverage by adding proper type hints.

## Submitting Changes

1. **Commit your changes** with clear, descriptive messages:

   ```bash
   git commit -m "feat: add support for new API endpoint"
   ```

   Follow [Conventional Commits](https://www.conventionalcommits.org/):
   - `feat:` - New feature
   - `fix:` - Bug fix
   - `docs:` - Documentation changes
   - `style:` - Code style changes (formatting, etc.)
   - `refactor:` - Code refactoring
   - `test:` - Test changes
   - `chore:` - Maintenance tasks

2. **Push to your fork**:

   ```bash
   git push origin feature/your-feature-name
   ```

3. **Create a Pull Request** on GitHub:
   - Use a clear, descriptive title
   - Fill out the PR template completely
   - Link any related issues
   - Ensure all CI checks pass

## Coding Standards

### General Guidelines

- Follow PSR-12 coding style
- Use PHP 8.3+ features (readonly properties, constructor property promotion, etc.)
- Type hint everything (parameters, return types, properties)
- Use strict types: `declare(strict_types=1);`
- Use named arguments for clarity when appropriate
- Prefer composition over inheritance
- Keep methods small and focused (single responsibility)
- Write self-documenting code with clear variable names

### Documentation

- Add PHPDoc blocks for public methods
- Include `@param` and `@return` tags
- Document complex logic with inline comments
- Update README.md for new features
- Add examples for new functionality

### Example

```php
<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Configuration options for scraping operations.
 */
final readonly class ScrapeOptions
{
    /**
     * Create scrape options.
     *
     * @param array<Format> $formats Output formats to request
     * @param bool $onlyMainContent Extract only main content
     * @param int|null $timeout Request timeout in milliseconds
     */
    public function __construct(
        public array $formats = [],
        public bool $onlyMainContent = false,
        public ?int $timeout = null,
    ) {}

    /**
     * Convert to array for API request.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'formats' => array_map(
                fn (Format $f) => $f->value,
                $this->formats
            ),
            'onlyMainContent' => $this->onlyMainContent,
            'timeout' => $this->timeout,
        ];
    }
}
```

### Class Structure

1. Declare strict types
2. Namespace
3. Imports (alphabetically sorted)
4. Class docblock
5. Constants
6. Properties
7. Constructor
8. Public methods
9. Protected methods
10. Private methods

## Questions?

If you have questions about contributing, feel free to:

- Open an issue for discussion
- Check existing issues and PRs
- Contact the maintainers

Thank you for contributing to Firecrawl PHP SDK!
