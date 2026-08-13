<?php
require_once "../includes/auth.php";
require_once "../db.php";
require_login();

$thisBranch = 'Noma';
if (!is_admin() && !(is_staff() && branch_equals(current_branch(), $thisBranch))) {
    header("Location: ../dashboard.php?error=access_denied");
    exit();
}

require_once "../includes/branch_dashboard_view.php";
?>
