<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isAdmin()) {
    setFlashMessage('error', "Access denied.");
    redirect('profile.php');
}

// Search and Filter logic
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$role_filter = isset($_GET['role']) ? (int)$_GET['role'] : 0;

$query = "SELECT users.*, roles.role_name FROM users JOIN roles ON users.role_id = roles.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($role_filter > 0) {
    $query .= " AND role_id = ?";
    $params[] = $role_filter;
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();

include '../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 fade-in">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">User Directory</h1>
            <p class="text-slate-500 dark:text-slate-400">Manage all registered accounts and their permissions.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="px-5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition-all hover:bg-slate-50 dark:hover:bg-slate-800">
                <i class="fa-solid fa-download mr-2"></i> Export
            </button>
            <a href="../auth/register.php" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-xl font-bold shadow-lg shadow-primary-500/30 transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add New User
            </a>
        </div>
    </div>

    <!-- Users Table Section -->
    <div class="premium-card glass bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white">Directory</h3>
            
            <form action="" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="relative group flex-grow md:flex-grow-0">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search users..." 
                        class="block w-full pl-9 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary-500/20 transition-all">
                </div>
                
                <select name="role" class="py-2.5 pl-4 pr-10 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary-500/20 transition-all">
                    <option value="0">All Roles</option>
                    <option value="1" <?= $role_filter == 1 ? 'selected' : '' ?>>Admin</option>
                    <option value="2" <?= $role_filter == 2 ? 'selected' : '' ?>>User</option>
                </select>
                
                <button type="submit" class="px-5 py-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-xl text-sm font-bold hover:opacity-90 transition-all">
                    Filter
                </button>
                <?php if (!empty($search) || $role_filter > 0): ?>
                <a href="users.php" class="flex items-center justify-center w-11 h-11 bg-slate-100 dark:bg-slate-800 text-slate-500 rounded-xl hover:bg-slate-200 transition-all">
                    <i class="fa-solid fa-xmark"></i>
                </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-800/30">
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Profile Information</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Access Level</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Registry Date</th>
                        <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                        <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img class="w-12 h-12 rounded-2xl object-cover ring-2 ring-slate-100 dark:ring-slate-800 group-hover:ring-primary-500/30 transition-all" src="/uploads/<?= $user['profile_image'] ?>" alt="">
                                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white dark:border-slate-900 rounded-full"></div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($user['name']) ?></p>
                                        <p class="text-xs text-slate-500"><?= htmlspecialchars($user['email']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1.5 text-[10px] font-black rounded-lg border <?= $user['role_id'] == 1 ? 'text-primary-600 border-primary-100 bg-primary-50 dark:bg-primary-900/20 dark:border-primary-800' : 'text-slate-600 border-slate-200 bg-slate-50 dark:bg-slate-800 dark:border-slate-700' ?> uppercase tracking-wider">
                                    <?= $user['role_id'] == 1 ? 'Administrator' : 'Standard User' ?>
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-xs font-bold text-slate-600 dark:text-slate-400"><?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                                <p class="text-[10px] text-slate-400"><?= date('h:i A', strtotime($user['created_at'])) ?></p>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-end gap-3">
                                    <a href="edit_user.php?id=<?= $user['id'] ?>" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-500 hover:bg-primary-600 hover:text-white transition-all duration-300">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <button onclick="confirmDelete('delete_user.php?id=<?= $user['id'] ?>', 'User')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-500 hover:bg-red-600 hover:text-white transition-all duration-300">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-8 py-20">
                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-3xl flex items-center justify-center text-slate-300 mb-6">
                                        <i class="fa-solid fa-user-slash text-3xl"></i>
                                    </div>
                                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No matches found</h4>
                                    <p class="text-slate-500 max-w-xs mx-auto text-sm mb-8">We couldn't find any users matching your current search criteria.</p>
                                    <a href="users.php" class="px-6 py-2.5 bg-primary-600 text-white rounded-xl text-sm font-bold hover:bg-primary-700 transition-all">Clear Filters</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
        <!-- Pagination Placeholder -->
        <div class="p-8 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-xs font-medium text-slate-500">Showing <span class="text-slate-900 dark:text-white font-bold"><?= count($users) ?></span> entries</p>
            <div class="flex gap-2">
                <button class="px-4 py-2 text-xs font-bold text-slate-400 cursor-not-allowed">Previous</button>
                <div class="flex gap-1">
                    <button class="w-8 h-8 rounded-lg bg-primary-600 text-white text-xs font-bold">1</button>
                </div>
                <button class="px-4 py-2 text-xs font-bold text-slate-400 cursor-not-allowed">Next</button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
