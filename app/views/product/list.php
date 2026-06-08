<?php $title = e($category['name']) . ' - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="<?= url('home') ?>" class="hover:text-primary-600">Home</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-gray-900 font-medium"><?= e($category['name']) ?></span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h3 class="font-semibold text-gray-900 mb-4">Filters</h3>

                    <form method="GET" class="space-y-4">
                        <input type="hidden" name="page" value="category">
                        <input type="hidden" name="slug" value="<?= e($category['slug']) ?>">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Min Price</label>
                            <input type="number" name="min_price" value="<?= e($filters['min_price'] ?? '') ?>" 
                                   class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none text-sm"
                                   placeholder="$0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Price</label>
                            <input type="number" name="max_price" value="<?= e($filters['max_price'] ?? '') ?>" 
                                   class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none text-sm"
                                   placeholder="$1000">
                        </div>

                        <button type="submit" class="w-full py-2 bg-primary-600 text-white rounded-lg text-sm font-medium hover:bg-primary-700 transition-colors">
                            Apply Filters
                        </button>
                        <a href="<?= url('category', ['slug' => $category['slug']]) ?>" class="block text-center text-sm text-gray-500 hover:text-primary-600">
                            Clear Filters
                        </a>
                    </form>

                    <div class="border-t border-gray-100 mt-6 pt-6">
                        <h4 class="font-medium text-gray-900 text-sm mb-3">Categories</h4>
                        <ul class="space-y-2">
                            <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?= url('category', ['slug' => $cat['slug']]) ?>" 
                                   class="text-sm <?= $cat['id'] == $category['id'] ? 'text-primary-600 font-medium' : 'text-gray-500 hover:text-primary-600' ?> transition-colors">
                                    <?= e($cat['name']) ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-900"><?= e($category['name']) ?></h1>
                    <span class="text-sm text-gray-500"><?= $total ?> products</span>
                </div>

                <?php if (empty($products)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-box-open text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">No products found</h3>
                    <p class="text-gray-500 mt-1">Try adjusting your filters or browse another category.</p>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php foreach ($products as $product): 
                        $images = json_decode($product['images'] ?? '[]', true);
                        $image = $images[0] ?? 'https://via.placeholder.com/400x300?text=No+Image';
                        $price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['price'];
                        $hasDiscount = $product['sale_price'] > 0;
                    ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow group">
                        <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="block relative overflow-hidden">
                            <img src="<?= APP_URL ?>/public/uploads/products/<?= e($image) ?>" 
                                 onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"
                                 class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500" alt="">
                            <?php if ($hasDiscount): ?>
                            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">-<?= round((1 - $product['sale_price']/$product['price']) * 100) ?>%</span>
                            <?php endif; ?>
                        </a>
                        <div class="p-5">
                            <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2">
                                <a href="<?= url('product', ['slug' => $product['slug']]) ?>" class="hover:text-primary-600 transition-colors"><?= e($product['name']) ?></a>
                            </h3>
                            <div class="flex items-center gap-1 mb-2">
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
                                <button onclick="addToCart(<?= $product['id'] ?>)" class="w-9 h-9 rounded-full bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white flex items-center justify-center transition-all">
                                    <i class="fa-solid fa-plus text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">by <?= e($product['store_name'] ?? 'EazzyBizzy') ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex justify-center gap-2">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="<?= url('category', ['slug' => $category['slug'], 'p' => $i] + $filters) ?>" 
                       class="w-10 h-10 rounded-lg flex items-center justify-center text-sm font-medium transition-colors <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-primary-50 border border-gray-200' ?>">
                        <?= $i ?>
                    </a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
