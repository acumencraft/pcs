#!/bin/bash

# Security Testing Script for Role-Based Review System
# This script automates security testing of the role-based content review system

# Set text colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}Starting security testing for the role-based review system...${NC}"
echo "============================================================"

# 1. Run Symfony security checker for known vulnerabilities
echo -e "${YELLOW}1. Checking for known vulnerabilities in dependencies...${NC}"
if command -v symfony > /dev/null; then
    symfony security:check
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ No known vulnerabilities found in dependencies${NC}"
    else
        echo -e "${RED}✗ Known vulnerabilities found. Please check the output above.${NC}"
    fi
else
    echo -e "${YELLOW}Symfony CLI not found. Trying composer directly...${NC}"
    composer require --dev symfony/security-checker
    php bin/console security:check
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ No known vulnerabilities found in dependencies${NC}"
    else
        echo -e "${RED}✗ Known vulnerabilities found. Please check the output above.${NC}"
    fi
fi
echo "============================================================"

# 2. Run PHPUnit security tests
echo -e "${YELLOW}2. Running PHPUnit security tests...${NC}"
php bin/phpunit --filter SecurityVulnerabilityTest
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Security vulnerability tests passed${NC}"
else
    echo -e "${RED}✗ Security vulnerability tests failed. Please check the output above.${NC}"
fi
echo "============================================================"

# 3. Run role-based access control tests
echo -e "${YELLOW}3. Running role-based access control tests...${NC}"
php bin/phpunit --filter RoleBasedAccessControlTest
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Role-based access control tests passed${NC}"
else
    echo -e "${RED}✗ Role-based access control tests failed. Please check the output above.${NC}"
fi
echo "============================================================"

# 4. Test security annotations/attributes in controllers
echo -e "${YELLOW}4. Analyzing security annotations/attributes in controllers...${NC}"
MISSING_SECURITY=0
for file in $(find src/Controller -name "*.php"); do
    # Check if controller has security annotations/attributes
    if ! grep -q "@IsGranted\|#[IsGranted" "$file"; then
        echo -e "${RED}✗ Missing security annotations/attributes in $file${NC}"
        MISSING_SECURITY=1
    fi
done

if [ $MISSING_SECURITY -eq 0 ]; then
    echo -e "${GREEN}✓ All controllers have security annotations/attributes${NC}"
fi
echo "============================================================"

# 5. Check for proper CSRF protection in forms
echo -e "${YELLOW}5. Checking for CSRF protection in forms...${NC}"
MISSING_CSRF=0
for file in $(find src/Form -name "*Type.php"); do
    # Check if form has CSRF protection
    if ! grep -q "->add('_token'" "$file"; then
        if ! grep -q "->enableAutoInitialize()" "$file"; then
            echo -e "${RED}✗ Possible missing CSRF protection in $file${NC}"
            MISSING_CSRF=1
        fi
    fi
done

if [ $MISSING_CSRF -eq 0 ]; then
    echo -e "${GREEN}✓ All forms appear to have CSRF protection${NC}"
fi
echo "============================================================"

# 6. Check for proper input validation
echo -e "${YELLOW}6. Checking for proper input validation...${NC}"
MISSING_VALIDATION=0
for file in $(find src/Entity -name "*.php"); do
    # Check if entity has validation constraints
    if ! grep -q "@Assert\|#[Assert" "$file"; then
        echo -e "${YELLOW}⚠ Entity $file may be missing validation constraints${NC}"
        MISSING_VALIDATION=1
    fi
done

if [ $MISSING_VALIDATION -eq 0 ]; then
    echo -e "${GREEN}✓ All entities have validation constraints${NC}"
fi
echo "============================================================"

# 7. Check for proper escape in Twig templates
echo -e "${YELLOW}7. Checking for proper escaping in Twig templates...${NC}"
UNSAFE_OUTPUT=0
for file in $(find templates -name "*.twig"); do
    # Check for potentially unsafe output
    if grep -q "{{ .*|raw }}" "$file"; then
        echo -e "${YELLOW}⚠ Potentially unsafe raw output in $file${NC}"
        UNSAFE_OUTPUT=1
    fi
done

if [ $UNSAFE_OUTPUT -eq 0 ]; then
    echo -e "${GREEN}✓ No unsafe raw output found in templates${NC}"
fi
echo "============================================================"

# 8. Check role hierarchy configuration
echo -e "${YELLOW}8. Checking role hierarchy configuration...${NC}"
if grep -q "role_hierarchy:" config/packages/security.yaml; then
    echo -e "${GREEN}✓ Role hierarchy is configured${NC}"
    # Extract and display the role hierarchy
    echo "Current role hierarchy:"
    grep -A10 "role_hierarchy:" config/packages/security.yaml | grep -v "role_hierarchy:"
else
    echo -e "${RED}✗ Role hierarchy is not configured in security.yaml${NC}"
fi
echo "============================================================"

# 9. Check for direct object reference vulnerabilities
echo -e "${YELLOW}9. Checking for potential direct object reference vulnerabilities...${NC}"
INSECURE_CONTROLLERS=0
for file in $(find src/Controller -name "*.php"); do
    # Check for find() method calls without security checks
    if grep -q "find(" "$file" && ! grep -q "isGranted\|denyAccessUnlessGranted" "$file"; then
        echo -e "${YELLOW}⚠ Potential direct object reference vulnerability in $file${NC}"
        INSECURE_CONTROLLERS=1
    fi
done

if [ $INSECURE_CONTROLLERS -eq 0 ]; then
    echo -e "${GREEN}✓ No obvious direct object reference vulnerabilities found${NC}"
fi
echo "============================================================"

# 10. Check for proper logout handling
echo -e "${YELLOW}10. Checking logout configuration...${NC}"
if grep -q "logout:" config/packages/security.yaml; then
    echo -e "${GREEN}✓ Logout is configured${NC}"
else
    echo -e "${RED}✗ Logout does not appear to be configured in security.yaml${NC}"
fi
echo "============================================================"

# Summary
echo -e "${YELLOW}Security Testing Summary${NC}"
echo "Please review any warnings or errors above and fix them accordingly."
echo "For a comprehensive security assessment, consider also:"
echo "1. Running OWASP ZAP or similar tool against your application"
echo "2. Conducting manual penetration testing"
echo "3. Performing a code review focused on security"
echo "4. Testing for business logic vulnerabilities"
echo "============================================================"

echo -e "${YELLOW}Security testing completed.${NC}"