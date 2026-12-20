#!/usr/bin/env bash
# Usage (Git Bash):
#   export ESPO_URL="http://localhost:8080"
#   read -rs ESPO_API_KEY && export ESPO_API_KEY     # type the key; it stays hidden
#   bash internship/w5d1/api-calls.sh
set -euo pipefail
: "${ESPO_URL:?Set ESPO_URL first}"
: "${ESPO_API_KEY:?Set ESPO_API_KEY first}"
API="${ESPO_URL}/api/v1"

echo "=== 1. GET /Lead : list the 5 newest leads ==="
curl -sS -H "X-Api-Key: ${ESPO_API_KEY}" \
  -w '\nHTTP status: %{http_code}\n' \
  "${API}/Lead?maxSize=5&offset=0&orderBy=createdAt&order=desc"

echo
echo "=== 2. POST /Lead : create a lead ==="
CREATED=$(curl -sS -X POST \
  -H "X-Api-Key: ${ESPO_API_KEY}" -H "Content-Type: application/json" \
  -w '\nHTTP status: %{http_code}' \
  -d '{"firstName":"Priya","lastName":"Sharma","accountName":"Nimbus Labs","emailAddress":"priya.sharma@example.com","source":"Web Site"}' \
  "${API}/Lead")
echo "${CREATED}"
LEAD_ID=$(echo "${CREATED}" | grep -o '"id":"[^"]*"' | head -1 | cut -d'"' -f4)
echo "Created lead id: ${LEAD_ID}"

echo
echo "=== 3. PUT /Lead/{id} : update the new lead's status ==="
curl -sS -X PUT \
  -H "X-Api-Key: ${ESPO_API_KEY}" -H "Content-Type: application/json" \
  -w '\nHTTP status: %{http_code}\n' \
  -d '{"status":"Assigned"}' \
  "${API}/Lead/${LEAD_ID}"