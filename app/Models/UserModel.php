<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class UserModel
{
    public function __construct(private PDO $db) {}

    public function findByGoogleSub(string $sub): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE google_sub = :google_sub LIMIT 1');
        $statement->execute(['google_sub' => $sub]);
        return $statement->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => strtolower(trim($email))]);
        return $statement->fetch() ?: null;
    }

    public function linkGoogleSub(int $userId, string $sub): bool
    {
        $statement = $this->db->prepare('UPDATE users SET google_sub = :google_sub WHERE id = :id AND google_sub IS NULL');
        $statement->execute(['google_sub' => $sub, 'id' => $userId]);
        return $statement->rowCount() === 1;
    }

    public function createGoogleBuyer(string $name, string $email, string $sub): array
    {
        $statement = $this->db->prepare(
            "INSERT INTO users (name, email, google_sub, password_hash, role) VALUES (:name, :email, :google_sub, NULL, 'buyer')"
        );
        $statement->execute([
            'name' => mb_substr(trim($name), 0, 100),
            'email' => strtolower(trim($email)),
            'google_sub' => $sub,
        ]);
        $user = $this->findByGoogleSub($sub);
        if ($user === null) {
            throw new \RuntimeException('Akun Google berhasil dibuat tetapi tidak dapat dimuat.');
        }
        return $user;
    }
}
