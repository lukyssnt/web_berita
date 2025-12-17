<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: " . base_url('admin/login.php'));
    exit;
}
?>