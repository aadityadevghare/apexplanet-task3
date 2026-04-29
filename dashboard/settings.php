<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isAdmin()) redirect(BASE_URL . 'index.php');

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real app, you'd save these to a 'settings' table.
    // For now, we'll simulate the success state for the UI.
    $success = "System settings updated successfully!";
    logActivity("Updated system settings");
}

include '../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">System Settings</h1>
        <p class="text-slate-500 dark:text-slate-400">Configure global application parameters and security rules.</p>
    </div>

    <?php if ($success): ?>
        <div class="mb-8 bg-green-50 dark:bg-green-900/20 border border-green-100 dark:border-green-800 text-green-600 dark:text-green-400 p-4 rounded-2xl flex items-center gap-3">
            <i class="fa-solid fa-circle-check"></i>
            <?= $success ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-8">
        <!-- General Section -->
        <div class="premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                <i class="fa-solid fa-sliders text-primary-600"></i> General Configuration
            </h3>
            
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900 dark:text-white">Public Registration</p>
                        <p class="text-xs text-slate-500">Allow new users to sign up themselves.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900 dark:text-white">Maintenance Mode</p>
                        <p class="text-xs text-slate-500">Disable the frontend for non-admin users.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Security Section -->
        <div class="premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                <i class="fa-solid fa-lock text-secondary"></i> Security & Auth
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Password Strength Requirement</label>
                    <select class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500/20 transition-all">
                        <option>Standard (8+ characters)</option>
                        <option selected>Strong (Uppercase, Number, Special)</option>
                        <option>Enterprise (MFA Required)</option>
                    </select>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <div>
                        <p class="font-bold text-slate-900 dark:text-white">Log User Activities</p>
                        <p class="text-xs text-slate-500">Keep a detailed record of every system action.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <button type="reset" class="px-8 py-4 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                Reset
            </button>
            <button type="submit" class="px-8 py-4 bg-primary-600 text-white rounded-2xl font-bold hover:bg-primary-700 shadow-xl shadow-primary-500/30 transition-all">
                Save All Changes
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
