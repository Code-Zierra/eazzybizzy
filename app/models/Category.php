<?php
/**
 * Category Model
 */
namespace App\Models;

class Category extends BaseModel
{
    protected string $table = 'categories';

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getActive(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order, name");
        return $stmt->fetchAll();
    }

    public function getWithProductCount(): array
    {
        $stmt = $this->db->query("
            SELECT c.*, COUNT(p.id) as product_count 
            FROM {$this->table} c 
            LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active'
            WHERE c.is_active = 1 
            GROUP BY c.id 
            ORDER BY c.sort_order, c.name
        ");
        return $stmt->fetchAll();
    }
}
