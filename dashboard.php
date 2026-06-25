<?php
$page_title = "Dashboard";
session_start();

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}
?>

<?php
include "config/db.php";

//GET COUNTS
$user_id = $_SESSION["user_id"];

// Lost items
$lost_count = $conn->query("
    SELECT COUNT(*) AS total
    FROM lost_items
    WHERE user_id = $user_id
")->fetch_assoc()['total'];

// Found items
$found_count = $conn->query("
    SELECT COUNT(*) AS total
    FROM found_items
    WHERE user_id = $user_id
")->fetch_assoc()['total'];

// Claims (received for user's found items)
$claims_count = $conn->query("
    SELECT COUNT(*) AS total
    FROM claims c
    JOIN found_items f ON c.found_id = f.found_id
    WHERE f.user_id = $user_id AND c.status = 'pending'
")->fetch_assoc()['total'];

?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <div class="page-header">

        <h1>Dashboard</h1>

        <p>
            Welcome back,
            <?php echo htmlspecialchars($_SESSION["fullname"]); ?>
        </p>

    </div>

    <!--Statistics cards-->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Lost Items</h3>
            <p><?php echo $lost_count; ?></p>
        </div>

        <div class="card">
            <h3>Found Items</h3>
            <p><?php echo $found_count; ?></p>
        </div>

        <div class="card">
            <h3>Pending Claims</h3>
            <p><?php echo $claims_count; ?></p>
        </div>
    </div>

    <hr>

    <div class="dashboard-actions">
    <nav> 
        <a href="lost-items.php" class="dashboard-link">Report Lost Items</a> 
        <a href="found-items.php" class="dashboard-link">Report Found Items</a>
        <a href="browse-found-items.php" class="dashboard-link">Browse Found Items</a>
        <a href="browse-lost-items.php" class="dashboard-link">Browse Lost Items</a>
        <a href="claims.php" class="dashboard-link"> <!-- pending claims notifications badge -->
            Claims
            <span class="badge" id="claim-count"></span>
        </a>
        <a href="my-claims.php" class="dashboard-link">My Claims</a><br>
        <a href="profile.php" class="dashboard-link">Profile</a><br>
        <a href="logout.php" class="dashboard-link">Logout</a>
    </nav>
    </div>

    <hr><br><hr>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
