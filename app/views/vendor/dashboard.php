<?php $title = 'Vendor Dashboard - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen">
    <!-- Vendor Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-primary-100 rounded-xl flex items-center justify-center">
                    <span class="text-2xl font-bold text-primary-600"><?= e(substr($user['store_name'], 0, 1)) ?></span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?= e($user['store_name']) ?></h1>
                    <p class="text-gray-500 text-sm">Vendor Dashboard</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Total Products</span>
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-box text-blue-600"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= $totalProducts ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Total Orders</span>
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-shopping-bag text-green-600"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= $totalOrders ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Revenue</span>
                    <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-dollar-sign text-primary-600"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900">$0.00</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Rating</span>
                    <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-star text-yellow-600"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900">4.5</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Products -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="font-bold text-gray-900">Recent Products</h2>
                        <a href="<?= url('vendor/products') ?>" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
                    </div>
                    <?php if (empty($products['products'])): ?>
                    <div class="p-8 text-center">
                        <p class="text-gray-500">No products yet. <a href="<?= url('vendor/add-product') ?>" class="text-primary-600 font-medium">Add your first product</a></p>
                    </div>
                    <?php else: ?>
                    <div class="divide-y divide-gray-100">
                        <?php foreach ($products['products'] as $product): 
                            $images = json_decode($product['images'] ?? '[]', true);
                            $image = $images[0] ?? 'https://via.placeholder.com/60x60?text=No+Image';
                        ?>
                        <div class="p-4 flex items-center gap-4">
                            <img src="<?= APP_URL ?>/public/uploads/products/<?= e($image) ?>" 
                                 onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'"
                                 class="w-12 h-12 rounded-lg object-cover bg-gray-100" alt="">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 truncate"><?= e($product['name']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($product['category_name']) ?> • Stock: <?= $product['stock'] ?></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $product['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' ?>">
                                <?= ucfirst($product['status']) ?>
                            </span>
                            <span class="font-medium text-gray-900 text-sm"><?= price($product['price']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div>
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        <a href="<?= url('vendor/add-product') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-primary-50 text-primary-700 hover:bg-primary-100 transition-colors">
                            <i class="fa-solid fa-plus-circle"></i>
                            <span class="font-medium">Add New Product</span>
                        </a>
                        <a href="<?= url('vendor/products') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <span class="font-medium">Manage Products</span>
                        </a>
                        <a href="<?= url('vendor/orders') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <span class="font-medium">View Orders</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
