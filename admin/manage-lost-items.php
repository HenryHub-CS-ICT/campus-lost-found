<?php
include "../includes/admin-auth.php";


//pagination setup
$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

$search = $_GET["search"] ?? "";
$term = "%$search%";


//Fetch lost items
/*
$lost = $conn->query("
    SELECT l.*, u.fullname
    FROM lost_items l
    JOIN users u ON l.user_id = u.user_id
    ORDER BY l.created_at DESC
"); */
$stmt = $conn->prepare("
    SELECT l.*, u.fullname
    FROM lost_items l
    JOIN users u ON l.user_id = u.user_id
    WHERE l.title LIKE ?
    ORDER BY l.created_at DESC
    LIMIT ? OFFSET ?
"); //Limit and offset for pagination

$stmt->bind_param("sii", $term, $limit, $offset);
$stmt->execute();

$lost = $stmt->get_result();

// For pagination, considering search
$countQuery = $conn->prepare("
    SELECT COUNT(*) as total
    FROM lost_items
    WHERE title LIKE ?
");

$countQuery->bind_param("s", $term);
$countQuery->execute();
$total = $countQuery->get_result()->fetch_assoc()["total"];
$pages = ceil($total / $limit);

if (isset($_GET["ajax"])) {
    ?>
    <div id="ajax-container">
        <div class="items-grid">
            <?php if ($lost->num_rows === 0) { ?>
                <p class="no-results">No lost items match your search.</p>
            <?php } ?>
            <?php while ($row = $lost->fetch_assoc()) { ?>
            <div class="item-card searchable-card" id="lost-card-<?php echo $row['lost_id']; ?>">
                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
                <?php if (!empty($row["image"])) { ?>
                    <img src="../uploads/<?php echo $row["image"]; ?>" width="150" alt="Item Image">
                <?php } ?>
                <p>Posted by: <?php echo htmlspecialchars($row["fullname"]); ?></p>
                <p><?php echo htmlspecialchars($row["description"]); ?></p>
                <a href="delete-item.php?type=lost&id=<?php echo $row['lost_id']; ?>" 
                    class="action-link action-delete" data-type="lost" data-id="<?php echo $row['lost_id']; ?>">
                    Delete
                </a>
            </div>
            <?php } ?>
        </div>

        <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php } ?>
        </div>
    </div>
    <?php
    exit();
}
?>

<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<h1>Manage Items</h1>

<h2>Lost Items</h2>

<!-- Search box -->
<form method="GET" class="search-form">
    <input
        type="text"
        name="search"
        placeholder="Search items..."
        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    <button type="submit">Search</button>
</form>

<div id="ajax-container">
    <div class="items-grid">
        <?php if ($lost->num_rows === 0) { ?>
            <p class="no-results">No lost items match your search.</p>
        <?php } ?>
        <?php while ($row = $lost->fetch_assoc()) { ?>

        <div class="item-card searchable-card" id="lost-card-<?php echo $row['lost_id']; ?>">

            <h3><?php echo htmlspecialchars($row["title"]); ?></h3>

            <?php if (!empty($row["image"])) { ?>
                <img src="../uploads/<?php echo $row["image"]; ?>" width="150" alt="Item Image">
            <?php } ?>

            <p>Posted by: <?php echo htmlspecialchars($row["fullname"]); ?></p>

            <p><?php echo htmlspecialchars($row["description"]); ?></p>

            <a href="delete-item.php?type=lost&id=<?php echo $row['lost_id']; ?>" 
                class="action-link action-delete" data-type="lost" data-id="<?php echo $row['lost_id']; ?>">
                Delete
            </a>

        </div>

        <?php } ?>

    </div>

    <!-- Pagination Links -->
    <div class="pagination">

    <?php for ($i = 1; $i <= $pages; $i++) { ?>

        <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
            <?php echo $i; ?>
        </a>

    <?php } ?>

    </div>
</div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>

<!-- Universal footer -->
<?php include "../includes/footer.php"; ?>
