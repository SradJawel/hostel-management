<?php
require_once 'includes/config.php';
unset($_SESSION['tenant_id']);
unset($_SESSION['tenant_name']);
setFlash('success', 'You have been logged out successfully');
redirect('index.php');
?>
