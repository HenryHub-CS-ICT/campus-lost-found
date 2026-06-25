<?php
include "../includes/admin-auth.php";


//pagination setup
$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

$search = $_GET["search"] ?? "";
$term = "%$search%";


//Fetch found items
/*
$found = $conn->query("
    SELECT f.*, u.fullname
    FROM found_items f
    JOIN users u ON f.user_id = u.user_id
    ORDER BY f.created_at DESC
");   */
$stmt = $conn->prepare("
    SELECT f.*, u.fullname
    FROM found_items f
    JOIN users u ON f.user_id = u.user_id
    WHERE f.title LIKE ?
    ORDER BY f.created_at DESC
    LIMIT ? OFFSET ?
"); //Limit and offset for pagination

$stmt->bind_param("sii", $term, $limit, $offset);
$stmt->execute();

$found = $stmt->get_result();

// For pagination, considering search
$countQuery = $conn->prepare("
    SELECT COUNT(*) as total
    FROM found_items
    WHERE title LIKE ?
");

$countQuery->bind_param("s", $term);
$countQuery->execute();
$total = $countQuery->get_result()->fetch_assoc()["total"];

$pages = ceil($total / $limit);

?>


<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<h1>Manage Items</h1>

<h2>Found Items</h2>

<!-- Search box -->
<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search items..."
        value="<?php echo $_GET['search'] ?? ''; ?>">
    <button type="submit">Search</button>
</form>

<div class="items-grid">

    <?php while ($row = $found->fetch_assoc()) { ?>

    <div class="item-card searchable-card">

        <h3><?php echo $row["title"]; ?></h3>

        <?php if (!empty($row["image"])) { ?> <!-- Notice: ../uploads/ -->
            <img src="../uploads/<?php echo $row["image"]; ?>" width="150">
        <?php } ?>

        <p>Posted by: <?php echo htmlspecialchars($row["fullname"]); ?></p>

        <p><?php echo $row["description"]; ?></p>

        <a href="delete-item.php?type=found&id=<?php echo $row['found_id']; ?>" 
            class="action-link action-delete">
            Delete
        </a>

    </div>

    <?php } ?>

</div>

<!-- Pagination Links -->
<div class="pagination">

<?php for ($i = 1; $i <= $pages; $i++) { ?>

    <a href="?search=<?php echo $search; ?>&page=<?php echo $i; ?>">
        <?php echo $i; ?>
    </a>

<?php } ?>

</div>


<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "../includes/footer.php"; ?>
