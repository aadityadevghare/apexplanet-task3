<?php
// Session Security & Reliability
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
$sessionPath = __DIR__ . '/../sessions';
if (!is_dir($sessionPath)) { mkdir($sessionPath, 0777, true); }
session_save_path($sessionPath);
session_start();

// Production Settings
error_reporting(0);
ini_set('display_errors', 0);

// Dynamically determine the base URL for the project
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$project_root = str_replace(['/auth', '/dashboard', '/includes'], '', dirname($script));
if ($project_root === '/') $project_root = '';
define('BASE_URL', $protocol . "://" . $host . $project_root . "/");

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1; // 1 = Admin
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success' or 'error'
        'message' => $message
    ];
}

function logActivity($action) {
    global $pdo;
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $action]);
    }
}

function displayFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] === 'error' ? 'red' : 'green';
        $message = $_SESSION['flash']['message'];
        
        echo "<div id='flash-message' class='fixed top-5 right-5 z-50 bg-{$type}-100 border border-{$type}-400 text-{$type}-700 px-4 py-3 rounded shadow-lg transition-opacity duration-500 flex items-center justify-between min-w-[300px]'>
                <span class='block sm:inline mr-4'>{$message}</span>
                <button onclick='document.getElementById(\"flash-message\").remove()' class='text-{$type}-700 font-bold focus:outline-none'>&times;</button>
              </div>";
        echo "<script>
                setTimeout(() => {
                    const el = document.getElementById('flash-message');
                    if(el) {
                        el.style.opacity = '0';
                        setTimeout(() => el.remove(), 500);
                    }
                }, 4000);
              </script>";
              
        unset($_SESSION['flash']);
    }
}
?>
