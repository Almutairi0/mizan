#!/usr/bin/env bash
# Mizan automated smoke tests (black-box, over HTTP).
# Needs: bash, curl, grep. Start the app first, then run:
#   BASE=http://localhost:8000 bash tests/smoke_test.sh
#   BASE=http://localhost/mizan/public bash tests/smoke_test.sh    (XAMPP)
# Uses the demo account from database/schema.sql. Re-import the schema for a clean run.

BASE="${BASE:-http://localhost:8000}"
U="$BASE/index.php"
JAR=$(mktemp); JAR2=$(mktemp); OUT=$(mktemp)
PASS=0; FAIL=0
STAMP=$(date +%s)
TODAY=$(date +%F)
TOMORROW=$(date -d tomorrow +%F 2>/dev/null || date -v+1d +%F)

check() { # id, description, condition-result
    if [ "$3" = "0" ]; then PASS=$((PASS+1)); printf 'PASS  %s  %s\n' "$1" "$2";
    else FAIL=$((FAIL+1)); printf 'FAIL  %s  %s\n' "$1" "$2"; fi
}
token() { grep -o 'name="_token" value="[a-f0-9]*"' "$OUT" | head -1 | sed 's/.*value="//; s/"//'; }
get()  { curl -s -b "$1" -c "$1" -o "$OUT" -w '%{http_code} %{redirect_url}' "$2"; }
post() { local jar="$1" url="$2"; shift 2; curl -s -b "$jar" -c "$jar" -o "$OUT" -w '%{http_code} %{redirect_url}' "$url" "$@"; }
has()  { grep -q -- "$1" "$OUT"; echo $?; }

# TC01 Login page loads
r=$(get "$JAR" "$U?page=auth&action=login"); [[ $r == 200* ]] && [ "$(has 'id="loginForm"')" = 0 ]; check TC01 "Login page loads" $?
TOKEN=$(token)

# TC02 Protected page redirects to login when logged out
r=$(get "$JAR" "$U?page=transactions"); [[ $r == 302*auth* ]]; check TC02 "Logged-out user is redirected to login" $?

# TC03 Wrong password is rejected
get "$JAR" "$U?page=auth&action=login" >/dev/null; TOKEN=$(token)
r=$(post "$JAR" "$U?page=auth&action=login" --data-urlencode "_token=$TOKEN" -d "email=demo@mizan.test" -d "password=wrong123")
[[ $r == 200* ]] && [ "$(has 'Incorrect email or password')" = 0 ]; check TC03 "Wrong password shows an error" $?

# TC04 Valid login opens the dashboard
r=$(post "$JAR" "$U?page=auth&action=login" --data-urlencode "_token=$TOKEN" -d "email=demo@mizan.test" -d "password=Demo@1234")
[[ $r == 302*dashboard* ]]; c1=$?
get "$JAR" "$U?page=dashboard" >/dev/null; [ $c1 = 0 ] && [ "$(has 'Recent transactions')" = 0 ]; check TC04 "Valid login opens the dashboard" $?
TOKEN=$(token)

# TC05 Create a transaction (Create)
DESC="Smoke test lunch $STAMP"
r=$(post "$JAR" "$U?page=transactions&action=store" --data-urlencode "_token=$TOKEN" -d "amount=42.50" -d "category_id=3" -d "txn_date=$TODAY" --data-urlencode "description=$DESC")
[[ $r == 302* ]]; check TC05 "Valid transaction is saved" $?

# TC06 List and search show it (Read)
get "$JAR" "$U?page=transactions&month=&q=$STAMP" >/dev/null
[ "$(has "$DESC")" = 0 ] && [ "$(has '42.50')" = 0 ]; check TC06 "New transaction appears in list and search" $?
TID=$(grep -o 'action=edit&amp;id=[0-9]*' "$OUT" | head -1 | grep -o '[0-9]*$')

# TC07 Negative amount rejected by the server
r=$(post "$JAR" "$U?page=transactions&action=store" --data-urlencode "_token=$TOKEN" -d "amount=-5" -d "category_id=3" -d "txn_date=$TODAY")
[[ $r == 200* ]] && [ "$(has 'greater than 0')" = 0 ]; check TC07 "Negative amount is rejected" $?

