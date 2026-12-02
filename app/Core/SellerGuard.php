<?php
declare(strict_types=1);

namespace App\Core;

final class SellerGuard
{
    public static function requireSeller(Request $request): array
    {
        $user = $request->user();

        if ($user === null) {
            Response::error('Silakan masuk sebagai penjual LouMart.', 401);
        }

        if (($user['role'] ?? null) !== 'seller') {
            Response::error('Akses ditolak: khusus akun penjual LouMart', 403);
        }

        return $user;
    }
}
