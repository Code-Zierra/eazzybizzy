<?php $title = APP_NAME . ' - Your Multi-Vendor Marketplace'; ?>

<!-- Hero Section -->
<?php if (!empty($banners)): ?>
<div class="relative bg-secondary-900 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-secondary-900 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Discover Amazing</span>
                        <span class="block text-primary-400 xl:inline">Products</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-300 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Shop from hundreds of verified vendors. From electronics to fashion, find everything you need in one place.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="<?= url('category', ['slug' => 'electronics']) ?>" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10 transition-colors">
                                Start Shopping
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="<?= url('register') ?>?role=vendor" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-primary-700 bg-primary-100 hover:bg-primary-200 md:py-4 md:text-lg md:px-10 transition-colors">
                                Become a Vendor
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full opacity-80" 
             src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200&h=800&fit=crop" alt="Shopping">
    </div>
</div>
<?php endif; ?>

<!-- Categories -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Browse Categories</h2>
            <p class="mt-2 text-gray-500">Find exactly what you are looking for</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($categories as $cat): ?>
            <a href="<?= url('category', ['slug' => $cat['slug']]) ?>" class="group relative bg-gray-50 rounded-2xl p-6 hover:bg-primary-50 transition-all duration-300 hover:shadow-md border border-gray-100">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary-200 transition-colors">
                    <i class="fa-solid <?= e($cat['icon'] ?? 'fa-tag') ?> text-primary-600 text-lg"></i>
                </div>
                <h3 class="font-semibold text-gray-900 group-hover:text-primary-700"><?= e($cat['name']) ?></h3>
                <p class="text-sm text-gray-500 mt-1"><?= $cat['product_count'] ?> products</p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="mt-1 text-gray-500">Handpicked by our team</p>
            </div>
            <a href="<?= url('category', ['slug' => 'electronics']) ?>" class="hidden sm:inline-flex items-center gap-2 text-primary-600 font-medium hover:text-primary-700">
                View All <i class="fa-solid fa-arrow-right text-sm"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($featuredProducts as $product): 
                $images = json_decode($product['images'] ?? '[]', true);
                $image = $images[0] ?? 'https://via.placeholder.com/400x300?text=No+Image';
                $price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['price'];
                $hasDiscount = $product['sale_price'] > 0;
            ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300 group">
                <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="block relative overflow-hidden">
                    <img src="<?= APP_URL ?>/public/uploads/products/<?= e($image) ?>" 
                         onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"
                         class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= e($product['name']) ?>">
                    <?php if ($hasDiscount): ?>
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">-<?= round((1 - $product['sale_price']/$product['price']) * 100) ?>%</span>
                    <?php endif; ?>
                    <?php if ($product['featured']): ?>
                    <span class="absolute top-3 right-3 bg-primary-600 text-white text-xs font-bold px-2.5 py-1 rounded-full">Featured</span>
                    <?php endif; ?>
                </a>
                <div class="p-5">
                    <p class="text-xs text-primary-600 font-medium mb-1"><?= e($product['category_name']) ?></p>
                    <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2">
                        <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="hover:text-primary-600 transition-colors"><?= e($product['name']) ?></a>
                    </h3>
                    <div class="flex items-center gap-1 mb-3">
                        <div class="flex text-yellow-400 text-xs">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-solid fa-star<?= $i > round($product['rating']) ? '-half-stroke' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="text-xs text-gray-400">(<?= $product['review_count'] ?>)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-lg font-bold text-gray-900"><?= price($price) ?></span>
                            <?php if ($hasDiscount): ?>
                            <span class="text-sm text-gray-400 line-through ml-1"><?= price($product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="w-10 h-10 rounded-full bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white flex items-center justify-center transition-all">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">by <?= e($product['store_name'] ?? 'EazzyBizzy') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Vendor Spotlight -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Trusted Vendors</h2>
            <p class="mt-2 text-gray-500">Shop from our verified sellers</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php foreach ($vendors as $vendor): ?>
            <a href="<?= url('vendor/store', ['slug' => $vendor['store_slug']]) ?>" class="text-center group">
                <div class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-primary-100 transition-colors overflow-hidden">
                    <?php if ($vendor['store_logo']): ?>
                        <img src="<?= APP_URL ?>/public/uploads/<?= e($vendor['store_logo']) ?>" class="w-full h-full object-cover" alt="">
                    <?php else: ?>
                        <span class="text-2xl font-bold text-gray-400"><?= e(substr($vendor['store_name'], 0, 1)) ?></span>
                    <?php endif; ?>
                </div>
                <h4 class="font-medium text-gray-900 text-sm group-hover:text-primary-600 transition-colors"><?= e($vendor['store_name']) ?></h4>
                <p class="text-xs text-gray-400 mt-0.5"><?= e($vendor['store_description'] ?? 'Premium Store') ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trending Section -->
<section class="py-16 bg-primary-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-white">Trending Now</h2>
            <p class="mt-2 text-primary-100">Most popular picks this week</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($trendingProducts as $product): 
                $images = json_decode($product['images'] ?? '[]', true);
                $image = $images[0] ?? 'https://via.placeholder.com/400x300?text=No+Image';
                $price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['price'];
            ?>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="block">
                    <img src="<?= APP_URL ?>/public/uploads/products/<?= e($image) ?>" 
                         onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"
                         class="w-full h-48 object-cover" alt="<?= e($product['name']) ?>">
                </a>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 text-sm line-clamp-2">
                        <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="hover:text-primary-600"><?= e($product['name']) ?></a>
                    </h3>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-bold text-primary-600"><?= price($price) ?></span>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Add to Cart</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
