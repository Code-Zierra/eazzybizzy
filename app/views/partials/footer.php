<footer class="bg-secondary-900 text-gray-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-bag-shopping text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Eazzy<span class="text-primary-400">Bizzy</span></span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">Your trusted multi-vendor marketplace. Discover unique products from verified vendors worldwide.</p>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Shop</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?= url('category', ['slug' => 'electronics']) ?>" class="hover:text-primary-400 transition-colors">Electronics</a></li>
                    <li><a href="<?= url('category', ['slug' => 'clothing']) ?>" class="hover:text-primary-400 transition-colors">Clothing</a></li>
                    <li><a href="<?= url('category', ['slug' => 'home-kitchen']) ?>" class="hover:text-primary-400 transition-colors">Home & Kitchen</a></li>
                    <li><a href="<?= url('category', ['slug' => 'beauty']) ?>" class="hover:text-primary-400 transition-colors">Beauty</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Account</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?= url('login') ?>" class="hover:text-primary-400 transition-colors">Sign In</a></li>
                    <li><a href="<?= url('register') ?>" class="hover:text-primary-400 transition-colors">Register</a></li>
                    <li><a href="<?= url('checkout/orders') ?>" class="hover:text-primary-400 transition-colors">My Orders</a></li>
                    <li><a href="<?= url('vendor/dashboard') ?>" class="hover:text-primary-400 transition-colors">Vendor Portal</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Contact</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-envelope text-primary-400 text-xs"></i> support@eazzybizzy.com</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-phone text-primary-400 text-xs"></i> +1-800-EAZZYBIZ</li>
                </ul>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-secondary-800 flex items-center justify-center hover:bg-primary-600 transition-colors"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-secondary-800 flex items-center justify-center hover:bg-primary-600 transition-colors"><i class="fa-brands fa-twitter text-sm"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-secondary-800 flex items-center justify-center hover:bg-primary-600 transition-colors"><i class="fa-brands fa-instagram text-sm"></i></a>
                </div>
            </div>
        </div>
        <div class="border-t border-secondary-800 mt-10 pt-6 text-center text-sm text-gray-500">
            <p> EazzyBizzy. All rights reserved.</p>
        </div>
    </div>
</footer>
