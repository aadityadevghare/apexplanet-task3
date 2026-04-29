<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isAdmin()) {
    setFlashMessage('error', "Access denied. Admin privileges required.");
    redirect('profile.php');
}

// Get Stats
$userCount = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$adminCount = $pdo->query("SELECT count(*) FROM users WHERE role_id = 1")->fetchColumn();
$recentUsers = $pdo->query("SELECT users.*, roles.role_name FROM users JOIN roles ON users.role_id = roles.id ORDER BY created_at DESC LIMIT 5")->fetchAll();

include '../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <!-- Welcome Header -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Admin Dashboard</h1>
            <p class="text-slate-500 dark:text-slate-400">Overview of your user management system.</p>
        </div>
        <a href="users.php" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold shadow-lg shadow-primary-500/30 transition-all transform hover:scale-105 active:scale-95">
            <i class="fa-solid fa-users"></i>
            Manage All Users
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="premium-card bg-white dark:bg-slate-900 p-6 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 flex items-center justify-center text-2xl transition-transform group-hover:rotate-12">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="text-[10px] font-bold text-green-500 bg-green-50 dark:bg-green-900/20 px-3 py-1 rounded-full uppercase tracking-tighter">+12.5%</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-semibold">Total Users</p>
            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-1"><?= $userCount ?></h3>
        </div>

        <div class="premium-card bg-white dark:bg-slate-900 p-6 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl bg-secondary/10 text-secondary flex items-center justify-center text-2xl transition-transform group-hover:rotate-12">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-400 px-3 py-1 bg-slate-50 dark:bg-slate-800 rounded-full uppercase">Active</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-semibold">Administrators</p>
            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-1"><?= $adminCount ?></h3>
        </div>

        <div class="premium-card bg-white dark:bg-slate-900 p-6 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-2xl transition-transform group-hover:rotate-12">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 dark:bg-blue-900/20 px-3 py-1 rounded-full uppercase">98% Success</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-semibold">System Health</p>
            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-1">Great</h3>
        </div>

        <div class="premium-card bg-white dark:bg-slate-900 p-6 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl transition-transform group-hover:rotate-12">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <span class="text-[10px] font-bold text-indigo-500 bg-indigo-50 dark:bg-indigo-900/20 px-3 py-1 rounded-full uppercase">Live</span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-semibold">Server Uptime</p>
            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-1">99%</h3>
        </div>
    </div>

    <!-- Analytics & Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <!-- Distribution Chart -->
        <div class="lg:col-span-1 premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Role Distribution</h3>
            <div class="aspect-square relative flex items-center justify-center">
                <canvas id="roleChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="flex items-center gap-2 text-slate-500"><div class="w-3 h-3 rounded-full bg-primary-600"></div> Admins</span>
                    <span class="font-bold text-slate-900 dark:text-white"><?= $adminCount ?></span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="flex items-center gap-2 text-slate-500"><div class="w-3 h-3 rounded-full bg-secondary"></div> Users</span>
                    <span class="font-bold text-slate-900 dark:text-white"><?= $userCount - $adminCount ?></span>
                </div>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="lg:col-span-2 premium-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Recent Activity</h3>
                <span class="px-3 py-1 bg-primary-50 dark:bg-primary-900/20 text-primary-600 text-[10px] font-black rounded-full uppercase">Live Feed</span>
            </div>
            <div class="space-y-6 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                <?php
                $activities = $pdo->query("SELECT activity_log.*, users.name, users.profile_image FROM activity_log JOIN users ON activity_log.user_id = users.id ORDER BY created_at DESC LIMIT 10")->fetchAll();
                if (empty($activities)): ?>
                    <div class="text-center py-10">
                        <p class="text-slate-400 text-sm">No activity recorded yet.</p>
                    </div>
                <?php else: 
                    foreach ($activities as $log): ?>
                    <div class="flex gap-4 relative">
                        <div class="flex-shrink-0 relative">
                            <img src="<?= BASE_URL ?>uploads/<?= $log['profile_image'] ?>" class="w-10 h-10 rounded-xl object-cover">
                        </div>
                        <div class="flex-grow">
                            <p class="text-sm text-slate-600 dark:text-slate-300">
                                <span class="font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($log['name']) ?></span> 
                                <?= htmlspecialchars($log['action']) ?>
                            </p>
                            <span class="text-[10px] text-slate-400 font-medium"><?= date('M d, h:i A', strtotime($log['created_at'])) ?></span>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Users Table -->
    <div class="premium-card bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden mb-12">
        <div class="p-8 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white">Recent Registrations</h3>
            <a href="users.php" class="text-sm font-bold text-primary-600 hover:text-primary-700 dark:text-primary-400 transition-colors">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50">
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">User</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Joined Date</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($recentUsers as $user): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <img class="w-10 h-10 rounded-full object-cover border border-slate-200 dark:border-slate-700" src="/uploads/<?= $user['profile_image'] ?>" alt="">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($user['name']) ?></p>
                                    <p class="text-xs text-slate-500"><?= htmlspecialchars($user['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <span class="px-3 py-1 text-[10px] font-bold rounded-full border <?= $user['role_id'] == 1 ? 'text-primary-600 border-primary-200 bg-primary-50 dark:bg-primary-900/20 dark:border-primary-800' : 'text-slate-600 border-slate-200 bg-slate-50 dark:bg-slate-800 dark:border-slate-700' ?>">
                                <?= $user['role_name'] ?>
                            </span>
                        </td>
                        <td class="px-8 py-4 text-sm text-slate-600 dark:text-slate-400">
                            <?= date('M d, Y', strtotime($user['created_at'])) ?>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Active</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- Chart.js and Dashboard Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('roleChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Admins', 'Users'],
            datasets: [{
                data: [<?= $adminCount ?>, <?= $userCount - $adminCount ?>],
                backgroundColor: ['#8b5cf6', '#ec4899'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
