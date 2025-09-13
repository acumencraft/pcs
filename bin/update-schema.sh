#!/bin/bash

# This script updates the database schema for the new entities

# Set text colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}Starting database schema update...${NC}"

# Make a backup of the database
echo -e "${YELLOW}Creating database backup...${NC}"
php bin/console doctrine:database:dump --file=var/backup/db_backup_$(date +%Y%m%d%H%M%S).sql

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Database backup created successfully${NC}"
else
    echo -e "${RED}✗ Failed to create database backup${NC}"
    echo -e "${YELLOW}Do you want to continue without a backup? (y/n)${NC}"
    read -r continue_without_backup
    
    if [ "$continue_without_backup" != "y" ]; then
        echo -e "${YELLOW}Aborting schema update${NC}"
        exit 1
    fi
fi

# Validate the current schema
echo -e "${YELLOW}Validating current schema...${NC}"
php bin/console doctrine:schema:validate

# Generate migration
echo -e "${YELLOW}Generating database migration...${NC}"
php bin/console doctrine:migrations:diff

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Migration generated successfully${NC}"
else
    echo -e "${RED}✗ Failed to generate migration${NC}"
    exit 1
fi

# Confirm execution
echo -e "${YELLOW}Do you want to execute the migration now? (y/n)${NC}"
read -r execute_migration

if [ "$execute_migration" = "y" ]; then
    echo -e "${YELLOW}Executing migration...${NC}"
    php bin/console doctrine:migrations:migrate --no-interaction
    
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ Migration executed successfully${NC}"
    else
        echo -e "${RED}✗ Failed to execute migration${NC}"
        exit 1
    fi
else
    echo -e "${YELLOW}Migration not executed. You can run it later with:${NC}"
    echo "php bin/console doctrine:migrations:migrate"
fi

# Validate schema again
echo -e "${YELLOW}Validating updated schema...${NC}"
php bin/console doctrine:schema:validate

echo -e "${YELLOW}Schema update process completed${NC}"