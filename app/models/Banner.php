<?php
/**
 * Banner Model
 */
namespace App\Models;

class Banner extends BaseModel
{
    protected string $table = 'banners';

    public function getByPosition(string $position, int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE position = ? AND is_active = 1 
            ORDER BY sort_order, created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$position, $limit]);
        return $stmt->fetchAll();
    }
}
