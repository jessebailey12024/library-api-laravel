#!/bin/bash
# Tests every endpoint. Each protected endpoint is tried with a missing token,
# an invalid token, and a valid token.
# Usage: bash test_curl.sh   (the stack must be running: bash setup.sh)
API_URL="${API_URL:-http://localhost:8000/api}"
EMAIL="librarian@library.test"
PASSWORD="password123"
BAD_TOKEN="invalid-token-123"

PASS=0; FAIL=0
BODY=$(mktemp); trap 'rm -f "$BODY"' EXIT

# req "label" EXPECTED_STATUS METHOD PATH [TOKEN] [JSON_BODY]
req() {
  local label="$1" expected="$2" method="$3" path="$4" token="$5" data="$6"
  local args=(-s -o "$BODY" -w "%{http_code}" -X "$method" "$API_URL$path" -H "Accept: application/json")
  [ -n "$token" ] && args+=(-H "Authorization: Bearer $token")
  [ -n "$data" ] && args+=(-H "Content-Type: application/json" -d "$data")
  STATUS=$(curl "${args[@]}")
  if [ "$STATUS" = "$expected" ]; then
    PASS=$((PASS+1)); echo "PASS [$STATUS] $label"
  else
    FAIL=$((FAIL+1)); echo "FAIL [$STATUS, expected $expected] $label"
  fi
  echo "     $(head -c 200 "$BODY")"
}

# Run the three token checks for one protected endpoint
protected() {
  local label="$1" method="$2" path="$3" data="$4"
  req "$label: missing token -> 401" 401 "$method" "$path" "" "$data"
  req "$label: invalid token -> 401" 401 "$method" "$path" "$BAD_TOKEN" "$data"
}

echo "=== 1. Login (POST /login) ==="
req "login: wrong password" 401 POST /login "" "{\"email\":\"$EMAIL\",\"password\":\"wrong\"}"
req "login: missing fields -> 422" 422 POST /login "" '{}'
req "login: valid credentials" 200 POST /login "" "{\"email\":\"$EMAIL\",\"password\":\"$PASSWORD\"}"
TOKEN=$(sed -E 's/.*"token":"([^"]+)".*/\1/' "$BODY")
if [ -z "$TOKEN" ] || [ "$TOKEN" = "$(cat "$BODY")" ]; then
  echo "Could not read the token. Is the stack running?"; exit 1
fi

echo; echo "=== 2. Public reads ==="
req "GET /books" 200 GET /books
req "GET /summary" 200 GET /summary
req "GET /lookup?isbn=9780547928227 (The Hobbit)" 200 GET "/lookup?isbn=9780547928227"
req "GET /lookup without isbn -> 422" 422 GET /lookup
req "GET /lookup unknown isbn -> 404" 404 GET "/lookup?isbn=0000000000"
req "GET /books/999999 -> 404" 404 GET /books/999999

echo; echo "=== 3. POST /books (protected) ==="
NEW='{"title":"Dune","author":"Frank Herbert","isbn":"TEST-'$(date +%s)'","quantity":1}'
protected "POST /books" POST /books "$NEW"
req "POST /books: valid token -> 201" 201 POST /books "$TOKEN" "$NEW"
ID=$(grep -o '"id":[0-9]*' "$BODY" | head -1 | cut -d: -f2)
echo "     created book id=$ID"
req "POST /books: missing title -> 422" 422 POST /books "$TOKEN" '{"author":"X"}'
req "GET /books/{id}" 200 GET "/books/$ID"

echo; echo "=== 4. PUT /books/{id} (protected) ==="
PUT='{"title":"Dune (Revised)","author":"Frank Herbert","isbn":null,"quantity":1}'
protected "PUT /books/$ID" PUT "/books/$ID" "$PUT"
req "PUT: valid token" 200 PUT "/books/$ID" "$TOKEN" "$PUT"
req "PUT: missing author -> 422" 422 PUT "/books/$ID" "$TOKEN" '{"title":"X","quantity":1}'

echo; echo "=== 5. PATCH /books/{id} (protected) ==="
protected "PATCH /books/$ID" PATCH "/books/$ID" '{"quantity":1}'
req "PATCH: valid token" 200 PATCH "/books/$ID" "$TOKEN" '{"quantity":1}'
req "PATCH: empty body -> 422" 422 PATCH "/books/$ID" "$TOKEN" '{}'

echo; echo "=== 6. GET /loans (protected) ==="
protected "GET /loans" GET /loans
req "GET /loans: valid token" 200 GET /loans "$TOKEN"

echo; echo "=== 7. POST /checkout/{id} and POST /books/{id}/return (protected) ==="
protected "POST /checkout/$ID" POST "/checkout/$ID"
protected "POST /books/$ID/return" POST "/books/$ID/return"
req "checkout: valid token (last copy) -> 201" 201 POST "/checkout/$ID" "$TOKEN" '{"borrower_name":"Test Reader"}'
req "checkout: out of stock -> 400" 400 POST "/checkout/$ID" "$TOKEN"
req "checkout: unknown book -> 404" 404 POST /checkout/999999 "$TOKEN"
req "return: valid token" 200 POST "/books/$ID/return" "$TOKEN"
req "return: no active loan -> 400" 400 POST "/books/$ID/return" "$TOKEN"

echo; echo "=== 8. DELETE /books/{id} (protected) ==="
protected "DELETE /books/$ID" DELETE "/books/$ID"
req "DELETE: valid token" 200 DELETE "/books/$ID" "$TOKEN"
req "GET deleted book -> 404" 404 GET "/books/$ID"

echo; echo "=== 9. /me and /logout (protected) ==="
protected "GET /me" GET /me
req "GET /me: valid token" 200 GET /me "$TOKEN"
protected "POST /logout" POST /logout
req "logout: valid token" 200 POST /logout "$TOKEN"
req "token revoked after logout -> 401" 401 GET /me "$TOKEN"

echo; echo "=== Result: $PASS passed, $FAIL failed ==="
[ "$FAIL" -eq 0 ]
