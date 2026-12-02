<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    private ?array $jsonBody = null;

    public function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public function path(): string { return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; }
    public function query(): array { return $_GET; }
    public function input(): array
    {
        if ($this->jsonBody !== null) return $this->jsonBody;
        $raw = file_get_contents('php://input') ?: '';
        $decoded = json_decode($raw, true);
        $this->jsonBody = is_array($decoded) ? $decoded : $_POST;
        return $this->jsonBody;
    }
    public function user(): ?array { return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null; }
    public function isSeller(): bool { return ($this->user()['role'] ?? null) === 'seller'; }
}
