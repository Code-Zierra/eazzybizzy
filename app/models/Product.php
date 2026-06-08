<?php
/**
 * Product Model
 */
namespace App\Models;

use PDO;

class Product extends BaseModel
{
    protected string $table = 'products';

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug, 
                   u.name as vendor_name, u.store_name, u.store_slug, u.store_logo
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            JOIN users u ON p.vendor_id = u.id
            WHERE p.slug = ? AND p.status = 'active'
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getFeatured(int $limit = 8): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, u.store_name, u.store_slug
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            JOIN users u ON p.vendor_id = u.id
            WHERE p.featured = 1 AND p.status = 'active'
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getByCategory(int $categoryId, array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = "p.category_id = ? AND p.status = 'active'";
        $params = [$categoryId];

        if (!empty($filters['min_price'])) {
            $where .= " AND p.price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where .= " AND p.price <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['vendor_id'])) {
            $where .= " AND p.vendor_id = ?";
            $params[] = $filters['vendor_id'];
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} p WHERE {$where}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $params[] = $perPage;
        $params[] = $offset;

        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, u.store_name, u.store_slug
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            JOIN users u ON p.vendor_id = u.id
            WHERE {$where}
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        return [
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function getByVendor(int $vendorId, int $page = 1, int $perPage = 12): array
    {
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE vendor_id = ?");
        $countStmt->execute([$vendorId]);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            WHERE p.vendor_id = ?
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$vendorId, $perPage, $offset]);

        return [
            'products' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function search(string $query, int $page = 1, int $perPage = 12): array
    {
        $search = "%{$query}%";
        $countStmt = $this->db->prepare("
            SELECT COUNT(*) FROM {$this->table} 
            WHERE (name LIKE ? OR description LIKE ? OR short_description LIKE ?) 
            AND status = 'active'
        ");
        $countStmt->execute([$search, $search, $search]);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, u.store_name, u.store_slug
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            JOIN users u ON p.vendor_id = u.id
            WHERE (p.name LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)
            AND p.status = 'active'
            ORDER BY p.featured DESC, p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$search, $search, $search, $perPage, $offset]);

        return [
            'products' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function getRelated(int $productId, int $categoryId, int $limit = 4): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, u.store_name
            FROM {$this->table} p
            JOIN categories c ON p.category_id = c.id
            JOIN users u ON p.vendor_id = u.id
            WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
            ORDER BY p.featured DESC, RAND()
            LIMIT ?
        ");
        $stmt->execute([$categoryId, $productId, $limit]);
        return $stmt->fetchAll();
    }

    public function updateStock(int $productId, int $quantity): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET stock = stock - ? WHERE id = ? AND stock >= ?");
        return $stmt->execute([$quantity, $productId, $quantity]);
    }
}
