<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect('/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role_id = 2; // Default to 'User'
            
            // First user becomes Admin automatically for convenience in this demo
            $stmt = $pdo->query("SELECT count(*) FROM users");
            if ($stmt->fetchColumn() == 0) {
                $role_id = 1;
            }

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password, $role_id])) {
                // Get the newly created user's ID
                $user_id = $pdo->lastInsertId();
                
                // Automatically log them in
                $_SESSION['user_id'] = $user_id;
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['role_id'] = $role_id;
                $_SESSION['profile_image'] = 'default.png';

                logActivity("New user registered: " . $name);
                setFlashMessage('success', "Account created! Welcome to your dashboard.");
                redirect(BASE_URL . 'index.php');
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="min-h-[calc(100vh-64px)] flex items-center justify-center p-6 bg-gradient-to-br from-primary-50 to-white dark:from-slate-950 dark:to-slate-900">
    <div class="max-w-5xl w-full grid md:grid-cols-2 bg-white dark:bg-slate-900 rounded-[2rem] overflow-hidden shadow-2xl border border-slate-100 dark:border-slate-800">
        <!-- Right Side: Branding/Image (Swapped for variation) -->
        <div class="hidden md:flex flex-col justify-center p-12 bg-secondary text-white relative overflow-hidden order-last">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary-600/20 rounded-full -ml-32 -mb-32 blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center text-3xl mb-8 animate-float">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h1 class="text-4xl font-bold mb-6 leading-tight">Join Our Premium Community</h1>
                <p class="text-pink-50 text-lg mb-8 leading-relaxed">Create an account to start managing your data with elegance and efficiency.</p>
                
                <ul class="space-y-4">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-pink-200"></i>
                        <span>Unlimited User Management</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-pink-200"></i>
                        <span>Advanced Analytics Dashboard</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-pink-200"></i>
                        <span>Secure Cloud Storage</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Left Side: Register Form -->
        <div class="p-8 md:p-16 flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Create Account</h2>
                <p class="text-slate-500 dark:text-slate-400">Join UMS Pro today</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5 ml-1">Full Name</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <input type="text" name="name" required placeholder="John Doe" value="<?= isset($name) ? $name : '' ?>"
                            class="block w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5 ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" name="email" required placeholder="name@company.com" value="<?= isset($email) ? $email : '' ?>"
                            class="block w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" required placeholder="••••••••" 
                            class="block w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5 ml-1">Confirm Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-shield-check"></i>
                        </div>
                        <input type="password" name="confirm_password" required placeholder="••••••••" 
                            class="block w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 px-6 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold shadow-lg shadow-primary-500/30 transition-all transform hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                        Create Account <i class="fa-solid fa-user-plus text-sm"></i>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
                Already have an account? 
                <a href="login.php" class="font-bold text-primary-600 hover:text-primary-700 dark:text-primary-400 transition-colors">Sign in</a>
            </p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
