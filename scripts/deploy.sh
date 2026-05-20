#!/usr/bin/env bash
set -euo pipefail

DEPLOY_USER=${DEPLOY_USER:-}
DEPLOY_HOST=${DEPLOY_HOST:-}
DEPLOY_PATH=${DEPLOY_PATH:-}
DEPLOY_PORT=${DEPLOY_PORT:-22}

if [[ -z "$DEPLOY_USER" || -z "$DEPLOY_HOST" || -z "$DEPLOY_PATH" ]]; then
  echo "Error: set DEPLOY_USER, DEPLOY_HOST and DEPLOY_PATH environment variables."
  echo "Example: DEPLOY_USER=ubuntu DEPLOY_HOST=192.168.0.50 DEPLOY_PATH=/var/www/gurufix-prod ./scripts/deploy.sh"
  exit 1
fi

echo "Deploying to $DEPLOY_USER@$DEPLOY_HOST:$DEPLOY_PATH"
ssh -p "$DEPLOY_PORT" "$DEPLOY_USER@$DEPLOY_HOST" "mkdir -p '$DEPLOY_PATH'"
rsync -az --delete --exclude='.git' --exclude='.env' --exclude='storage/' --exclude='.github/' ./ "$DEPLOY_USER@$DEPLOY_HOST:$DEPLOY_PATH"
ssh -p "$DEPLOY_PORT" "$DEPLOY_USER@$DEPLOY_HOST" "cd '$DEPLOY_PATH' && docker compose pull || true && docker compose up -d --build"
