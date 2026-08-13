<?php
require_once "../includes/auth.php";
require_once "../db.php";
require_login();

$dept = 'Stock Control / Stock Management';
if (!is_admin() && !(is_department() && strcasecmp((string)current_department(), $dept) === 0)) {
    header("Location: ../dashboard.php?error=access_denied");
    exit();
}

require_once "../includes/department_dashboard_view.php";
?>