# TC08 Future date rejected by the server
r=$(post "$JAR" "$U?page=transactions&action=store" --data-urlencode "_token=$TOKEN" -d "amount=10" -d "category_id=3" -d "txn_date=$TOMORROW")
[[ $r == 200* ]] && [ "$(has 'cannot be in the future')" = 0 ]; check TC08 "Future date is rejected" $?

# TC09 Update the transaction (Update)
r=$(post "$JAR" "$U?page=transactions&action=update" --data-urlencode "_token=$TOKEN" -d "id=$TID" -d "amount=55.00" -d "category_id=4" -d "txn_date=$TODAY" --data-urlencode "description=$DESC edited")
get "$JAR" "$U?page=transactions&month=&q=$STAMP" >/dev/null
[[ $r == 302* ]] && [ "$(has "$DESC edited")" = 0 ] && [ "$(has '55.00')" = 0 ]; check TC09 "Transaction can be edited" $?

# TC10 Request without CSRF token is refused
r=$(post "$JAR" "$U?page=transactions&action=delete" -d "id=$TID"); [[ $r == 419* ]]; check TC10 "Request without CSRF token is refused" $?

# TC11 HTML in a description is escaped (XSS)
post "$JAR" "$U?page=transactions&action=store" --data-urlencode "_token=$TOKEN" -d "amount=1" -d "category_id=3" -d "txn_date=$TODAY" --data-urlencode "description=<script>alert($STAMP)</script>" >/dev/null
get "$JAR" "$U?page=transactions&month=&q=$STAMP" >/dev/null
[ "$(has "<script>alert($STAMP)")" = 1 ] && [ "$(has "&lt;script&gt;alert($STAMP)")" = 0 ]; check TC11 "Script in description is shown as text" $?
XID=$(grep -o 'action=edit&amp;id=[0-9]*' "$OUT" | grep -o '[0-9]*$' | sort -n | tail -1)

# TC12 Category in use cannot be deleted
post "$JAR" "$U?page=categories&action=delete" --data-urlencode "_token=$TOKEN" -d "id=4" >/dev/null
get "$JAR" "$U?page=categories" >/dev/null; [ "$(has 'is used by')" = 0 ]; check TC12 "Category in use cannot be deleted" $?

# TC13 Another user cannot open this user's transaction
get "$JAR2" "$U?page=auth&action=register" >/dev/null; T2=$(token)
post "$JAR2" "$U?page=auth&action=register" --data-urlencode "_token=$T2" --data-urlencode "name=Tester $STAMP" -d "email=t$STAMP@mizan.test" -d "password=Passw0rd1" -d "password_confirm=Passw0rd1" >/dev/null
r=$(get "$JAR2" "$U?page=transactions&action=edit&id=$TID"); [[ $r == 302* ]]; check TC13 "Other users' transactions are not accessible" $?

# TC14 Duplicate email cannot register
get "$JAR2" "$U?page=auth&action=logout" >/dev/null
JAR3=$(mktemp); get "$JAR3" "$U?page=auth&action=register" >/dev/null; T3=$(token)
r=$(post "$JAR3" "$U?page=auth&action=register" --data-urlencode "_token=$T3" -d "name=Copy" -d "email=demo@mizan.test" -d "password=Passw0rd1" -d "password_confirm=Passw0rd1")
[[ $r == 200* ]] && [ "$(has 'already exists')" = 0 ]; check TC14 "Duplicate email is rejected at sign-up" $?

# TC15 Delete the transactions (Delete)
post "$JAR" "$U?page=transactions&action=delete" --data-urlencode "_token=$TOKEN" -d "id=$TID" >/dev/null
post "$JAR" "$U?page=transactions&action=delete" --data-urlencode "_token=$TOKEN" -d "id=$XID" >/dev/null
get "$JAR" "$U?page=transactions&month=&q=$STAMP" >/dev/null; [ "$(has 'No transactions match')" = 0 ]; check TC15 "Transaction can be deleted" $?

# TC16 Logout ends the session
post "$JAR" "$U?page=auth&action=logout" --data-urlencode "_token=$TOKEN" >/dev/null
r=$(get "$JAR" "$U?page=dashboard"); [[ $r == 302*auth* ]]; check TC16 "Logout ends the session" $?

rm -f "$JAR" "$JAR2" "$JAR3" "$OUT"
echo "----"
echo "$PASS passed, $FAIL failed"
[ "$FAIL" = 0 ]
