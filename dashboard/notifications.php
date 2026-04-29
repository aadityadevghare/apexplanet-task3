<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isLoggedIn()) redirect(BASE_URL . 'auth/login.php');

$user_id = $_SESSION['user_id'];

// Simulation of notifications
$notifications = [
    [
        'title' => 'Security Alert',
        'message' => 'A new login was detected from a Chrome browser on Mac OS.',
        'time' => '2 hours ago',
        'type' => 'warning',
        'icon' => 'fa-shield-halved'
    ],
    [
        'title' => 'System Update',
        'message' => 'The UMS Pro system has been upgraded to version 2.0 with premium UI elements.',
        'time' => '1 day ago',
        'type' => 'info',
        'icon' => 'fa-circle-up'
    ],
    [
        'title' => 'Welcome to UMS Pro',
        'message' => 'Thank you for joining our premium user management platform.',
        'time' => '2 days ago',
        'type' => 'success',
        'icon' => 'fa-face-smile'
    ]
];

include '../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">Notifications</h1>
            <p class="text-slate-500 dark:text-slate-400">Stay updated with the latest activity in your account.</p>
        </div>
        <button class="text-sm font-bold text-primary-600 hover:text-primary-700 transition-colors">
            Mark all as read
        </button>
    </div>

    <div class="space-y-4">
        <?php foreach ($notifications as $n): ?>
            <?php 
                $colors = [
                    'warning' => 'bg-amber-50 text-amber-600 border-amber-100 dark:bg-amber-900/10 dark:border-amber-900/20',
                    'info' => 'bg-blue-50 text-blue-600 border-blue-100 dark:bg-blue-900/10 dark:border-blue-900/20',
                    'success' => 'bg-green-50 text-green-600 border-green-100 dark:bg-green-900/10 dark:border-green-900/20'
                ];
            ?>
            <div class="premium-card bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 flex gap-6 items-start">
                <div class="w-12 h-12 flex-shrink-0 rounded-2xl flex items-center justify-center text-lg <?= $colors[$n['type']] ?>">
                    <i class="fa-solid <?= $n['icon'] ?>"></i>
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="font-bold text-slate-900 dark:text-white"><?= $n['title'] ?></h3>
                        <span class="text-[10px] font-bold text-slate-400 uppercase"><?= $n['time'] ?></span>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed"><?= $n['message'] ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State for later -->
    <?php if (empty($notifications)): ?>
        <div class="text-center py-20 bg-white dark:bg-slate-900 rounded-[3rem] border border-dashed border-slate-200 dark:border-slate-700">
            <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center text-slate-300 mx-auto mb-6">
                <i class="fa-solid fa-bell-slash text-3xl"></i>
            </div>
            <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2">All caught up!</h4>
            <p class="text-slate-500">You have no new notifications at this time.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
