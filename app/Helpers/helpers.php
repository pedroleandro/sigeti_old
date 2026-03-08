<?php

function url(string $path = null): string
{
    $base = $_ENV['APP_URL'];

    if ($path) {
        return $base . '/' . ltrim($path, '/');
    }

    return $base;
}

function redirect(string $path): void
{
    header("Location: " . url($path));
    exit;
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function csrf_verify(?string $token): bool
{
    if (!$token || !isset($_SESSION['_csrf'])) {
        return false;
    }

    $valid = hash_equals($_SESSION['_csrf'], $token);

    unset($_SESSION['_csrf']);

    return $valid;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function flash_message(): ?string
{
    if (!empty($_SESSION['_flash'])) {

        $flash = $_SESSION['_flash'];

        unset($_SESSION['_flash']);

        return "<div class='alert {$flash['type']}'>{$flash['message']}</div>";
    }

    return null;
}
