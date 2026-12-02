<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\UserModel;
use App\Services\GoogleAuthService;
use PDO;
use PDOException;
use Throwable;

final class AuthController
{
    private UserModel $users;

    public function __construct(
        PDO $db,
        private GoogleAuthService $googleAuth,
        private string $googleClientId
    ) {
        $this->users = new UserModel($db);
    }

    public function login(Request $req): never
    {
        $data = $req->input();
        if (isset($data['google_profile'])) {
            Response::error('Login Google harus menggunakan token Google Identity Services.', 422);
        }

        $email = strtolower(trim((string)($data['email'] ?? '')));
        $requestedRole = in_array($data['role'] ?? 'buyer', ['buyer', 'seller'], true)
            ? (string)($data['role'] ?? 'buyer')
            : 'buyer';
        $user = $this->users->findByEmail($email);

        if (
            $user === null
            || !is_string($user['password_hash'] ?? null)
            || !password_verify((string)($data['password'] ?? ''), $user['password_hash'])
        ) {
            Response::error('Email atau password salah.', 401);
        }
        if (($user['role'] ?? null) !== $requestedRole) {
            Response::error('Peran akun tidak sesuai.', 403);
        }

        $this->startUserSession($user);
        Response::json(['user' => $this->publicUser($user)]);
    }

    public function googleLogin(Request $req): never
    {
        $data = $req->input();
        $context = $data['context'] ?? null;
        if (!in_array($context, ['buyer', 'seller'], true)) {
            Response::error('Konteks login tidak valid.', 422);
        }

        $credential = $data['credential'] ?? null;
        if (!is_string($credential) || trim($credential) === '') {
            Response::error('Token Google wajib dikirim.', 422);
        }

        try {
            $profile = $this->googleAuth->verifyCredential($credential);
        } catch (Throwable $exception) {
            Response::error($exception->getMessage() ?: 'Verifikasi Google gagal.', 401);
        }

        try {
            $user = $this->users->findByGoogleSub($profile['sub']);
            if ($user === null) {
                $user = $this->users->findByEmail($profile['email']);
                if ($user !== null) {
                    if (!empty($user['google_sub']) && !hash_equals((string)$user['google_sub'], $profile['sub'])) {
                        Response::error('Akun LouMart ini sudah terhubung ke akun Google lain.', 409);
                    }
                    if (empty($user['google_sub']) && !$this->users->linkGoogleSub((int)$user['id'], $profile['sub'])) {
                        $user = $this->users->findByGoogleSub($profile['sub']);
                        if ($user === null) {
                            Response::error('Akun Google tidak dapat ditautkan. Silakan coba lagi.', 409);
                        }
                    } else {
                        $user = $this->users->findByGoogleSub($profile['sub']) ?? $user;
                    }
                } elseif ($context === 'seller') {
                    Response::error('Akun penjual belum terdaftar. Hubungi admin LouMart.', 403);
                } else {
                    $user = $this->users->createGoogleBuyer($profile['name'], $profile['email'], $profile['sub']);
                }
            }
        } catch (PDOException) {
            // A concurrent first login may win the unique email/google_sub insert.
            $user = $this->users->findByGoogleSub($profile['sub']);
            if ($user === null) {
                Response::error('Akun Google tidak dapat ditautkan. Silakan coba lagi.', 409);
            }
        }

        if (($context === 'seller' && ($user['role'] ?? null) !== 'seller')) {
            Response::error('Akses ditolak: akun Google ini bukan akun penjual.', 403);
        }
        if (($context === 'buyer' && ($user['role'] ?? null) !== 'buyer')) {
            Response::error('Akses ditolak: akun Google ini bukan akun pembeli.', 403);
        }

        $this->startUserSession($user);
        Response::json(['user' => $this->publicUser($user)]);
    }

    public function config(): never
    {
        Response::json(['google_client_id' => $this->googleClientId]);
    }

    public function me(Request $req): never
    {
        $user = $req->user();
        if (!$user) Response::error('Belum login.', 401);
        Response::json(['user' => $this->publicUser($user)]);
    }

    public function logout(): never
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
            session_destroy();
        }
        Response::json(['message' => 'Berhasil logout.']);
    }

    private function startUserSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = $this->publicUser($user);
    }

    private function publicUser(array $user): array
    {
        unset($user['password_hash'], $user['google_sub']);
        return $user;
    }
}
