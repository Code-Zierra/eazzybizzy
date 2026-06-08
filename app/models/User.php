<?php
/**
 * User Model
 */
namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function findByStoreSlug(string $slug): ?array
    {
        return $this->findBy('store_slug', $slug);
    }

    public function getVendors(int $limit = 8): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE role = 'vendor' AND is_active = 1 ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->create($data);
    }

    public function verifyPassword(string $plain, string $hashed): bool
    {
        return password_verify($plain, $hashed);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update($id, ['password' => password_hash($newPassword, PASSWORD_BCRYPT)]);
    }
}
