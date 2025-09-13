#!/bin/bash

# Quality Assurance Script
# This script runs various code quality checks on the project

echo "Running code quality checks..."

# Check if PHP_CodeSniffer is installed
if ! command -v phpcs &> /dev/null; then
    echo "PHP_CodeSniffer not found. Installing..."
    composer require --dev squizlabs/php_codesniffer
fi

# Check if PHPStan is installed
if [ ! -f "vendor/bin/phpstan" ]; then
    echo "PHPStan not found. Installing..."
    composer require --dev phpstan/phpstan
fi

# Check if PHP Mess Detector is installed
if [ ! -f "vendor/bin/phpmd" ]; then
    echo "PHP Mess Detector not found. Installing..."
    composer require --dev phpmd/phpmd
fi

# Create directories for reports
mkdir -p var/qa/phpcs
mkdir -p var/qa/phpmd
mkdir -p var/qa/phpstan

echo "-------------------------------------"
echo "Running PHP CodeSniffer (PSR-12)..."
echo "-------------------------------------"
vendor/bin/phpcs --standard=PSR12 --report=summary --report-file=var/qa/phpcs/report.txt src/

echo "-------------------------------------"
echo "Running PHPStan (level 5)..."
echo "-------------------------------------"
vendor/bin/phpstan analyse src --level=5 > var/qa/phpstan/report.txt

echo "-------------------------------------"
echo "Running PHP Mess Detector..."
echo "-------------------------------------"
vendor/bin/phpmd src html codesize,unusedcode,naming > var/qa/phpmd/report.html

echo "-------------------------------------"
echo "Checking Symfony deprecations..."
echo "-------------------------------------"
php bin/console debug:container --deprecations > var/qa/symfony_deprecations.txt

echo "-------------------------------------"
echo "Checking Symfony security vulnerabilities..."
echo "-------------------------------------"
php bin/console security:check > var/qa/security_check.txt

echo "-------------------------------------"
echo "All quality checks completed!"
echo "Reports saved in var/qa/ directory."
echo "-------------------------------------"