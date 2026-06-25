<?php
$page_title = "Browse Lost Items"; 
session_start();
include "config/db.php";

$user_id = $_SESSION["user_id"];

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

// Pagination setup
$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

/*
$stmt = $conn->prepare("
    SELECT *
    FROM lost_items
    WHERE user_id != ?
    ORDER BY created_at DESC
");
*/ 

$search = $_GET["search"] ?? "";
$term = "%$search%";
// Fetch lost items excluding those posted by the logged-in user
$stmt = $conn->prepare("
    SELECT
        l.*,
        u.fullname

    FROM lost_items l

    JOIN users u
        ON l.user_id = u.user_id

    WHERE l.user_id != ?
    AND l.title LIKE ?

    ORDER BY l.created_at DESC
    LIMIT ? OFFSET ?
"); //Limit and offset for pagination

$stmt->bind_param("isii", $user_id, $term, $limit, $offset); //Notice limit and offset parameters also, for pagination.
$stmt->execute();

$items = $stmt->get_result();

// Get total count of items for pagination, considering search.
$count = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM lost_items
    WHERE user_id != ?
    AND title LIKE ?
");

$count->bind_param("is", $user_id, $term);
$count->execute();

$total = $count->get_result()->fetch_assoc()["total"];

$pages = ceil($total / $limit);

?>



<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <h1>Browse Lost Items</h1>

    <form method="GET">
        <input type="text" name="search"
            placeholder="Search lost items..."
            value="<?php echo $_GET['search'] ?? ''; ?>">
        <button type="submit">Search</button>
    </form>

    <div class="items-grid">

        <?php while ($row = $items->fetch_assoc()) { ?>

        <div class="item-card">

            <h3><?php echo $row["title"]; ?></h3>

            <p>
                <strong>Posted by:</strong>
                <?php echo htmlspecialchars($row["fullname"]); ?>
            </p>

            <?php if (!empty($row["image"])) { ?>
                <img src="uploads/<?php echo $row["image"]; ?>" width="150">
            <?php } ?>

            <p><?php echo $row["description"]; ?></p>

            <p>
                Location:
                <?php echo $row["location"]; ?>
            </p>

            <p>
                Date Lost:
                <?php echo $row["date_lost"]; ?>
            </p>

        </div>

        <?php } ?>

    </div>

    <!-- Pagination Links -->
    <div class="pagination">

    <?php for ($i = 1; $i <= $pages; $i++) { ?>

        <a href="?page=<?php echo $i; ?>">
            <?php echo $i; ?>
        </a>

    <?php } ?>

    </div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
