<?php $title = 'Admin Dashboard - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen">
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-500 text-sm">Manage your marketplace</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Total Users</span>
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-users text-blue-600"></i></div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= $stats['total_users'] ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Vendors</span>
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-store text-purple-600"></i></div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= $stats['total_vendors'] ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Orders</span>
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-shopping-bag text-green-600"></i></div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= $stats['total_orders'] ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-500">Revenue</span>
                    <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-dollar-sign text-primary-600"></i></div>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?= price($stats['total_revenue']) ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Recent Orders</h2>
                    <a href="<?= url('admin/orders') ?>" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
                </div>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($recentOrders['orders'] as $order): ?>
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900 text-sm"><?= e($order['order_number']) ?></p>
                            <p class="text-xs text-gray-500"><?= e($order['customer_name'] ?? 'Guest') ?> • <?= date('M d', strtotime($order['created_at'])) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900 text-sm"><?= price($order['total']) ?></p>
                            <span class="text-xs px-2 py-0.5 rounded-full <?= $order['status'] === 'delivered' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' ?>"><?= ucfirst($order['status']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">New Users</h2>
                    <a href="<?= url('admin/users') ?>" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
                </div>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($recentUsers as $user): ?>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                            <span class="font-bold text-gray-500 text-sm"><?= e(substr($user['name'], 0, 1)) ?></span>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 text-sm"><?= e($user['name']) ?></p>
                            <p class="text-xs text-gray-500"><?= e($user['email']) ?></p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium 
                            <?= $user['role'] === 'admin' ? 'bg-red-100 text-red-700' : ($user['role'] === 'vendor' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700') ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
