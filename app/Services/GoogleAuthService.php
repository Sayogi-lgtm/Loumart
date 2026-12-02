<?php
declare(strict_types=1);

namespace App\Services;

use Google\Client;
use RuntimeException;

final class GoogleAuthService
{
    public function __construct(private string $clientId) {}

    public function verifyCredential(string $idToken): array
    {
        if ($this->clientId === '' || trim($idToken) === '') {
            throw new RuntimeException('Konfigurasi Google Login belum lengkap.');
        }

        $client = new Client();
        $client->setClientId($this->clientId);
        $payload = $client->verifyIdToken($idToken);

        if (!is_array($payload)) {
            throw new RuntimeException('Token Google tidak valid atau sudah kedaluwarsa.');
        }

        $audience = $payload['aud'] ?? null;
        $issuer = $payload['iss'] ?? null;
        $sub = trim((string)($payload['sub'] ?? ''));
        $email = strtolower(trim((string)($payload['email'] ?? '')));
        $emailVerified = $payload['email_verified'] ?? false;

        if (!is_string($audience) || !hash_equals($this->clientId, $audience)) {
            throw new RuntimeException('Token Google ditujukan untuk aplikasi yang berbeda.');
        }
        if (!in_array($issuer, ['accounts.google.com', 'https://accounts.google.com'], true)) {
            throw new RuntimeException('Penerbit token Google tidak valid.');
        }
        if ($sub === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $emailVerified !== true) {
            throw new RuntimeException('Profil Google belum terverifikasi.');
        }

        $name = trim((string)($payload['name'] ?? ''));
        if ($name === '') {
            $name = strstr($email, '@', true) ?: 'Pembeli LouMart';
        }

        return ['sub' => $sub, 'email' => $email, 'name' => mb_substr($name, 0, 100)];
    }
}
