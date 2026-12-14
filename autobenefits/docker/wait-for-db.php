<?php
// Connectivity check for the entrypoint's wait loop — uses mysqli directly (same as
// wpdb/WordPress core) rather than the mariadb-check CLI, which has its own, stricter TLS
// negotiation stack independent of PHP's and gave false negatives (hard connection failures)
// against databases mysqli connects to just fine. Parses DB_HOST the same way wpdb does:
// "host" or "host:port" (WordPress's documented DB_HOST formats).
$host = getenv('DB_HOST');
$port = 3306;
if ($host !== false && strpos($host, ':') !== false) {
	[$maybeHost, $maybePort] = explode(':', $host, 2);
	if (ctype_digit($maybePort)) {
		$host = $maybeHost;
		$port = (int) $maybePort;
	}
}

$mysqli = @mysqli_connect($host, getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'), $port);
if (!$mysqli) {
	fwrite(STDERR, '[wait-for-db] ' . mysqli_connect_error() . "\n");
	exit(1);
}
exit(0);
