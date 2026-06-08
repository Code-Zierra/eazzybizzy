<?php $title = 'Checkout - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Checkout</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Shipping Form -->
            <div class="flex-1">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-truck text-primary-600"></i> Shipping Information
                    </h2>
                    <form id="checkout-form" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" name="shipping_name" required value="<?= e(current_user()['name'] ?? '') ?>"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="shipping_email" required value="<?= e(current_user()['email'] ?? '') ?>"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                <input type="tel" name="shipping_phone" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <select name="shipping_country" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                                    <option value="US">United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" name="shipping_address" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all"
                                   placeholder="Street address, apartment, suite">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                <input type="text" name="shipping_city" required
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                                <input type="text" name="shipping_state" required
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ZIP Code</label>
                                <input type="text" name="shipping_zip" required
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                            </div>
                        </div>
                    </form>
                </div>

                <!-- PayPal Button Container -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-brands fa-paypal text-primary-600"></i> Payment
                    </h2>
                    <div id="paypal-button-container" class="min-h-[50px]"></div>
                    <div id="payment-error" class="hidden mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm"></div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-96 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Order Summary</h3>
                    <div class="space-y-3 max-h-64 overflow-y-auto mb-4">
                        <?php foreach ($items as $item): 
                            $itemImages = json_decode($item['images'] ?? '[]', true);
                            $itemImage = $itemImages[0] ?? '';
                            $itemPrice = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                        ?>
                        <div class="flex gap-3">
                            <img src="<?= APP_URL ?>/public/uploads/products/<?= e($itemImage) ?>" 
                                 onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'"
                                 class="w-14 h-14 rounded-lg object-cover bg-gray-100" alt="">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate"><?= e($item['name']) ?></p>
                                <p class="text-xs text-gray-500">Qty: <?= $item['quantity'] ?></p>
                            </div>
                            <span class="text-sm font-medium text-gray-900"><?= price($itemPrice * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span><?= price($subtotal) ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span><?= $shipping > 0 ? price($shipping) : 'Free' ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax (8%)</span>
                            <span><?= price($tax) ?></span>
                        </div>
                        <div class="border-t border-gray-100 pt-2 flex justify-between font-bold text-gray-900 text-base">
                            <span>Total</span>
                            <span><?= price($total) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PayPal JS SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=<?= e(PAYPAL_CLIENT_ID) ?>&currency=USD&intent=capture"></script>
<script>
paypal.Buttons({
    style: {
        layout: 'vertical',
        color: 'gold',
        shape: 'rect',
        label: 'pay'
    },
    createOrder: async function(data, actions) {
        const formData = new FormData();
        formData.append('csrf_token', '<?= csrf_token() ?>');

        try {
            const res = await fetch('<?= url("checkout/create-paypal-order") ?>', {
                method: 'POST',
                body: formData
            });
            const orderData = await res.json();
            if (!orderData.success) {
                throw new Error(orderData.message || 'Could not create order');
            }
            return orderData.orderID;
        } catch (err) {
            document.getElementById('payment-error').textContent = err.message;
            document.getElementById('payment-error').classList.remove('hidden');
            throw err;
        }
    },
    onApprove: async function(data, actions) {
        const form = document.getElementById('checkout-form');
        const formData = new FormData(form);
        formData.append('orderID', data.orderID);
        formData.append('csrf_token', '<?= csrf_token() ?>');

        try {
            const res = await fetch('<?= url("checkout/capture-paypal-order") ?>', {
                method: 'POST',
                body: formData
            });
            const captureData = await res.json();
            if (captureData.success) {
                window.location.href = captureData.redirect;
            } else {
                throw new Error(captureData.message || 'Payment failed');
            }
        } catch (err) {
            document.getElementById('payment-error').textContent = err.message;
            document.getElementById('payment-error').classList.remove('hidden');
        }
    },
    onError: function(err) {
        document.getElementById('payment-error').textContent = 'An error occurred. Please try again.';
        document.getElementById('payment-error').classList.remove('hidden');
    }
}).render('#paypal-button-container');
</script>
