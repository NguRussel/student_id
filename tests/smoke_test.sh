#!/usr/bin/env bash
# tests/smoke_test.sh
#
# Post-deployment smoke test. Run against a live app instance (local
# docker-compose or the Kubernetes NodePort) to confirm the core pages
# are actually reachable before we call a deployment "successful".
#
# Usage:
#   BASE_URL=http://localhost:8080 bash tests/smoke_test.sh

set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080}"
PAGES=("index.html" "login.html" "signup.html")
FAILED=0

echo "Running smoke tests against: $BASE_URL"

for page in "${PAGES[@]}"; do
    url="${BASE_URL}/${page}"
    status=$(curl -s -o /dev/null -w "%{http_code}" "$url" || echo "000")
    if [ "$status" = "200" ]; then
        echo "[PASS] $url -> $status"
    else
        echo "[FAIL] $url -> $status"
        FAILED=1
    fi
done

if [ "$FAILED" -ne 0 ]; then
    echo "Smoke tests FAILED."
    exit 1
fi

echo "All smoke tests passed."
