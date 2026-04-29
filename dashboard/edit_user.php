<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isAdmin()) redirect('../index.php');

$error = '';
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id <= 0) redirect('users.php');

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) redirect('users.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $role_id = (int)$_POST['role_id'];

    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role_id = ? WHERE id = ?");
        if ($stmt->execute([$name, $email, $role_id, $user_id])) {
            setFlashMessage('success', "User updated successfully.");
            redirect('users.php');
        } else {
            $error = "Failed to update user.";
        }
    }
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();

include '../includes/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-12 fade-in">
    <div class="mb-10">
        <a href="/dashboard/users.php" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-primary-600 mb-4 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Directory
        </a>
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Edit User Account</h1>
        <p class="text-slate-500 dark:text-slate-400">Modifying profile for: <span class="font-bold text-slate-700 dark:text-slate-300"><?= htmlspecialchars($user['name']) ?></span></p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm mb-8">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-xl p-10">
        <form action="" method="POST" class="space-y-6">
            <div class="flex items-center gap-6 mb-10 pb-10 border-b border-slate-100 dark:border-slate-800">
                <img class="w-20 h-20 rounded-3xl object-cover ring-4 ring-primary-50 dark:ring-primary-900/20 shadow-lg" src="/uploads/<?= $user['profile_image'] ?>" alt="">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Status</p>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-sm font-bold text-slate-900 dark:text-white">Active Account</span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all outline-none">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                    class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all outline-none">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Access Role</label>
                <select name="role_id" class="block w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all outline-none appearance-none cursor-pointer">
                    <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>" <?= $user['role_id'] == $role['id'] ? 'selected' : '' ?>><?= $role['role_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="pt-6 flex gap-4">
                <button type="submit" class="flex-grow py-4 px-8 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold shadow-lg shadow-primary-500/30 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                    Update Account
                </button>
                <a href="/dashboard/users.php" class="py-4 px-8 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
