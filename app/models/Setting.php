<?php
/**
 * Setting Model
 */
namespace App\Models;

class Setting extends BaseModel
{
    protected string $table = 'settings';

    public function get(string $key, string $default = ''): string
    {
        $setting = $this->findBy('setting_key', $key);
        return $setting ? ($setting['setting_value'] ?? $default) : $default;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM {$this->table}");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function set(string $key, string $value): bool
    {
        $existing = $this->findBy('setting_key', $key);
        if ($existing) {
            return $this->update($existing['id'], ['setting_value' => $value]);
        }
        return $this->create(['setting_key' => $key, 'setting_value' => $value]) > 0;
    }
}
