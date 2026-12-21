#!/usr/bin/env bash
# Usage (Git Bash):
#   export ESPO_URL="http://localhost:8080"
#   read -rs ESPO_API_KEY && export ESPO_API_KEY      # type the key; it stays hidden
#   bash internship/w5d2/api-calls.sh
set -euo pipefail
: "${ESPO_URL:?Set ESPO_URL first}"
: "${ESPO_API_KEY:?Set ESPO_API_KEY first}"
API="${ESPO_URL}/api/v1"

echo "=== 1. POST /Opportunity : create a deal at the first stage ==="
CREATED=$(curl -sS -X POST \
  -H "X-Api-Key: ${ESPO_API_KEY}" -H "Content-Type: application/json" \
  -w '\nHTTP status: %{http_code}' \
  -d '{"name":"Orbit Retail API Deal","stage":"Prospecting","amount":150000,"closeDate":"2027-02-28"}' \
  "${API}/Opportunity")
echo "${CREATED}"
OPP_ID=$(echo "${CREATED}" | grep -o '"id":"[^"]*"' | head -1 | cut -d'"' -f4)
echo "Opportunity id: ${OPP_ID}"

echo
echo "=== 2. PUT /Opportunity/{id} : move the deal to the closing stage ==="
curl -sS -X PUT \
  -H "X-Api-Key: ${ESPO_API_KEY}" -H "Content-Type: application/json" \
  -w '\nHTTP status: %{http_code}\n' \
  -d '{"stage":"Closed Won"}' \
  "${API}/Opportunity/${OPP_ID}"

echo
echo "=== 3. GET /Opportunity/{id} : read it back to verify ==="
curl -sS -H "X-Api-Key: ${ESPO_API_KEY}" \
  -w '\nHTTP status: %{http_code}\n' \
  "${API}/Opportunity/${OPP_ID}"

echo
echo "=== 4 (bonus). POST /Task : link a follow-up task to the deal ==="
curl -sS -X POST \
  -H "X-Api-Key: ${ESPO_API_KEY}" -H "Content-Type: application/json" \
  -w '\nHTTP status: %{http_code}\n' \
  -d "{\"name\":\"Send contract\",\"status\":\"Not Started\",\"priority\":\"High\",\"parentType\":\"Opportunity\",\"parentId\":\"${OPP_ID}\"}" \
  "${API}/Task"