<?php
/**
 * Auth Controller
 * Handles login, register, logout
 */
namespace App\Controllers;

use App\Models\User;
use App\Models\Cart;

class AuthController extends BaseController
{
    public function login(): void
    {
        if (is_logged_in()) {
            redirect(url('home'));
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request. Please try again.';
            } else {
                $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                $password = $_POST['password'] ?? '';

                $userModel = new User();
                $user = $userModel->findByEmail($email);

                if ($user && $userModel->verifyPassword($password, $user['password'])) {
                    if (!$user['is_active']) {
                        $errors['general'] = 'Your account has been deactivated.';
                    } else {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_role'] = $user['role'];
                        $_SESSION['user_name'] = $user['name'];

                        if (!empty($_SESSION['cart_session'])) {
                            $cartModel = new Cart();
                            $cartModel->mergeSessionToUser($_SESSION['cart_session'], $user['id']);
                        }

                        flash('success', 'Welcome back, ' . e($user['name']) . '!');
                        redirect(url('home'));
                    }
                } else {
                    $errors['general'] = 'Invalid email or password.';
                }
            }
        }

        $this->view('auth/login', compact('errors'));
    }

    public function register(): void
    {
        if (is_logged_in()) {
            redirect(url('home'));
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verify_csrf($token)) {
                $errors['general'] = 'Invalid request. Please try again.';
            } else {
                $data = [
                    'name' => trim($_POST['name'] ?? ''),
                    'email' => filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL),
                    'password' => $_POST['password'] ?? '',
                    'role' => $_POST['role'] ?? 'customer',
                    'phone' => trim($_POST['phone'] ?? ''),
                ];

                $rules = [
                    'name' => 'required|min:2|max:100',
                    'email' => 'required|email',
                    'password' => 'required|min:6',
                ];

                $errors = $this->validate($data, $rules);

                if (empty($errors)) {
                    $userModel = new User();
                    if ($userModel->findByEmail($data['email'])) {
                        $errors['email'] = 'Email already registered.';
                    } else {
                        if ($data['role'] === 'vendor') {
                            $data['store_name'] = trim($_POST['store_name'] ?? '');
                            $data['store_slug'] = slugify($data['store_name']);
                            $data['store_description'] = trim($_POST['store_description'] ?? '');

                            if (empty($data['store_name'])) {
                                $errors['store_name'] = 'Store name is required for vendors.';
                            }
                            if (empty($data['store_slug'])) {
                                $errors['store_name'] = 'Please enter a valid store name.';
                            }
                            if ($userModel->findByStoreSlug($data['store_slug'])) {
                                $errors['store_name'] = 'Store slug already taken. Please use a different store name.';
                            }
                        }

                        if (empty($errors)) {
                            $userId = $userModel->createUser($data);
                            flash('success', 'Registration successful! Please login.');
                            redirect(url('login'));
                        }
                    }
                }
            }
        }

        $this->view('auth/register', compact('errors'));
    }

    public function logout(): void
    {
        session_destroy();
        redirect(url('home'));
    }
}
