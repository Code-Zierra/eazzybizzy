<?php $title = 'Shopping Cart - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Shopping Cart</h1>

        <?php if (empty($items)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-cart-shopping text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Your cart is empty</h3>
            <p class="text-gray-500 mt-1">Looks like you haven't added anything yet.</p>
            <a href="<?= url('home') ?>" class="inline-block mt-4 px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">
                Continue Shopping
            </a>
        </div>
        <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="flex-1 space-y-4">
                <?php foreach ($items as $item): 
                    $itemImages = json_decode($item['images'] ?? '[]', true);
                    $itemImage = $itemImages[0] ?? 'https://via.placeholder.com/200x200?text=No+Image';
                    $itemPrice = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                    $itemTotal = $itemPrice * $item['quantity'];
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-6 flex gap-4 sm:gap-6" id="cart-item-<?= $item['id'] ?>">
                    <a href="<?= url('product', ['slug' => $item['slug']]) ?>" class="w-24 h-24 sm:w-32 sm:h-32 flex-shrink-0 rounded-xl overflow-hidden bg-gray-100">
                        <img src="<?= APP_URL ?>/public/uploads/products/<?= e($itemImage) ?>" 
                             onerror="this.src='https://via.placeholder.com/200x200?text=No+Image'"
                             class="w-full h-full object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    <a href="<?= url('product', ['slug' => $item['slug']]) ?>" class="hover:text-primary-600 transition-colors"><?= e($item['name']) ?></a>
                                </h3>
                                <p class="text-sm text-gray-500 mt-0.5">by <?= e($item['store_name'] ?? 'EazzyBizzy') ?></p>
                            </div>
                            <button onclick="removeCartItem(<?= $item['id'] ?>)" class="text-gray-400 hover:text-red-500 transition-colors p-1">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                        <div class="flex items-end justify-between mt-4">
                            <div class="flex items-center border border-gray-200 rounded-lg">
                                <button onclick="updateQty(<?= $item['id'] ?>, -1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700"><i class="fa-solid fa-minus text-xs"></i></button>
                                <span class="w-10 text-center text-sm font-medium" id="qty-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                                <button onclick="updateQty(<?= $item['id'] ?>, 1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700"><i class="fa-solid fa-plus text-xs"></i></button>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-900" id="total-<?= $item['id'] ?>"><?= price($itemTotal) ?></p>
                                <p class="text-sm text-gray-500"><?= price($itemPrice) ?> each</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Summary -->
            <div class="lg:w-80 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Order Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="cart-subtotal"><?= price($total) ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span><?= $total >= 50 ? 'Free' : price(5.99) ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax</span>
                            <span><?= price($total * 0.08) ?></span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900 text-base">
                            <span>Total</span>
                            <span id="cart-grand-total"><?= price($total + ($total >= 50 ? 0 : 5.99) + $total * 0.08) ?></span>
                        </div>
                    </div>
                    <a href="<?= url('checkout') ?>" class="block w-full mt-6 bg-primary-600 text-white py-3 rounded-lg font-medium text-center hover:bg-primary-700 transition-colors">
                        Proceed to Checkout
                    </a>
                    <a href="<?= url('home') ?>" class="block w-full mt-3 text-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
async function updateQty(cartId, delta) {
    const qtyEl = document.getElementById('qty-' + cartId);
    let newQty = parseInt(qtyEl.textContent) + delta;
    if (newQty < 1) return;

    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', newQty);
    formData.append('csrf_token', '<?= csrf_token() ?>');

    try {
        const res = await fetch('<?= url("cart/update") ?>', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            qtyEl.textContent = newQty;
            document.getElementById('total-' + cartId).textContent = data.cart_total;
            updateCartCount(data.cart_count);
            location.reload();
        }
    } catch (e) {}
}

async function removeCartItem(cartId) {
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('csrf_token', '<?= csrf_token() ?>');

    try {
        const res = await fetch('<?= url("cart/remove") ?>', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            document.getElementById('cart-item-' + cartId).remove();
            updateCartCount(data.cart_count);
            if (document.querySelectorAll('[id^="cart-item-"]').length === 0) location.reload();
        }
    } catch (e) {}
}
</script>
