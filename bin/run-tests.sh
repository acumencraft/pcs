#!/bin/bash

# Run all tests with coverage report
echo "Running automated tests with coverage report..."

# Make sure phpunit is available
if [ ! -f "bin/phpunit" ]; then
    echo "PHPUnit not found in bin/phpunit. Installing..."
    composer require --dev symfony/phpunit-bridge
fi

# Create directory for coverage report
mkdir -p var/coverage

# Run tests with coverage
php bin/phpunit --coverage-html var/coverage

# Check test result
if [ $? -eq 0 ]; then
    echo "✅ All tests passed!"
    echo "Coverage report generated in var/coverage/index.html"
    
    # Open coverage report if xdg-open is available (Linux)
    if command -v xdg-open &> /dev/null; then
        echo "Opening coverage report..."
        xdg-open var/coverage/index.html
    fi
else
    echo "❌ Tests failed!"
    exit 1
fi