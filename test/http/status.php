<?php

/**
 * status.php - Test HTTP endpoint that answers with a given status code and body.
 *
 * The 'code' query parameter sets the status, 'size' the length of the body,
 * which is declared, and 'to' an optional Location target. Used by FileTest to
 * verify how getUrlData() handles 3xx responses.
 */

$code = isset($_GET['code']) && \is_string($_GET['code']) ? (int) $_GET['code'] : 200;
$size = isset($_GET['size']) && \is_string($_GET['size']) ? \max(0, (int) $_GET['size']) : 4;

if (isset($_GET['to']) && \is_string($_GET['to'])) {
    \header('Location: ' . $_GET['to']);
}

\http_response_code($code);
\header('Content-Length: ' . $size);

echo \str_repeat('B', $size);
