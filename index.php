<?php
$page_title = "Home";
session_start();
include "config/db.php";

/*
//Simple redirection logic to dashboard or login page based on session status
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
*/

?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>


    <div class="landing-container">

        <h1>Campus Lost & Found System</h1>

        <p>
            A simple platform to report lost items, post found items,
            and help reunite belongings with their owners.
        </p>

        <div class="landing-buttons">

            <?php if (isset($_SESSION["user_id"])) { ?>

                <?php if (in_array($_SESSION["role"], ["admin", "super_admin"])) { ?>

                    <a href="/campus-lost-found/admin/dashboard.php" class="btn">Go to Dashboard</a>

                <?php } else { ?>

                    <a href="/campus-lost-found/dashboard.php" class="btn">Go to Dashboard</a>

                <?php } ?>

            <?php } else { ?>

                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn">Register</a>

            <?php } ?>

        </div>

    </div>

    <br>
    <br>
    <br>
    <br>
    <br>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>