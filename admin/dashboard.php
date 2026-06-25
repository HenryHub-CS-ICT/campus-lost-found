<?php
include "../includes/admin-auth.php"; // Notice rel path link

// Sys Dynamics
$users =
    $conn->query("
        SELECT COUNT(*) total
        FROM users
    ")->fetch_assoc();

$lost =
    $conn->query("
        SELECT COUNT(*) total
        FROM lost_items
    ")->fetch_assoc();

$found =
    $conn->query("
        SELECT COUNT(*) total
        FROM found_items
    ")->fetch_assoc();

$claims =
    $conn->query("
        SELECT COUNT(*) total
        FROM claims
    ")->fetch_assoc();

?>

<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<div class="page-header">

    <h1>Admin Dashboard</h1>

    <p>
        System overview and management
    </p>

</div>


<div class="dashboard-cards">

    <div class="card">
        <h2><?php echo $users["total"]; ?></h2>
        <p>Total Users</p>
    </div>

    <div class="card">
        <h2><?php echo $lost["total"]; ?></h2>
        <p>Lost Items</p>
    </div>

    <div class="card">
        <h2><?php echo $found["total"]; ?></h2>
        <p>Found Items</p>
    </div>

    <div class="card">
        <h2><?php echo $claims["total"]; ?></h2>
        <p>Claims</p>
    </div>

</div>


<hr>

<nav>
<div class="dashboard-actions">
    <a href="manage-lost-items.php" class="dashboard-link">Manage Lost Items</a>
    <a href="manage-found-items.php" class="dashboard-link">Manage Found Items</a><br>
    <a href="manage-claims.php" class="dashboard-link">Manage Claims</a>
    <a href="users.php" class="dashboard-link">Manage Users</a>
</div>
</nav>

<br>

<hr><br><hr>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "../includes/footer.php"; ?>
