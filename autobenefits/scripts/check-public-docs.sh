#!/bin/sh
# WB-1413: the developer portal's public files must be clean - no internal or non-production
# addresses, no developer comments, no deprecated fields - in the OpenAPI specs and guides
# under the theme's data/ folder. data/ itself must never be served to browsers (its
# .htaccess); the portal pages render what visitors see. The Sandbox address is shared with
# partner credentials, not published.
#
# Run from anywhere:  sh autobenefits/scripts/check-public-docs.sh
# Jenkins runs it in the Lint stage, so a failure stops the deploy. POSIX sh, find and
# grep -E only, so it behaves the same with GNU (Jenkins) and BSD (macOS) tools.

cd "$(dirname "$0")/.." || exit 2
DATA=wp-content/themes/autobenefits/data
fail=0

for dir in "$DATA/openapi" "$DATA/developer"; do
	if [ ! -d "$dir" ]; then
		echo "missing $dir" >&2
		exit 2
	fi
done

# check <what> <extended regex>: prints file:line for every match, case-insensitive.
check() {
	hits=$(find "$DATA/openapi" "$DATA/developer" -type f \( -name '*.json' -o -name '*.html' \) -exec grep -nEiH -e "$2" {} +)
	if [ -n "$hits" ]; then
		printf '%s\n' "$hits" >&2
		echo "^ $1" >&2
		fail=1
	fi
}

check 'internal or private address' '(^|[^0-9.])(10\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}|172\.(1[6-9]|2[0-9]|3[01])\.[0-9]{1,3}\.[0-9]{1,3}|192\.168\.[0-9]{1,3}\.[0-9]{1,3}|127\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}|0\.0\.0\.0)([^0-9]|$)|localhost|[a-z0-9-]\.(internal|local|lan|corp|svc)([^a-z0-9-]|$)'
check 'non-production address' '[a-z0-9-]*(staging|stage|stg|qa|uat|dev|test|sandbox|preprod)[0-9]*[.-]([a-z0-9-]+\.)*(com|net|org|io|in|co)([^a-z0-9-]|$)'
check 'developer comment' '"\$comment"|"x-internal"|(^|[^a-z])(todo|fixme|hack)([^a-z]|$)|<!--'
check 'deprecated field' '"deprecated"[[:space:]]*:[[:space:]]*true'

if ! grep -qs '^[[:space:]]*Require all denied' "$DATA/.htaccess"; then
	echo "$DATA/.htaccess must deny web access (Require all denied)" >&2
	fail=1
fi

if [ "$fail" -eq 0 ]; then
	echo "Public developer docs are clean: $DATA"
fi
exit "$fail"
