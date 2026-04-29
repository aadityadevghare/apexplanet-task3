<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['profile_image'] = $user['profile_image'];
            
            setFlashMessage('success', "Welcome back, " . $user['name'] . "!");
            redirect(BASE_URL . 'index.php');
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include '../includes/header.php';
?>

<div class="min-h-[calc(100vh-64px)] flex items-center justify-center p-6 bg-gradient-to-br from-primary-50 to-white dark:from-slate-950 dark:to-slate-900">
    <div class="max-w-5xl w-full grid md:grid-cols-2 bg-white dark:bg-slate-900 rounded-[2rem] overflow-hidden shadow-2xl border border-slate-100 dark:border-slate-800">
        <!-- Left Side: Branding/Image -->
        <div class="hidden md:flex flex-col justify-center p-12 bg-primary-600 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary/20 rounded-full -ml-32 -mb-32 blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center text-3xl mb-8 animate-float">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1 class="text-4xl font-bold mb-6 leading-tight">Secure Access to Your Dashboard</h1>
                <p class="text-primary-100 text-lg mb-8 leading-relaxed">Manage your users, track analytics, and optimize your workflow with our premium management system.</p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="text-primary-50">Role-based Access Control</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="text-primary-50">Real-time Data Updates</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="text-primary-50">Enterprise-grade Security</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="p-8 md:p-16 flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Welcome Back</h2>
                <p class="text-slate-500 dark:text-slate-400">Please enter your details to sign in</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" name="email" required placeholder="name@company.com" 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-2 ml-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Password</label>
                        <a href="#" class="text-xs font-bold text-primary-600 hover:text-primary-700 dark:text-primary-400">Forgot password?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-500 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" required placeholder="••••••••" 
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white placeholder:text-slate-400 transition-all focus:bg-white dark:focus:bg-slate-900">
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="remember-me" type="checkbox" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-slate-300 dark:border-slate-700 rounded transition-colors bg-white dark:bg-slate-800">
                    <label for="remember-me" class="ml-2 block text-sm text-slate-600 dark:text-slate-400">
                        Remember me for 30 days
                    </label>
                </div>

                <button type="submit" class="w-full py-4 px-6 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold shadow-lg shadow-primary-500/30 transition-all transform hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                    Sign In <i class="fa-solid fa-arrow-right text-sm"></i>
                </button>
            </form>

            <p class="mt-10 text-center text-sm text-slate-500 dark:text-slate-400">
                Don't have an account? 
                <a href="<?= BASE_URL ?>auth/register.php" class="font-bold text-primary-600 hover:text-primary-700 dark:text-primary-400 transition-colors">Create account</a>
            </p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
