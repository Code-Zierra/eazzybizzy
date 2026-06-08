<?php $title = 'Order Confirmed - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-gray-100 p-8 lg:p-12 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-check text-green-600 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Confirmed!</h1>
            <p class="text-gray-500 mb-8">Thank you for your purchase. Your order has been received.</p>

            <div class="bg-gray-50 rounded-xl p-6 text-left mb-8">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Order Number</p>
                        <p class="font-semibold text-gray-900"><?= e($order['order_number']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="font-semibold text-gray-900"><?= date('M d, Y', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Total</p>
                        <p class="font-semibold text-primary-600"><?= price($order['total']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold text-green-600"><?= ucfirst($order['status']) ?></p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="<?= url('checkout/orders') ?>" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">
                    View My Orders
                </a>
                <a href="<?= url('home') ?>" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
