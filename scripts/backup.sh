#!/usr/bin/env bash
set -euo pipefail

PROJECT_PATH="$(cd "$(dirname "$0")/.." && pwd)"
BACKUP_DIR="${BACKUP_DIR:-$PROJECT_PATH/backups}"
TIMESTAMP="$(date +'%Y%m%d_%H%M%S')"
BACKUP_FILE="$BACKUP_DIR/backup_$TIMESTAMP.tar.gz"

mkdir -p "$BACKUP_DIR"

echo "Creating backup: $BACKUP_FILE"
tar --exclude='./vendor' --exclude='./node_modules' --exclude='./storage' --exclude='./.git' -czf "$BACKUP_FILE" -C "$PROJECT_PATH" .

echo "Backup saved to $BACKUP_FILE"
