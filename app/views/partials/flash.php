<?php
$success = flash('success');
$error = flash('error');
?>
<?php if ($success): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-3 fade-in">
        <i class="fa-solid fa-circle-check text-green-600"></i>
        <span class="text-sm font-medium"><?= e($success) ?></span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-3 fade-in">
        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
        <span class="text-sm font-medium"><?= e($error) ?></span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
<?php endif; ?>
