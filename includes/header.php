<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - ERP HRIS</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo">ERP</div>
        <div>
            <span>HRIS</span>
            <small>Employee Lifecycle</small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Lifecycle</div>
        <a href="<?php echo $base_url; ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <span class="icon">📊</span><span>Dashboard</span>
        </a>

        <div class="nav-label">Stage 1</div>
        <a href="<?php echo $base_url; ?>/recruitment/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'recruitment') !== false ? 'active' : ''; ?>">
            <span class="icon">🎯</span><span>Recruitment</span><span class="badge">8</span>
        </a>

        <div class="nav-label">Stage 2</div>
        <a href="<?php echo $base_url; ?>/recruitment/offer_letter/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'offer_letter') !== false ? 'active' : ''; ?>">
            <span class="icon">📄</span><span>Offer Letter</span><span class="badge">3</span>
        </a>

        <div class="nav-label">Stage 3</div>
        <a href="<?php echo $base_url; ?>/joining/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'joining') !== false ? 'active' : ''; ?>">
            <span class="icon">🚪</span><span>Joining</span><span class="badge">2</span>
        </a>

        <div class="nav-label">Stage 4</div>
        <a href="<?php echo $base_url; ?>/employee_master/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'employee_master') !== false ? 'active' : ''; ?>">
            <span class="icon">👤</span><span>Employee Master</span>
        </a>

        <div class="nav-label">Stage 5</div>
        <a href="<?php echo $base_url; ?>/probation/list.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'probation') !== false && basename($_SERVER['PHP_SELF']) == 'list.php') ? 'active' : ''; ?>">
            <span class="icon">📝</span><span>Probation Appraisal</span><span class="badge">12</span>
        </a>
        <a href="<?php echo $base_url; ?>/probation/approve.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'probation') !== false && basename($_SERVER['PHP_SELF']) == 'approve.php') ? 'active' : ''; ?>">
            <span class="icon">✅</span><span>Pending Approval</span><span class="badge">5</span>
        </a>

        <div class="nav-label">Stage 6</div>
        <a href="<?php echo $base_url; ?>/confirmation/list.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'confirmation') !== false && basename($_SERVER['PHP_SELF']) == 'list.php') ? 'active' : ''; ?>">
            <span class="icon">🎉</span><span>Confirmation</span>
        </a>
        <a href="<?php echo $base_url; ?>/confirmation/generate.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'confirmation') !== false && basename($_SERVER['PHP_SELF']) == 'generate.php') ? 'active' : ''; ?>">
            <span class="icon">📄</span><span>Generate Letter</span>
        </a>

        <div class="nav-label">Templates</div>
        <a href="<?php echo $base_url; ?>/templates/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'templates') !== false ? 'active' : ''; ?>">
            <span class="icon">📋</span><span>Letter Templates</span>
        </a>

        <div class="nav-label">Reports</div>
        <a href="<?php echo $base_url; ?>/reports/probation_summary.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>">
            <span class="icon">📈</span><span>Reports</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="#"><span class="icon">⚙️</span><span>Settings</span></a>
        <a href="#"><span class="icon">🚪</span><span>Logout</span></a>
    </div>
</aside>

<main class="main-content">
    <header class="top-header">
        <div class="page-title-area">
            <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
            <div class="breadcrumb"><?php echo $breadcrumb ?? '<a href="dashboard.php">Home</a> / Onboarding'; ?></div>
        </div>
        <div class="header-right">
            <div class="dropdown">
                <button class="notification-btn">
                    🔔
                    <span class="dot"></span>
                </button>
                <div class="dropdown-menu" id="notificationDropdown">
                    <div class="dropdown-header">Notifications</div>
                    <div class="dropdown-item">
                        <div><strong>Reminder:</strong> John Doe probation ends in 7 days</div>
                    </div>
                    <div class="dropdown-item">
                        <div><strong>Approval Needed:</strong> Jane Smith appraisal pending</div>
                    </div>
                    <div class="dropdown-item">
                        <div><strong>Complete:</strong> Mike Johnson confirmed</div>
                    </div>
                </div>
            </div>
            <div class="user-info">
                <div class="user-avatar">HR</div>
                <div>
                    <div class="user-name"><?php echo getCurrentUserName(); ?></div>
                    <div class="user-role"><?php echo getCurrentUserRole(); ?></div>
                </div>
            </div>
        </div>
    </header>

    <div class="page-content">
