<?php
/**
 * Checkout Controller
 * Handles checkout flow and PayPal integration
 */
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Services\PayPalService;

class CheckoutController extends BaseController
{
    public function index(): void
    {
        require_auth();

        $cartModel = new Cart();
        $userId = $_SESSION['user_id'];
        $sessionId = $_SESSION['cart_session'] ?? null;

        $items = $cartModel->getCartItems($userId, $sessionId);
        if (empty($items)) {
            flash('error', 'Your cart is empty.');
            redirect(url('cart'));
        }

        $subtotal = $cartModel->getCartTotal($userId, $sessionId);
        $shipping = $subtotal >= 50 ? 0 : 5.99;
        $tax = $subtotal * 0.08;
        $total = $subtotal + $shipping + $tax;

        $this->view('checkout/index', compact('items', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function createPayPalOrder(): void
    {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }

        $cartModel = new Cart();
        $userId = $_SESSION['user_id'];
        $sessionId = $_SESSION['cart_session'] ?? null;
        $items = $cartModel->getCartItems($userId, $sessionId);

        if (empty($items)) {
            $this->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }

        $subtotal = $cartModel->getCartTotal($userId, $sessionId);
        $shipping = $subtotal >= 50 ? 0 : 5.99;
        $tax = $subtotal * 0.08;
        $total = $subtotal + $shipping + $tax;

        try {
            $paypal = new PayPalService();
            $orderNumber = (new Order())->generateOrderNumber();
            $description = 'EazzyBizzy Order #' . $orderNumber;

            $paypalItems = [];
            foreach ($items as $item) {
                $paypalItems[] = [
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'quantity' => $item['quantity']
                ];
            }

            $orderData = $paypal->createOrder($total, $description, $orderNumber, $paypalItems);

            // Store order data in session for capture
            $_SESSION['pending_order'] = [
                'order_number' => $orderNumber,
                'paypal_order_id' => $orderData['id'],
                'total' => $total,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'items' => $items
            ];

            $this->json([
                'success' => true,
                'orderID' => $orderData['id']
            ]);
        } catch (\Exception $e) {
            log_error('PayPal create order failed: ' . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Payment initialization failed. Please try again.'], 500);
        }
    }

    public function capturePayPalOrder(): void
    {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }

        $paypalOrderId = $_POST['orderID'] ?? '';
        if (empty($paypalOrderId)) {
            $this->json(['success' => false, 'message' => 'Order ID missing'], 400);
        }

        $pending = $_SESSION['pending_order'] ?? null;
        if (!$pending || $pending['paypal_order_id'] !== $paypalOrderId) {
            $this->json(['success' => false, 'message' => 'Invalid order session'], 400);
        }

        try {
            $paypal = new PayPalService();
            $captureResult = $paypal->captureOrder($paypalOrderId);

            if ($captureResult['status'] !== 'COMPLETED') {
                $this->json(['success' => false, 'message' => 'Payment not completed'], 400);
            }

            $captureId = $captureResult['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

            // Get shipping info from form
            $shipping = [
                'name' => trim($_POST['shipping_name'] ?? ''),
                'email' => filter_var(trim($_POST['shipping_email'] ?? ''), FILTER_SANITIZE_EMAIL),
                'phone' => trim($_POST['shipping_phone'] ?? ''),
                'address' => trim($_POST['shipping_address'] ?? ''),
                'city' => trim($_POST['shipping_city'] ?? ''),
                'state' => trim($_POST['shipping_state'] ?? ''),
                'zip' => trim($_POST['shipping_zip'] ?? ''),
                'country' => trim($_POST['shipping_country'] ?? 'US'),
            ];

            // Create order in database
            $orderModel = new Order();
            $orderData = [
                'customer_id' => $_SESSION['user_id'],
                'order_number' => $pending['order_number'],
                'total' => $pending['total'],
                'subtotal' => $pending['subtotal'],
                'tax' => $pending['tax'],
                'shipping' => $pending['shipping'],
                'status' => 'processing',
                'payment_status' => 'paid',
                'payment_method' => 'paypal',
                'paypal_order_id' => $paypalOrderId,
                'paypal_capture_id' => $captureId,
                'shipping_name' => $shipping['name'],
                'shipping_email' => $shipping['email'],
                'shipping_phone' => $shipping['phone'],
                'shipping_address' => $shipping['address'],
                'shipping_city' => $shipping['city'],
                'shipping_state' => $shipping['state'],
                'shipping_zip' => $shipping['zip'],
                'shipping_country' => $shipping['country'],
            ];

            $orderItems = [];
            foreach ($pending['items'] as $item) {
                $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                $orderItems[] = [
                    'product_id' => $item['product_id'],
                    'vendor_id' => $item['store_name'] ? $item['product_id'] : 0, // Will get vendor_id from product
                    'name' => $item['name'],
                    'image' => $item['images'] ? json_decode($item['images'])[0] ?? null : null,
                    'price' => $price,
                    'quantity' => $item['quantity']
                ];
            }

            // Get vendor_id for each item
            $productModel = new Product();
            foreach ($orderItems as &$item) {
                $prod = $productModel->find($item['product_id']);
                $item['vendor_id'] = $prod['vendor_id'] ?? 0;
                // Reduce stock
                $productModel->updateStock($item['product_id'], $item['quantity']);
            }

            $orderId = $orderModel->createOrder($orderData, $orderItems);

            // Clear cart
            $cartModel = new Cart();
            $cartModel->clearCart($_SESSION['user_id'], $_SESSION['cart_session'] ?? null);
            unset($_SESSION['pending_order']);

            $this->json([
                'success' => true,
                'redirect' => url('checkout/success', ['id' => $orderId])
            ]);
        } catch (\Exception $e) {
            log_error('PayPal capture failed: ' . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Payment capture failed. Please try again.'], 500);
        }
    }

    public function success(): void
    {
        require_auth();
        $orderId = (int) ($_GET['id'] ?? 0);
        $orderModel = new Order();
        $order = $orderModel->getOrderDetails($orderId);

        if (!$order || $order['customer_id'] != $_SESSION['user_id']) {
            flash('error', 'Order not found.');
            redirect(url('home'));
        }

        $this->view('checkout/success', compact('order'));
    }

    public function orders(): void
    {
        require_auth();
        $orderModel = new Order();
        $page = (int) ($_GET['p'] ?? 1);
        $result = $orderModel->getByCustomer($_SESSION['user_id'], $page, 10);
        $this->view('checkout/orders', $result);
    }
}
