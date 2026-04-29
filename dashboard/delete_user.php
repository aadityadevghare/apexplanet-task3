<?php
require_once '../includes/functions.php';
require_once '../config/database.php';

if (!isAdmin()) {
    die("Unauthorized access.");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Prevent self-deletion
    if ($id == $_SESSION['user_id']) {
        setFlashMessage('error', "You cannot delete your own account.");
        redirect('/dashboard/users.php');
    }

    // Get user info for image deletion if needed
    $stmt = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if ($user) {
        // Delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$id])) {
            // Delete image if not default
            if ($user['profile_image'] !== 'default.png') {
                $imgPath = '../uploads/' . $user['profile_image'];
                if (file_exists($imgPath)) unlink($imgPath);
            }
            logActivity("Deleted user ID: " . $id);
    setFlashMessage('success', "User deleted successfully.");
        } else {
            setFlashMessage('error', "Failed to delete user.");
        }
    }
}

redirect('/dashboard/users.php');
?>
