<?php
/**
 * Product Controller
 */
namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;

class ProductController extends BaseController
{
    public function list(): void
    {
        $categoryModel = new Category();
        $productModel = new Product();

        $slug = $_GET['slug'] ?? '';
        $category = $categoryModel->findBySlug($slug);

        if (!$category) {
            flash('error', 'Category not found.');
            redirect(url('home'));
        }

        $page = (int) ($_GET['p'] ?? 1);
        $perPage = 12;

        $filters = [
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
        ];

        $result = $productModel->getByCategory($category['id'], $filters, $page, $perPage);
        $categories = $categoryModel->getActive();

        $this->view('product/list', array_merge($result, [
            'category' => $category,
            'categories' => $categories,
            'filters' => $filters
        ]));
    }

    public function detail(): void
    {
        $slug = $_GET['slug'] ?? '';
        $productModel = new Product();
        $product = $productModel->findBySlug($slug);

        if (!$product) {
            flash('error', 'Product not found.');
            redirect(url('home'));
        }

        $related = $productModel->getRelated($product['id'], $product['category_id'], 4);
        $this->view('product/detail', compact('product', 'related'));
    }

    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');
        $page = (int) ($_GET['p'] ?? 1);
        $perPage = 12;

        $productModel = new Product();
        $categoryModel = new Category();

        $result = [];
        if (!empty($query)) {
            $result = $productModel->search($query, $page, $perPage);
        }

        $categories = $categoryModel->getActive();
        $this->view('product/search', array_merge($result, compact('query', 'categories')));
    }
}
