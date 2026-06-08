<?php $title = 'Edit Category - ' . APP_NAME; ?>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="<?= url('admin/categories') ?>" class="text-sm text-gray-500 hover:text-primary-600 flex items-center gap-1">
                <i class="fa-solid fa-arrow-left text-xs"></i> Back to Categories
            </a>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Category</h1>

        <form method="POST" class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 space-y-6">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                <input type="text" name="name" required value="<?= e($_POST['name'] ?? $category['name']) ?>"
                       class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all"><?= e($_POST['description'] ?? $category['description']) ?></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Font Awesome Icon</label>
                    <input type="text" name="icon" value="<?= e($_POST['icon'] ?? $category['icon']) ?>"
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($_POST['sort_order'] ?? $category['sort_order']) ?>"
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-all">
                </div>
            </div>
            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="w-4 h-4 text-primary-600 rounded border-gray-300 focus:ring-primary-500" <?= ($category['is_active'] ? 'checked' : '') ?>>
                    <span class="text-sm font-medium text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Update Category</button>
                <a href="<?= url('admin/categories') ?>" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
