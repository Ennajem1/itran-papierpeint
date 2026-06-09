<?php
// src/Core/helpers.php — Global helper functions

/**
 * Return (or generate) the CSRF token for the current session.
 */
function csrf_token(): string {
    global $session;
    if (!$session->get('csrf_token')) {
        $session->set('csrf_token', bin2hex(random_bytes(32)));
    }
    return $session->get('csrf_token');
}

/**
 * Render a hidden CSRF input field — include in every POST form.
 */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

/**
 * Validate the submitted CSRF token. Throws on failure.
 */
function csrf_validate(): void {
    global $session;
    $submitted = $_POST['csrf_token'] ?? '';
    $stored    = $session->get('csrf_token', '');
    if (!hash_equals($stored, $submitted)) {
        http_response_code(403);
        exit('<h1 style="font-family:sans-serif;color:#c0392b;">403 — Requête invalide (CSRF)</h1>');
    }
}

/**
 * Redirect helper.
 */
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

/**
 * Return the WhatsApp number from env, digits only.
 */
function wa_number(): string {
    return preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX');
}
