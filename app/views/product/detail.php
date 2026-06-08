<?php $title = e($product['name']) . ' - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="<?= url('home') ?>" class="hover:text-primary-600">Home</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="<?= url('category', ['slug' => $product['category_slug']]) ?>" class="hover:text-primary-600"><?= e($product['category_name']) ?></a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-gray-900 font-medium truncate max-w-[200px]"><?= e($product['name']) ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Images -->
            <div class="space-y-4">
                <?php 
                $images = json_decode($product['images'] ?? '[]', true);
                $mainImage = $images[0] ?? 'https://via.placeholder.com/600x500?text=No+Image';
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <img id="main-image" src="<?= APP_URL ?>/public/uploads/products/<?= e($mainImage) ?>" 
                         onerror="this.src='https://via.placeholder.com/600x500?text=No+Image'"
                         class="w-full h-96 object-cover" alt="<?= e($product['name']) ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="flex gap-3">
                    <?php foreach ($images as $img): ?>
                    <button onclick="document.getElementById('main-image').src='<?= APP_URL ?>/public/uploads/products/<?= e($img) ?>'" 
                            class="w-20 h-20 rounded-lg border-2 border-gray-200 hover:border-primary-500 overflow-hidden flex-shrink-0 transition-colors">
                        <img src="<?= APP_URL ?>/public/uploads/products/<?= e($img) ?>" class="w-full h-full object-cover" alt="">
                    </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Details -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-medium text-primary-600 bg-primary-50 px-2.5 py-1 rounded-full"><?= e($product['category_name']) ?></span>
                    <?php if ($product['featured']): ?>
                    <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2.5 py-1 rounded-full">Featured</span>
                    <?php endif; ?>
                </div>

                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3"><?= e($product['name']) ?></h1>

                <div class="flex items-center gap-3 mb-4">
                    <div class="flex text-yellow-400 text-sm">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star<?= $i > round($product['rating']) ? '-half-stroke' : '' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="text-sm text-gray-500"><?= $product['rating'] ?> (<?= $product['review_count'] ?> reviews)</span>
                </div>

                <div class="flex items-baseline gap-3 mb-6">
                    <?php $price = $product['sale_price'] > 0 ? $product['sale_price'] : $product['price']; ?>
                    <span class="text-3xl font-bold text-primary-600"><?= price($price) ?></span>
                    <?php if ($product['sale_price'] > 0): ?>
                    <span class="text-lg text-gray-400 line-through"><?= price($product['price']) ?></span>
                    <span class="text-sm font-medium text-red-500">Save <?= price($product['price'] - $product['sale_price']) ?></span>
                    <?php endif; ?>
                </div>

                <p class="text-gray-600 leading-relaxed mb-6"><?= nl2br(e($product['short_description'] ?? $product['description'])) ?></p>

                <div class="flex items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-box text-primary-500"></i> <?= $product['stock'] ?> in stock</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-truck-fast text-primary-500"></i> Free shipping over $50</span>
                </div>

                <!-- Add to Cart -->
                <div class="flex items-center gap-4 mb-8">
                    <div class="flex items-center border border-gray-200 rounded-lg">
                        <button onclick="adjustQty(-1)" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:text-gray-700"><i class="fa-solid fa-minus text-xs"></i></button>
                        <input type="number" id="qty" value="1" min="1" max="<?= $product['stock'] ?>" class="w-14 h-12 text-center border-x border-gray-200 outline-none text-sm font-medium">
                        <button onclick="adjustQty(1)" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:text-gray-700"><i class="fa-solid fa-plus text-xs"></i></button>
                    </div>
                    <button onclick="addToCart(<?= $product['id'] ?>, document.getElementById('qty').value)" 
                            class="flex-1 bg-primary-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-primary-700 transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </div>

                <!-- Vendor Info -->
                <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm">
                        <span class="font-bold text-primary-600"><?= e(substr($product['store_name'], 0, 1)) ?></span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900"><?= e($product['store_name'] ?? 'EazzyBizzy') ?></p>
                        <p class="text-xs text-gray-500">Verified Vendor</p>
                    </div>
                    <a href="#" class="ml-auto text-sm text-primary-600 font-medium hover:text-primary-700">View Store</a>
                </div>
            </div>
        </div>

        <!-- Description Tabs -->
        <div class="mt-8 bg-white rounded-2xl border border-gray-100 p-6 lg:p-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Product Description</h3>
            <div class="prose prose-sm max-w-none text-gray-600">
                <?= nl2br(e($product['description'])) ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related)): ?>
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($related as $rel): 
                    $relImages = json_decode($rel['images'] ?? '[]', true);
                    $relImage = $relImages[0] ?? 'https://via.placeholder.com/400x300?text=No+Image';
                    $relPrice = $rel['sale_price'] > 0 ? $rel['sale_price'] : $rel['price'];
                ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                    <a href="<?= url('product', ['slug' => $rel['slug']]) ?>" class="block">
                        <img src="<?= APP_URL ?>/public/uploads/products/<?= e($relImage) ?>" 
                             onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"
                             class="w-full h-48 object-cover" alt="">
                    </a>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 text-sm line-clamp-2">
                            <a href="<?= url('product', ['slug' => $rel['slug']]) ?>" class="hover:text-primary-600"><?= e($rel['name']) ?></a>
                        </h3>
                        <div class="flex items-center justify-between mt-2">
                            <span class="font-bold text-primary-600"><?= price($relPrice) ?></span>
                            <button onclick="addToCart(<?= $rel['id'] ?>)" class="text-primary-600 hover:text-primary-700"><i class="fa-solid fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function adjustQty(delta) {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}
</script>
