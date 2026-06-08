<nav class="bg-white shadow-sm sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?= url('home') ?>" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-bag-shopping text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900 tracking-tight">Eazzy<span class="text-primary-600">Bizzy</span></span>
                </a>
            </div>

            <!-- Desktop Search -->
            <div class="hidden md:flex items-center flex-1 max-w-lg mx-8">
                <form action="<?= url('search') ?>" method="GET" class="w-full relative">
                    <input type="hidden" name="page" value="search">
                    <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" 
                           placeholder="Search products..." 
                           class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none text-sm transition-all">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                </form>
            </div>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="<?= url('home') ?>" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">Home</a>
                <a href="<?= url('category', ['slug' => 'electronics']) ?>" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">Shop</a>

                <?php if (is_logged_in()): ?>
                    <?php if (has_role('vendor')): ?>
                        <a href="<?= url('vendor/dashboard') ?>" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">Dashboard</a>
                    <?php elseif (has_role('admin')): ?>
                        <a href="<?= url('admin/dashboard') ?>" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">Admin</a>
                    <?php endif; ?>

                    <a href="<?= url('cart') ?>" class="relative px-3 py-2 rounded-lg text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        <?php
                        $cartModel = new \App\Models\Cart();
                        $cartCount = $cartModel->getCartCount($_SESSION['user_id'] ?? null, $_SESSION['cart_session'] ?? null);
                        ?>
                        <span class="cart-count absolute -top-0.5 -right-0.5 bg-primary-600 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>"><?= $cartCount ?></span>
                    </a>

                    <div class="relative ml-2" id="user-menu-container">
                        <button onclick="document.getElementById('user-dropdown').classList.toggle('hidden')" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name'] ?? 'User') ?>&background=0d9488&color=fff&size=32" class="w-8 h-8 rounded-full" alt="">
                            <span class="max-w-[100px] truncate"><?= e($_SESSION['user_name'] ?? 'User') ?></span>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            <a href="<?= url('checkout/orders') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">My Orders</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="<?= url('logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= url('cart') ?>" class="relative px-3 py-2 rounded-lg text-gray-700 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                    </a>
                    <a href="<?= url('login') ?>" class="px-4 py-2 rounded-lg text-sm font-medium text-primary-700 hover:bg-primary-50 transition-colors">Sign In</a>
                    <a href="<?= url('register') ?>" class="px-4 py-2 rounded-lg text-sm font-medium bg-primary-600 text-white hover:bg-primary-700 transition-colors shadow-sm">Get Started</a>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center md:hidden">
                <button id="mobile-menu-btn" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="px-4 py-3 space-y-1">
            <form action="<?= url('search') ?>" method="GET" class="mb-3">
                <input type="hidden" name="page" value="search">
                <div class="relative">
                    <input type="text" name="q" placeholder="Search..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none text-sm">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                </div>
            </form>
            <a href="<?= url('home') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">Home</a>
            <a href="<?= url('category', ['slug' => 'electronics']) ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">Shop</a>
            <a href="<?= url('cart') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">Cart</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= url('checkout/orders') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">My Orders</a>
                <?php if (has_role('vendor')): ?>
                    <a href="<?= url('vendor/dashboard') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">Dashboard</a>
                <?php elseif (has_role('admin')): ?>
                    <a href="<?= url('admin/dashboard') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-primary-50">Admin</a>
                <?php endif; ?>
                <a href="<?= url('logout') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">Logout</a>
            <?php else: ?>
                <a href="<?= url('login') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-primary-700 hover:bg-primary-50">Sign In</a>
                <a href="<?= url('register') ?>" class="block px-3 py-2 rounded-lg text-sm font-medium bg-primary-600 text-white text-center">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
