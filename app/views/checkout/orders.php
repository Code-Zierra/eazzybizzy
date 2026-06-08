<?php $title = 'My Orders - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">My Orders</h1>

        <?php if (empty($orders)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-box text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No orders yet</h3>
            <p class="text-gray-500 mt-1">Start shopping to see your orders here.</p>
            <a href="<?= url('home') ?>" class="inline-block mt-4 px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">
                Browse Products
            </a>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $order): ?>
            <div class="bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Order #<?= e($order['order_number']) ?></p>
                        <p class="text-sm text-gray-400"><?= date('M d, Y', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            <?= $order['status'] === 'delivered' ? 'bg-green-100 text-green-700' : ($order['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                        <span class="font-bold text-gray-900"><?= price($order['total']) ?></span>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <i class="fa-solid fa-credit-card"></i>
                        <span><?= ucfirst($order['payment_method']) ?> — <?= ucfirst($order['payment_status']) ?></span>
                    </div>
                    <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-700">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="mt-8 flex justify-center gap-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= url('checkout/orders', ['p' => $i]) ?>" 
               class="w-10 h-10 rounded-lg flex items-center justify-center text-sm font-medium transition-colors <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 hover:bg-primary-50 border border-gray-200' ?>">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
