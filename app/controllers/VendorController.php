<?php
/**
 * Vendor Controller
 * Vendor dashboard and product management
 */
namespace App\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class VendorController extends BaseController
{
    public function __construct()
    {
        require_role('vendor');
    }

    public function dashboard(): void
    {
        $user = current_user();
        $productModel = new Product();
        $orderModel = new Order();

        $products = $productModel->getByVendor($user['id'], 1, 5);
        $orders = $orderModel->getByVendor($user['id'], 1, 5);
        $totalProducts = $productModel->count('vendor_id = ?', [$user['id']]);
        $totalOrders = $orderModel->countByVendor($user['id']);

        $this->view('vendor/dashboard', compact('products', 'orders', 'totalProducts', 'totalOrders', 'user'));
    }

    public function products(): void
    {
        $user = current_user();
        $productModel = new Product();
        $page = (int) ($_GET['p'] ?? 1);
        $result = $productModel->getByVendor($user['id'], $page, 12);
        $this->view('vendor/products', array_merge($result, ['user' => $user]));
    }

    public function addProduct(): void
    {
        $user = current_user();
        $categoryModel = new Category();
        $categories = $categoryModel->getActive();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request.';
            } else {
                $data = [
                    'vendor_id' => $user['id'],
                    'category_id' => (int) ($_POST['category_id'] ?? 0),
                    'name' => trim($_POST['name'] ?? ''),
                    'slug' => slugify(trim($_POST['name'] ?? '')),
                    'description' => trim($_POST['description'] ?? ''),
                    'short_description' => trim($_POST['short_description'] ?? ''),
                    'price' => (float) ($_POST['price'] ?? 0),
                    'sale_price' => !empty($_POST['sale_price']) ? (float) $_POST['sale_price'] : null,
                    'stock' => (int) ($_POST['stock'] ?? 0),
                    'sku' => trim($_POST['sku'] ?? ''),
                    'status' => $_POST['status'] ?? 'active',
                    'featured' => isset($_POST['featured']) ? 1 : 0,
                ];

                $rules = [
                    'name' => 'required|min:2|max:200',
                    'price' => 'required|numeric',
                    'stock' => 'required|numeric',
                    'category_id' => 'required|numeric',
                ];

                $errors = $this->validate($data, $rules);

                if (empty($errors)) {
                    $images = [];
                    if (!empty($_FILES['images']['name'][0])) {
                        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                                $file = [
                                    'name' => $_FILES['images']['name'][$key],
                                    'tmp_name' => $tmpName,
                                    'error' => $_FILES['images']['error'][$key],
                                    'size' => $_FILES['images']['size'][$key]
                                ];
                                try {
                                    $images[] = upload_file($file, 'products');
                                } catch (\Exception $e) {
                                    $errors['images'] = $e->getMessage();
                                    break;
                                }
                            }
                        }
                    }

                    if (empty($errors)) {
                        $data['images'] = json_encode($images);
                        $productModel = new Product();
                        $productModel->create($data);
                        flash('success', 'Product added successfully!');
                        redirect(url('vendor/products'));
                    }
                }
            }
        }

        $this->view('vendor/add_product', compact('categories', 'errors', 'user'));
    }

    public function editProduct(): void
    {
        $user = current_user();
        $productId = (int) ($_GET['id'] ?? 0);
        $productModel = new Product();
        $product = $productModel->find($productId);

        if (!$product || $product['vendor_id'] != $user['id']) {
            flash('error', 'Product not found.');
            redirect(url('vendor/products'));
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getActive();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request.';
            } else {
                $data = [
                    'category_id' => (int) ($_POST['category_id'] ?? 0),
                    'name' => trim($_POST['name'] ?? ''),
                    'slug' => slugify(trim($_POST['name'] ?? '')),
                    'description' => trim($_POST['description'] ?? ''),
                    'short_description' => trim($_POST['short_description'] ?? ''),
                    'price' => (float) ($_POST['price'] ?? 0),
                    'sale_price' => !empty($_POST['sale_price']) ? (float) $_POST['sale_price'] : null,
                    'stock' => (int) ($_POST['stock'] ?? 0),
                    'sku' => trim($_POST['sku'] ?? ''),
                    'status' => $_POST['status'] ?? 'active',
                    'featured' => isset($_POST['featured']) ? 1 : 0,
                ];

                $rules = [
                    'name' => 'required|min:2|max:200',
                    'price' => 'required|numeric',
                    'stock' => 'required|numeric',
                ];

                $errors = $this->validate($data, $rules);

                if (empty($errors)) {
                    $existingImages = json_decode($product['images'] ?? '[]', true);
                    $newImages = [];

                    if (!empty($_FILES['images']['name'][0])) {
                        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                                $file = [
                                    'name' => $_FILES['images']['name'][$key],
                                    'tmp_name' => $tmpName,
                                    'error' => $_FILES['images']['error'][$key],
                                    'size' => $_FILES['images']['size'][$key]
                                ];
                                try {
                                    $newImages[] = upload_file($file, 'products');
                                } catch (\Exception $e) {
                                    $errors['images'] = $e->getMessage();
                                    break;
                                }
                            }
                        }
                    }

                    if (empty($errors)) {
                        $allImages = array_merge($existingImages, $newImages);
                        $data['images'] = json_encode($allImages);
                        $productModel->update($productId, $data);
                        flash('success', 'Product updated successfully!');
                        redirect(url('vendor/products'));
                    }
                }
            }
        }

        $this->view('vendor/edit_product', compact('product', 'categories', 'errors', 'user'));
    }

    public function deleteProduct(): void
    {
        $user = current_user();
        $productId = (int) ($_GET['id'] ?? 0);
        $productModel = new Product();
        $product = $productModel->find($productId);

        if ($product && $product['vendor_id'] == $user['id']) {
            $productModel->delete($productId);
            flash('success', 'Product deleted.');
        } else {
            flash('error', 'Product not found.');
        }

        redirect(url('vendor/products'));
    }

    public function orders(): void
    {
        $user = current_user();
        $orderModel = new Order();
        $page = (int) ($_GET['p'] ?? 1);
        $result = $orderModel->getByVendor($user['id'], $page, 10);
        $this->view('vendor/orders', array_merge($result, ['user' => $user]));
    }

    public function orderDetail(): void
    {
        $user = current_user();
        $orderId = (int) ($_GET['id'] ?? 0);
        $orderModel = new Order();
        $order = $orderModel->getOrderDetails($orderId);

        if (!$order) {
            flash('error', 'Order not found.');
            redirect(url('vendor/orders'));
        }

        $vendorItems = $orderModel->getVendorOrderItems($orderId, $user['id']);
        $this->view('vendor/order_detail', compact('order', 'vendorItems', 'user'));
    }
}
