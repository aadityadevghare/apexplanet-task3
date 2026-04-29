<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMS Pro - Modern User Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        },
                        secondary: '#ec4899',
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-200 min-h-screen flex flex-col transition-colors duration-300" id="body">

<?php displayFlashMessage(); ?>

<?php if (isLoggedIn()): ?>
<nav class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200 dark:border-slate-800 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="<?= BASE_URL ?>index.php" class="flex items-center gap-2 text-xl font-bold bg-gradient-to-r from-primary-600 to-secondary bg-clip-text text-transparent">
                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center text-white text-sm shadow-lg shadow-primary-500/30">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    UMS Pro
                </a>
                
                <div class="hidden md:flex ml-10 space-x-4">
                    <a href="<?= BASE_URL ?>index.php" class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Home</a>
                    <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>dashboard/index.php" class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Dashboard</a>
                    <a href="<?= BASE_URL ?>dashboard/users.php" class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Manage Users</a>
                    <a href="<?= BASE_URL ?>dashboard/settings.php" class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Settings</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <a href="<?= BASE_URL ?>dashboard/notifications.php" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border border-slate-200 dark:border-slate-800 relative">
                    <i class="fa-solid fa-bell"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-slate-900 animate-pulse"></span>
                </a>

                <button id="theme-toggle" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border border-slate-200 dark:border-slate-800">
                    <i class="fa-solid fa-moon"></i>
                </button>
                
                <div class="relative group">
                    <button class="flex items-center gap-3 p-1 pr-3 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border border-transparent hover:border-slate-200 dark:hover:border-slate-700">
                        <img class="h-8 w-8 rounded-full object-cover ring-2 ring-primary-500/20" src="<?= BASE_URL ?>uploads/<?= $_SESSION['profile_image'] ?? 'default.png' ?>" alt="Profile">
                        <div class="text-left hidden sm:block">
                            <p class="text-xs font-bold text-slate-900 dark:text-white leading-none mb-0.5"><?= htmlspecialchars($_SESSION['name']) ?></p>
                            <p class="text-[10px] text-slate-500 font-medium uppercase tracking-wider"><?= isAdmin() ? 'Administrator' : 'User' ?></p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>
                    
                    <!-- Dropdown -->
                    <div class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right translate-y-1 group-hover:translate-y-0">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 mb-1">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate"><?= htmlspecialchars($_SESSION['name']) ?></p>
                            <p class="text-xs text-slate-500 truncate"><?= htmlspecialchars($_SESSION['email']) ?></p>
                        </div>
                        <a href="<?= BASE_URL ?>dashboard/profile.php" class="flex items-center px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            <i class="fa-solid fa-circle-user w-5"></i> My Profile
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="<?= BASE_URL ?>dashboard/index.php" class="flex items-center px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
                        </a>
                        <?php endif; ?>
                        <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
                        <a href="<?= BASE_URL ?>auth/logout.php" class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Sign out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="flex-grow">
