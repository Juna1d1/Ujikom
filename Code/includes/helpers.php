<?php

function ensureSessionStarted(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

function setFlash(string $icon, string $title, string $text): void
{
    ensureSessionStarted();
    $_SESSION['flash_alert'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

function getFlash(): ?array
{
    ensureSessionStarted();
    if (!isset($_SESSION['flash_alert']) || !is_array($_SESSION['flash_alert'])) {
        return null;
    }

    $flash = $_SESSION['flash_alert'];
    unset($_SESSION['flash_alert']);
    return $flash;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}
