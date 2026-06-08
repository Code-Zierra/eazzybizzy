<?php
/**
 * Cart Model
 * Supports both guest (session) and authenticated users
 */
namespace App\Models;

use PDO;

class Cart extends BaseModel
{
    protected string $table = 'cart';

    public function getCartItems(?int $userId, ?string $sessionId): array
    {
        if ($userId) {
            $stmt = $this->db->prepare("
                SELECT c.*, p.name, p.slug, p.price, p.sale_price, p.images, p.stock, p.status,
                       u.store_name, u.store_slug
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                JOIN users u ON p.vendor_id = u.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC
            ");
            $stmt->execute([$userId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT c.*, p.name, p.slug, p.price, p.sale_price, p.images, p.stock, p.status,
                       u.store_name, u.store_slug
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                JOIN users u ON p.vendor_id = u.id
                WHERE c.session_id = ? AND c.user_id IS NULL
                ORDER BY c.created_at DESC
            ");
            $stmt->execute([$sessionId]);
        }
        return $stmt->fetchAll();
    }

    public function addItem(?int $userId, ?string $sessionId, int $productId, int $quantity = 1): bool
    {
        // Check if item already exists
        if ($userId) {
            $check = $this->db->prepare("SELECT id, quantity FROM {$this->table} WHERE user_id = ? AND product_id = ?");
            $check->execute([$userId, $productId]);
        } else {
            $check = $this->db->prepare("SELECT id, quantity FROM {$this->table} WHERE session_id = ? AND product_id = ? AND user_id IS NULL");
            $check->execute([$sessionId, $productId]);
        }

        $existing = $check->fetch();
        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            $stmt = $this->db->prepare("UPDATE {$this->table} SET quantity = ? WHERE id = ?");
            return $stmt->execute([$newQty, $existing['id']]);
        }

        return $this->create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]) > 0;
    }

    public function updateQuantity(int $cartId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->delete($cartId);
        }
        $stmt = $this->db->prepare("UPDATE {$this->table} SET quantity = ? WHERE id = ?");
        return $stmt->execute([$quantity, $cartId]);
    }

    public function removeItem(int $cartId): bool
    {
        return $this->delete($cartId);
    }

    public function clearCart(?int $userId, ?string $sessionId): bool
    {
        if ($userId) {
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE user_id = ?");
            $stmt->execute([$userId]);
        }
        if ($sessionId) {
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE session_id = ? AND user_id IS NULL");
            $stmt->execute([$sessionId]);
        }
        return true;
    }

    public function mergeSessionToUser(string $sessionId, int $userId): void
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE session_id = ? AND user_id IS NULL");
        $stmt->execute([$sessionId]);
        $items = $stmt->fetchAll();

        foreach ($items as $item) {
            $this->addItem($userId, null, $item['product_id'], $item['quantity']);
        }

        // Clear session cart
        $this->db->prepare("DELETE FROM {$this->table} WHERE session_id = ? AND user_id IS NULL")
                 ->execute([$sessionId]);
    }

    public function getCartTotal(?int $userId, ?string $sessionId): float
    {
        $items = $this->getCartItems($userId, $sessionId);
        $total = 0;
        foreach ($items as $item) {
            $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
            $total += $price * $item['quantity'];
        }
        return $total;
    }

    public function getCartCount(?int $userId, ?string $sessionId): int
    {
        $items = $this->getCartItems($userId, $sessionId);
        return array_sum(array_column($items, 'quantity'));
    }
}
