<?php $title = 'My Products - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">My Products</h1>
            <a href="<?= url('vendor/add-product') ?>" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
        </div>

        <?php if (empty($products)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-box-open text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No products yet</h3>
            <p class="text-gray-500 mt-1">Start selling by adding your first product.</p>
            <a href="<?= url('vendor/add-product') ?>" class="inline-block mt-4 px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">
                Add Product
            </a>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($products as $product): 
                            $images = json_decode($product['images'] ?? '[]', true);
                            $image = $images[0] ?? 'https://via.placeholder.com/60x60?text=No+Image';
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="<?= APP_URL ?>/public/uploads/products/<?= e($image) ?>" 
                                         onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'"
                                         class="w-12 h-12 rounded-lg object-cover bg-gray-100" alt="">
                                    <div>
                                        <p class="font-medium text-gray-900"><?= e($product['name']) ?></p>
                                        <p class="text-xs text-gray-500"><?= e($product['sku'] ?? 'No SKU') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= e($product['category_name']) ?></td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                <?= price($product['sale_price'] > 0 ? $product['sale_price'] : $product['price']) ?>
                                <?php if ($product['sale_price'] > 0): ?>
                                <span class="text-xs text-gray-400 line-through block"><?= price($product['price']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $product['stock'] ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $product['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' ?>">
                                    <?= ucfirst($product['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="<?= url('vendor/edit-product', ['id' => $product['id']]) ?>" class="p-2 text-gray-400 hover:text-primary-600 transition-colors">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= url('vendor/delete-product', ['id' => $product['id']]) ?>" 
                                       onclick="return confirm('Delete this product?')"
                                       class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="mt-6 flex justify-center gap-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= url('vendor/products', ['p' => $i]) ?>" 
               class="w-10 h-10 rounded-lg flex items-center justify-center text-sm font-medium transition-colors <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-primary-50 border border-gray-200' ?>">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
