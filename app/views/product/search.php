<?php $title = ($query ? 'Search: ' . e($query) : 'Search') . ' - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">
                <?php if ($query): ?>
                Search results for "<?= e($query) ?>"
                <?php else: ?>
                Search Products
                <?php endif; ?>
            </h1>
            <?php if ($query): ?>
            <p class="text-gray-500 mt-1"><?= $total ?> results found</p>
            <?php endif; ?>
        </div>

        <?php if (empty($query)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-magnifying-glass text-primary-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Start Searching</h3>
            <p class="text-gray-500 mt-1">Enter a keyword in the search bar above to find products.</p>
        </div>
        <?php elseif (empty($products)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-face-frown text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No results found</h3>
            <p class="text-gray-500 mt-1">Try a different search term or browse categories.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <?php foreach ($categories as $cat): ?>
                <a href="<?= url('category', ['slug' => $cat['slug']]) ?>" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors"><?= e($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-gray-900"><?= price($price) ?></span>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="w-9 h-9 rounded-full bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white flex items-center justify-center transition-all">
                            <i class="fa-solid fa-plus text-sm"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">by <?= e($product['store_name'] ?? 'EazzyBizzy') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="mt-8 flex justify-center gap-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= url('search', ['q' => $query, 'p' => $i]) ?>" 
               class="w-10 h-10 rounded-lg flex items-center justify-center text-sm font-medium transition-colors <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-primary-50 border border-gray-200' ?>">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
