<?php
require_once '../includes/config.php';
unset($_SESSION['admin_logged_in']);
setFlash('success', 'Logged out successfully');
redirect(BASE_URL . '/');
?>
