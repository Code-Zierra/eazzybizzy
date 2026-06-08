<?php $title = 'Register - ' . APP_NAME; ?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-lg w-full space-y-8">
        <div class="text-center">
            <div class="w-12 h-12 bg-primary-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-user-plus text-white text-lg"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Create Account</h2>
            <p class="mt-2 text-gray-500">Join EazzyBizzy today</p>
        </div>

        <?php if (!empty($errors['general'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            <?= e($errors['general']) ?>
        </div>
        <?php endif; ?>

        <form class="mt-8 space-y-5 bg-white p-8 rounded-2xl shadow-sm border border-gray-100" method="POST" action="<?= url('register') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input name="name" type="text" required value="<?= e($_POST['name'] ?? '') ?>"
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all <?= !empty($errors['name']) ? 'border-red-300' : '' ?>">
                    <?php if (!empty($errors['name'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input name="phone" type="tel" value="<?= e($_POST['phone'] ?? '') ?>"
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all <?= !empty($errors['email']) ? 'border-red-300' : '' ?>">
                <?php if (!empty($errors['email'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['email']) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input name="password" type="password" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all <?= !empty($errors['password']) ? 'border-red-300' : '' ?>">
                <?php if (!empty($errors['password'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['password']) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="customer" class="peer sr-only" checked onchange="toggleVendorFields()">
                        <div class="rounded-lg border-2 border-gray-200 p-4 text-center hover:border-primary-300 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition-all">
                            <i class="fa-solid fa-user text-2xl text-gray-400 peer-checked:text-primary-600 mb-2"></i>
                            <p class="font-medium text-sm text-gray-900">Customer</p>
                            <p class="text-xs text-gray-500">Shop products</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="vendor" class="peer sr-only" onchange="toggleVendorFields()">
                        <div class="rounded-lg border-2 border-gray-200 p-4 text-center hover:border-primary-300 peer-checked:border-primary-600 peer-checked:bg-primary-50 transition-all">
                            <i class="fa-solid fa-store text-2xl text-gray-400 peer-checked:text-primary-600 mb-2"></i>
                            <p class="font-medium text-sm text-gray-900">Vendor</p>
                            <p class="text-xs text-gray-500">Sell products</p>
                        </div>
                    </label>
                </div>
            </div>

            <div id="vendor-fields" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Store Name</label>
                    <input name="store_name" type="text" value="<?= e($_POST['store_name'] ?? '') ?>"
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all <?= !empty($errors['store_name']) ? 'border-red-300' : '' ?>">
                    <?php if (!empty($errors['store_name'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['store_name']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Store Description</label>
                    <textarea name="store_description" rows="3"
                              class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all"><?= e($_POST['store_description'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-gray-500">
            Already have an account? 
            <a href="<?= url('login') ?>" class="font-medium text-primary-600 hover:text-primary-500">Sign in</a>
        </p>
    </div>
</div>

<script>
function toggleVendorFields() {
    const isVendor = document.querySelector('input[name="role"]:checked').value === 'vendor';
    document.getElementById('vendor-fields').classList.toggle('hidden', !isVendor);
}
</script>
