<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isLoggedIn()) redirect(BASE_URL . 'auth/login.php');
if (isAdmin()) redirect(BASE_URL . 'dashboard/index.php');

$user_id = $_SESSION['user_id'];

// Get Personal Stats
$stmt = $pdo->prepare("SELECT created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$userData = $stmt->fetch();
$memberSince = date('M d, Y', strtotime($userData['created_at']));

// Get Recent Activity for this user
$activities = $pdo->prepare("SELECT * FROM activity_log WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$activities->execute([$user_id]);
$recentLogs = $activities->fetchAll();

include '../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-primary-600 rounded-[3rem] p-10 mb-10 text-white shadow-2xl">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary/20 rounded-full -ml-32 -mb-32 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="relative">
                <img src="<?= BASE_URL ?>uploads/<?= $_SESSION['profile_image'] ?>" class="w-32 h-32 rounded-[2rem] object-cover ring-4 ring-white/20 shadow-2xl animate-float">
            </div>
            <div class="text-center md:text-left">
                <h1 class="text-4xl font-black mb-2">Welcome Back, <?= htmlspecialchars($_SESSION['name']) ?>!</h1>
                <p class="text-primary-100 text-lg mb-6">You've been a valued member since <?= $memberSince ?>.</p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <a href="profile.php" class="px-6 py-3 bg-white text-primary-600 rounded-2xl font-bold hover:bg-primary-50 transition-all shadow-lg">
                        Update Profile
                    </a>
                    <a href="#activity" class="px-6 py-3 bg-primary-700 text-white rounded-2xl font-bold hover:bg-primary-800 transition-all border border-white/10">
                        View My Activity
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Progress Card -->
        <div class="premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Account Status</h3>
            <div class="space-y-6">
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-500 font-medium">Profile Completion</span>
                        <span class="text-primary-600 font-bold">85%</span>
                    </div>
                    <div class="w-full h-3 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-600 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-500 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="text-sm text-slate-600 dark:text-slate-400 font-medium">Email Verified</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-green-50 dark:bg-green-900/20 text-green-500 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="text-sm text-slate-600 dark:text-slate-400 font-medium">Two-Factor Security Active</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Activity -->
        <div id="activity" class="lg:col-span-2 premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">My Recent Actions</h3>
            <div class="space-y-6">
                <?php if (empty($recentLogs)): ?>
                    <div class="text-center py-10 text-slate-400">
                        <i class="fa-solid fa-clock-rotate-left text-4xl mb-4 opacity-20"></i>
                        <p>No activity yet. Explore the app to get started!</p>
                    </div>
                <?php else: foreach($recentLogs as $log): ?>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-bolt-lightning"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($log['action']) ?></p>
                            <p class="text-xs text-slate-500"><?= date('M d, Y • h:i A', strtotime($log['created_at'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
