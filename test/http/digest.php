<?php

/**
 * digest.php - Test HTTP endpoint that requires Digest authentication.
 *
 * The credentials are not verified. Used by FileTest to verify that the request
 * libcurl resends after the 401 challenge is not refused as a redirect.
 */

if (!isset($_SERVER['PHP_AUTH_DIGEST'])) {
    \header('WWW-Authenticate: Digest realm="test", qop="auth", nonce="0123456789abcdef"', true, 401);

    return;
}

echo 'DIGEST-BODY';
