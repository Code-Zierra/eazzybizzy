<?php $title = 'Order Details - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="<?= url('vendor/orders') ?>" class="text-sm text-gray-500 hover:text-primary-600 flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-xs"></i> Back to Orders
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order #<?= e($order['order_number']) ?></h1>
                    <p class="text-gray-500 mt-1">Placed on <?= date('F d, Y \a\t h:i A', strtotime($order['created_at'])) ?></p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-medium self-start
                    <?= $order['status'] === 'delivered' ? 'bg-green-100 text-green-700' : ($order['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') ?>">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-xl p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">Shipping Address</h3>
                    <p class="text-sm text-gray-600"><?= e($order['shipping_name']) ?></p>
                    <p class="text-sm text-gray-600"><?= e($order['shipping_address']) ?></p>
                    <p class="text-sm text-gray-600"><?= e($order['shipping_city']) ?>, <?= e($order['shipping_state']) ?> <?= e($order['shipping_zip']) ?></p>
                    <p class="text-sm text-gray-600"><?= e($order['shipping_country']) ?></p>
                    <p class="text-sm text-gray-600 mt-1"><?= e($order['shipping_email']) ?></p>
                    <?php if ($order['shipping_phone']): ?>
                    <p class="text-sm text-gray-600"><?= e($order['shipping_phone']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">Payment Info</h3>
                    <p class="text-sm text-gray-600">Method: <?= ucfirst($order['payment_method']) ?></p>
                    <p class="text-sm text-gray-600">Status: <?= ucfirst($order['payment_status']) ?></p>
                    <?php if ($order['paypal_order_id']): ?>
                    <p class="text-sm text-gray-500 mt-1">PayPal ID: <?= e(substr($order['paypal_order_id'], 0, 20)) ?>...</p>
                    <?php endif; ?>
                </div>
            </div>

            <h3 class="font-semibold text-gray-900 mb-4">Your Items</h3>
            <div class="space-y-3">
                <?php foreach ($vendorItems as $item): ?>
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                    <img src="<?= APP_URL ?>/public/uploads/products/<?= e($item['product_image'] ?? '') ?>" 
                         onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'"
                         class="w-16 h-16 rounded-lg object-cover bg-gray-100" alt="">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900"><?= e($item['product_name']) ?></p>
                        <p class="text-sm text-gray-500">Qty: <?= $item['quantity'] ?> × <?= price($item['price']) ?></p>
                    </div>
                    <span class="font-bold text-gray-900"><?= price($item['total']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-gray-100 mt-6 pt-6">
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-900">Your Total</span>
                    <span class="text-xl font-bold text-primary-600">
                        <?= price(array_sum(array_column($vendorItems, 'total'))) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
