<?php
/**
 * Order Model
 */
namespace App\Models;

use PDO;

class Order extends BaseModel
{
    protected string $table = 'orders';

    public function createOrder(array $orderData, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $orderId = $this->create($orderData);

            $itemStmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, vendor_id, product_name, product_image, price, quantity, total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            foreach ($items as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['vendor_id'],
                    $item['name'],
                    $item['image'] ?? null,
                    $item['price'],
                    $item['quantity'],
                    $item['price'] * $item['quantity']
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getByCustomer(int $customerId, int $page = 1, int $perPage = 10): array
    {
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE customer_id = ?");
        $countStmt->execute([$customerId]);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE customer_id = ? 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$customerId, $perPage, $offset]);

        return [
            'orders' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function getByVendor(int $vendorId, int $page = 1, int $perPage = 10): array
    {
        $countStmt = $this->db->prepare("
            SELECT COUNT(DISTINCT o.id) FROM {$this->table} o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE oi.vendor_id = ?
        ");
        $countStmt->execute([$vendorId]);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT DISTINCT o.* FROM {$this->table} o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE oi.vendor_id = ?
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$vendorId, $perPage, $offset]);

        return [
            'orders' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function countByVendor(int $vendorId): int
{
    $stmt = $this->db->prepare("
        SELECT COUNT(DISTINCT o.id) 
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE oi.vendor_id = ?
    ");
    $stmt->execute([$vendorId]);
    return (int) $stmt->fetchColumn();
}

    public function getOrderDetails(int $orderId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        if (!$order) return null;

        $itemStmt = $this->db->prepare("
            SELECT oi.*, p.slug as product_slug
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $itemStmt->execute([$orderId]);
        $order['items'] = $itemStmt->fetchAll();

        return $order;
    }

    public function getVendorOrderItems(int $orderId, int $vendorId): array
    {
        $stmt = $this->db->prepare("
            SELECT oi.*, p.slug as product_slug
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ? AND oi.vendor_id = ?
        ");
        $stmt->execute([$orderId, $vendorId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $orderId, string $status): bool
    {
        return $this->update($orderId, ['status' => $status]);
    }

    public function updatePayment(int $orderId, string $paymentStatus, string $paypalOrderId, ?string $captureId = null): bool
    {
        return $this->update($orderId, [
            'payment_status' => $paymentStatus,
            'paypal_order_id' => $paypalOrderId,
            'paypal_capture_id' => $captureId
        ]);
    }

    public function getAllOrders(int $page = 1, int $perPage = 20): array
    {
        $countStmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT o.*, u.name as customer_name, u.email as customer_email
            FROM {$this->table} o
            JOIN users u ON o.customer_id = u.id
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);

        return [
            'orders' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function generateOrderNumber(): string
    {
        return 'EB-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }
}
