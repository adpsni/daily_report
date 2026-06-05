<?php
// csrf.php
session_start();

/**
 * Generate a new CSRF token and store it in session.
 * Returns the token string.
 * Options: single-use tokens stored in array with expiry.
 */
function csrf_generate_token(int $length = 32, int $ttl_seconds = 900): string {
    if (!isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
        $_SESSION['csrf_tokens'] = [];
    }

    // token as hex (length bytes -> 2*length hex chars)
    $token = bin2hex(random_bytes($length));
    $expires = time() + $ttl_seconds;

    // store token with expiry
    $_SESSION['csrf_tokens'][$token] = $expires;

    // cleanup expired tokens
    foreach ($_SESSION['csrf_tokens'] as $t => $exp) {
        if ($exp < time()) {
            unset($_SESSION['csrf_tokens'][$t]);
        }
    }

    return $token;
}

/**
 * Validate a token. Returns true if valid, and (optionally) consumes it.
 */
function csrf_validate_token(?string $token, bool $consume = true): bool {
    if (empty($token) || !isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
        return false;
    }

    // find token
    if (!array_key_exists($token, $_SESSION['csrf_tokens'])) {
        return false;
    }

    // check expiry
    if ($_SESSION['csrf_tokens'][$token] < time()) {
        // expired
        unset($_SESSION['csrf_tokens'][$token]);
        return false;
    }

    // valid -> consume if requested
    if ($consume) {
        unset($_SESSION['csrf_tokens'][$token]);
    }

    return true;
}

/**
 * Helper to echo hidden input for a form (generate token if needed).
 */
function csrf_input(): string {
    $token = csrf_generate_token();
    return '<input type="hidden" name="csrf_token" value="'.htmlspecialchars($token, ENT_QUOTES, 'UTF-8').'">';
}

/**
 * Validate token from request (POST or header) and return boolean.
 * Use this in form handlers at start of request.
 */
function csrf_check_request(bool $consume = true): bool {
    // Prefer header for AJAX
    $headerToken = null;
    // Some setups: Apache may put headers into $_SERVER as HTTP_X_CSRF_TOKEN
    if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'];
    } elseif (!empty($_SERVER['X-CSRF-TOKEN'])) {
        $headerToken = $_SERVER['X-CSRF-TOKEN'];
    }

    $postToken = $_POST['csrf_token'] ?? null;

    // choose token: header first, then post
    $token = $headerToken ?: $postToken;

    return csrf_validate_token($token, $consume);
}
