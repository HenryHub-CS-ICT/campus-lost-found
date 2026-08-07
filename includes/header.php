<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $page_title ?? "Campus Lost & Found"; ?>
    </title>

    <link rel="stylesheet" href="/campus-lost-found/assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>


    <?php if (isset($_SESSION["user_id"])) { ?> <!-- If logged in -->

    <div class="layout">

        <aside class="sidebar">

            <div class="sidebar-header">
                <button id="sidebarToggle" class="icon-btn" title="Toggle Sidebar">☰</button>
                <h2 class="logo">Campus L&F</h2>
                <button id="themeToggle" class="theme-toggle-btn icon-btn" title="Toggle Dark/Light Mode">🌙</button>
            </div>

            <nav class="sidebar-nav">

            <?php if (isset($_SESSION["role"])) { ?> <!-- Type of user. Somewhat redundant since login counts this also -->

                <a
                    href="/campus-lost-found/index.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    Home
                </a>

                <?php if (in_array($_SESSION["role"], ["admin", "super_admin"])) { ?>

                     <a
                        href="/campus-lost-found/admin/dashboard.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                        Admin Dashboard
                    </a>

                    <a
                        href="/campus-lost-found/admin/users.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        Users
                    </a>

                    <a
                        href="/campus-lost-found/admin/manage-lost-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-lost-items.php' ? 'active' : ''; ?>">
                        Lost Items
                    </a>

                    <a
                        href="/campus-lost-found/admin/manage-found-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-found-items.php' ? 'active' : ''; ?>">
                        Found Items
                    </a>

                    <a
                        href="/campus-lost-found/admin/manage-claims.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-claims.php' ? 'active' : ''; ?>">
                        Claims
                    </a>

                <?php } else { ?>

                     <a
                        href="/campus-lost-found/dashboard.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                        Dashboard
                    </a>

                    <a
                        href="/campus-lost-found/lost-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'lost-items.php' ? 'active' : ''; ?>">
                        Report Lost
                    </a>

                    <a
                        href="/campus-lost-found/found-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'found-items.php' ? 'active' : ''; ?>">
                        Report Found
                    </a>

                    <a
                        href="/campus-lost-found/browse-lost-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'browse-lost-items.php' ? 'active' : ''; ?>">
                        Browse Lost
                    </a>

                    <a
                        href="/campus-lost-found/browse-found-items.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'browse-found-items.php' ? 'active' : ''; ?>">
                        Browse Found
                    </a>

                    <a
                        href="/campus-lost-found/claims.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'claims.php' ? 'active' : ''; ?>">
                        Claims
                    </a>

                    <a
                        href="/campus-lost-found/my-claims.php"
                        class="<?php echo basename($_SERVER['PHP_SELF']) == 'my-claims.php' ? 'active' : ''; ?>">
                        My Claims
                    </a>
                    
                <?php } ?>

                <a
                    href="/campus-lost-found/profile.php"
                    class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    Profile
                </a>

                <a href="/campus-lost-found/logout.php">
                    Logout
                </a>

            <?php } ?>

            </nav>

        </aside> <!-- Closed in footer -->

        <main class="main-content"> <!-- Closed in footer -->

    <?php } else { ?>

        <header>

            <h1>Campus Lost & Found</h1>

        </header>

            <main class="guest-main">

    <?php } ?>
