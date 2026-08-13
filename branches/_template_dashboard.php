<?php
/* =====================================================================
   BRANCH DASHBOARD TEMPLATE
   1. Copy this file and rename it, e.g. sm_north_dashboard.php
   2. Change $thisBranch below to the exact branch name assigned to users.
===================================================================== */

require_once "../includes/auth.php";
require_once "../db.php";
require_login();

$thisBranch = "CHANGE THIS BRANCH NAME";

if (!is_admin() && !(is_staff() && branch_equals(current_branch(), $thisBranch))) {
    header("Location: ../dashboard.php?error=access_denied");
    exit();
}

require_once "../includes/branch_dashboard_view.php";
?>
