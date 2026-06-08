<?php
/**
 * Home Controller
 */
namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use App\Models\User;

class HomeController extends BaseController
{
    public function index(): void
    {
        $categoryModel = new Category();
        $productModel = new Product();
        $bannerModel = new Banner();
        $userModel = new User();

        $categories = $categoryModel->getWithProductCount();
        $featuredProducts = $productModel->getFeatured(8);
        $trendingProducts = $productModel->getFeatured(4);
        $banners = $bannerModel->getByPosition('hero', 3);
        $vendors = $userModel->getVendors(6);

        $this->view('home', compact('categories', 'featuredProducts', 'trendingProducts', 'banners', 'vendors'));
    }
}
