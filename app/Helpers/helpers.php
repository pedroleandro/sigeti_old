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
    $url = url($path);

    header("Location: {$url}");
    exit;
}
