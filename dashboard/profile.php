<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isLoggedIn()) redirect('../auth/login.php');

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    
    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email taken by someone else
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            $error = "Email already in use.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$name, $email, $user_id])) {
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                setFlashMessage('success', "Profile updated successfully.");
                redirect('profile.php');
            }
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!password_verify($current, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $user_id]);
        setFlashMessage('success', "Password changed successfully.");
        redirect('/dashboard/profile.php');
    }
}

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $error = "Only JPG and PNG files allowed.";
    } elseif ($file['size'] > 2000000) { // 2MB
        $error = "File size must be less than 2MB.";
    } else {
        $newName = uniqid('profile_') . '.' . $ext;
        $uploadPath = '../uploads/' . $newName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // Delete old image if not default
            $stmt = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $old = $stmt->fetch();
            if ($old['profile_image'] !== 'default.png') {
                $oldPath = '../uploads/' . $old['profile_image'];
                if (file_exists($oldPath)) unlink($oldPath);
            }

            $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
            $stmt->execute([$newName, $user_id]);
            $_SESSION['profile_image'] = $newName;
            setFlashMessage('success', "Profile image updated!");
            redirect('/dashboard/profile.php');
        }
    }
}

$stmt = $pdo->prepare("SELECT users.*, roles.role_name FROM users JOIN roles ON users.role_id = roles.id WHERE users.id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

include '../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 fade-in">
    <div class="mb-10 text-center md:text-left">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">My Profile</h1>
        <p class="text-slate-500 dark:text-slate-400">Manage your personal information and account security.</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm mb-8 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar: Image & Stats -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm p-8 text-center overflow-hidden relative">
                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-primary-600 to-secondary opacity-10"></div>
                
                <div class="relative mb-6 inline-block group">
                    <img class="w-32 h-32 rounded-[2rem] object-cover ring-4 ring-white dark:ring-slate-900 shadow-xl mx-auto" src="/uploads/<?= $user['profile_image'] ?>" alt="">
                    <form action="" method="POST" enctype="multipart/form-data" class="absolute bottom-0 right-0">
                        <label for="img-upload" class="w-10 h-10 bg-primary-600 text-white rounded-xl flex items-center justify-center cursor-pointer shadow-lg hover:bg-primary-700 transition-all border-2 border-white dark:border-slate-900">
                            <i class="fa-solid fa-camera text-xs"></i>
                        </label>
                        <input type="file" id="img-upload" name="profile_image" class="hidden" onchange="this.form.submit()">
                    </form>
                </div>
                
                <h2 class="text-xl font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($user['name']) ?></h2>
                <span class="inline-flex mt-2 px-3 py-1 text-[10px] font-bold rounded-full border border-primary-200 bg-primary-50 text-primary-600 dark:bg-primary-900/20 dark:border-primary-800 uppercase tracking-widest">
                    <?= $user['role_name'] ?>
                </span>
                
                <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-800 text-left">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Account Stats</p>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Member Since</span>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300"><?= date('M Y', strtotime($user['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Security Status</span>
                            <span class="text-sm font-bold text-green-500 flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[10px]"></i> High</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content: Forms -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Basic Info Form -->
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm p-8">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">General Information</h3>
                </div>

                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">Full Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required
                                class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">Email Address</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                                class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" name="update_profile" class="px-8 py-3.5 bg-slate-900 dark:bg-primary-600 hover:bg-slate-800 dark:hover:bg-primary-700 text-white rounded-2xl font-bold transition-all shadow-lg shadow-slate-200 dark:shadow-primary-500/20">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Form -->
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm p-8">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 flex items-center justify-center">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Security Settings</h3>
                </div>

                <form action="" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">Current Password</label>
                        <input type="password" name="current_password" required placeholder="••••••••"
                            class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">New Password</label>
                            <input type="password" name="new_password" required placeholder="••••••••"
                                class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">Confirm New Password</label>
                            <input type="password" name="confirm_password" required placeholder="••••••••"
                                class="block w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 transition-all">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" name="change_password" class="px-8 py-3.5 bg-orange-600 hover:bg-orange-700 text-white rounded-2xl font-bold transition-all shadow-lg shadow-orange-500/20">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
