<?php
/**
 * Cart Controller
 * Handles AJAX and standard cart operations
 */
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Product;

class CartController extends BaseController
{
    private function getSessionId(): string
    {
        if (empty($_SESSION['cart_session'])) {
            $_SESSION['cart_session'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['cart_session'];
    }

    private function getUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function index(): void
    {
        $cartModel = new Cart();
        $items = $cartModel->getCartItems($this->getUserId(), $this->getSessionId());
        $total = $cartModel->getCartTotal($this->getUserId(), $this->getSessionId());
        $count = $cartModel->getCartCount($this->getUserId(), $this->getSessionId());

        $this->view('cart', compact('items', 'total', 'count'));
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $token = $_POST['csrf_token'] ?? '';

        if (!verify_csrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }

        $productModel = new Product();
        $product = $productModel->find($productId);

        if (!$product || $product['status'] !== 'active') {
            $this->json(['success' => false, 'message' => 'Product not available'], 404);
        }

        if ($product['stock'] < $quantity) {
            $this->json(['success' => false, 'message' => 'Not enough stock available'], 400);
        }

        $cartModel = new Cart();
        $success = $cartModel->addItem($this->getUserId(), $this->getSessionId(), $productId, $quantity);
        $count = $cartModel->getCartCount($this->getUserId(), $this->getSessionId());

        if ($success) {
            $this->json([
                'success' => true,
                'message' => 'Added to cart',
                'cart_count' => $count
            ]);
        }

        $this->json(['success' => false, 'message' => 'Failed to add to cart'], 500);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false], 400);
        }

        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $token = $_POST['csrf_token'] ?? '';

        if (!verify_csrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }

        $cartModel = new Cart();
        $cartItem = $cartModel->find($cartId);

        if (!$cartItem) {
            $this->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();
        if ($cartItem['user_id'] != $userId && $cartItem['session_id'] != $sessionId) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $success = $cartModel->updateQuantity($cartId, $quantity);
        $total = $cartModel->getCartTotal($userId, $sessionId);
        $count = $cartModel->getCartCount($userId, $sessionId);

        $this->json([
            'success' => $success,
            'cart_total' => price($total),
            'cart_count' => $count
        ]);
    }

    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false], 400);
        }

        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $token = $_POST['csrf_token'] ?? '';

        if (!verify_csrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }

        $cartModel = new Cart();
        $cartItem = $cartModel->find($cartId);

        if (!$cartItem) {
            $this->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();
        if ($cartItem['user_id'] != $userId && $cartItem['session_id'] != $sessionId) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $success = $cartModel->removeItem($cartId);
        $total = $cartModel->getCartTotal($userId, $sessionId);
        $count = $cartModel->getCartCount($userId, $sessionId);

        $this->json([
            'success' => $success,
            'cart_total' => price($total),
            'cart_count' => $count
        ]);
    }

    public function count(): void
    {
        $cartModel = new Cart();
        $count = $cartModel->getCartCount($this->getUserId(), $this->getSessionId());
        $this->json(['count' => $count]);
    }
}
