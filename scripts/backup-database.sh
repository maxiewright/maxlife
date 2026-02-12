#!/bin/bash

# MaxLife Database Backup Script
# This script creates daily backups of the database

# Configuration
BACKUP_DIR="/backups/maxlife"
DB_NAME="maxlife"
DB_USER="maxlife_user"
RETENTION_DAYS=30

# Create backup directory if it doesn't exist
mkdir -p $BACKUP_DIR

# Generate backup filename with timestamp
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="$BACKUP_DIR/maxlife_$TIMESTAMP.sql"

# Perform backup
if [ "$DB_CONNECTION" = "pgsql" ]; then
    PGPASSWORD=$DB_PASSWORD pg_dump -U $DB_USER -h $DB_HOST -p $DB_PORT $DB_NAME > $BACKUP_FILE
elif [ "$DB_CONNECTION" = "mysql" ]; then
    mysqldump -u $DB_USER -p$DB_PASSWORD -h $DB_HOST -P $DB_PORT $DB_NAME > $BACKUP_FILE
fi

# Compress backup
gzip $BACKUP_FILE

# Remove backups older than retention period
find $BACKUP_DIR -name "maxlife_*.sql.gz" -mtime +$RETENTION_DAYS -delete

# Log backup completion
echo "$(date): Backup completed - $BACKUP_FILE.gz" >> $BACKUP_DIR/backup.log

