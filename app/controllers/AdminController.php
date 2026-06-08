<?php
/**
 * Admin Controller
 * Admin panel for managing categories, users, orders
 */
namespace App\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Banner;

class AdminController extends BaseController
{
    public function __construct()
    {
        require_role('admin');
    }

    public function dashboard(): void
    {
        $userModel = new User();
        $orderModel = new Order();
        $productModel = new Product();

        $stats = [
            'total_users' => $userModel->count(),
            'total_vendors' => $userModel->count("role = 'vendor'"),
            'total_orders' => $orderModel->count(),
            'total_products' => $productModel->count(),
            'total_revenue' => 0,
        ];

        $revenueStmt = $orderModel->db->query("SELECT SUM(total) as revenue FROM orders WHERE payment_status = 'paid'");
        $stats['total_revenue'] = (float) ($revenueStmt->fetchColumn() ?? 0);

        $recentOrders = $orderModel->getAllOrders(1, 5);
        $recentUsers = $userModel->all('created_at DESC');
        $recentUsers = array_slice($recentUsers, 0, 5);

        $this->view('admin/dashboard', compact('stats', 'recentOrders', 'recentUsers'));
    }

    public function categories(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->all('sort_order, name');
        $this->view('admin/categories', compact('categories'));
    }

    public function addCategory(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request.';
            } else {
                $data = [
                    'name' => trim($_POST['name'] ?? ''),
                    'slug' => slugify(trim($_POST['name'] ?? '')),
                    'description' => trim($_POST['description'] ?? ''),
                    'icon' => trim($_POST['icon'] ?? ''),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                ];

                if (empty($data['name'])) {
                    $errors['name'] = 'Category name is required.';
                }

                if (empty($errors)) {
                    $categoryModel = new Category();
                    $categoryModel->create($data);
                    flash('success', 'Category added.');
                    redirect(url('admin/categories'));
                }
            }
        }
        $this->view('admin/add_category', compact('errors'));
    }

    public function editCategory(): void
    {
        $categoryId = (int) ($_GET['id'] ?? 0);
        $categoryModel = new Category();
        $category = $categoryModel->find($categoryId);

        if (!$category) {
            flash('error', 'Category not found.');
            redirect(url('admin/categories'));
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request.';
            } else {
                $data = [
                    'name' => trim($_POST['name'] ?? ''),
                    'slug' => slugify(trim($_POST['name'] ?? '')),
                    'description' => trim($_POST['description'] ?? ''),
                    'icon' => trim($_POST['icon'] ?? ''),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ];

                if (empty($data['name'])) {
                    $errors['name'] = 'Category name is required.';
                }

                if (empty($errors)) {
                    $categoryModel->update($categoryId, $data);
                    flash('success', 'Category updated.');
                    redirect(url('admin/categories'));
                }
            }
        }

        $this->view('admin/edit_category', compact('category', 'errors'));
    }

    public function deleteCategory(): void
    {
        $categoryId = (int) ($_GET['id'] ?? 0);
        $categoryModel = new Category();
        $categoryModel->delete($categoryId);
        flash('success', 'Category deleted.');
        redirect(url('admin/categories'));
    }

    public function users(): void
    {
        $userModel = new User();
        $users = $userModel->all('created_at DESC');
        $this->view('admin/users', compact('users'));
    }

    public function toggleUser(): void
    {
        $userId = (int) ($_GET['id'] ?? 0);
        $userModel = new User();
        $user = $userModel->find($userId);

        if ($user) {
            $userModel->update($userId, ['is_active' => $user['is_active'] ? 0 : 1]);
            flash('success', 'User status updated.');
        }
        redirect(url('admin/users'));
    }

    public function orders(): void
    {
        $orderModel = new Order();
        $page = (int) ($_GET['p'] ?? 1);
        $result = $orderModel->getAllOrders($page, 20);
        $this->view('admin/orders', $result);
    }

    public function orderDetail(): void
    {
        $orderId = (int) ($_GET['id'] ?? 0);
        $orderModel = new Order();
        $order = $orderModel->getOrderDetails($orderId);

        if (!$order) {
            flash('error', 'Order not found.');
            redirect(url('admin/orders'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'] ?? 'pending';
            $orderModel->updateStatus($orderId, $status);
            flash('success', 'Order status updated.');
            redirect(url('admin/orders'));
        }

        $this->view('admin/order_detail', compact('order'));
    }
}
