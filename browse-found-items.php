<?php
$page_title = "Browse Found Items";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Pagination setup 
$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

// CLAIM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["found_id"])) {

    $found_id = $_POST["found_id"];
    $claimant_id = $_SESSION["user_id"];
    //$message = $_POST["message"];
    $message = trim($_POST["message"]);

    
    // Prevent empty message claims ///////////////////////
    if (empty($message)) {
        echo "Message cannot be empty.";
        exit();
    }

    // Prevent self-claiming //////////////////////////////
    // No longer useful as end-user only sees others' posts.
    $check_owner = $conn->prepare("
        SELECT user_id
        FROM found_items
        WHERE found_id = ?
    ");

    $check_owner->bind_param("i", $found_id);
    $check_owner->execute();
    $owner = $check_owner->get_result()->fetch_assoc();

    if ($owner["user_id"] == $claimant_id) {
        echo "You cannot claim your own item.";
        exit();
    }

    // Check duplicate claims /////////////////////////////
    $check = $conn->prepare("
        SELECT claim_id
        FROM claims
        WHERE found_id = ?
        AND claimant_id = ?
        AND status IN('pending', 'approved')
    ");

    $check->bind_param("ii", $found_id, $claimant_id);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "You already have an active claim for this item.";
        exit();
    }

    // Block new claims on already claimed items //////////
    $checkItem = $conn->prepare("
        SELECT status
        FROM found_items
        WHERE found_id = ?
    ");

    $checkItem->bind_param("i", $found_id);
    $checkItem->execute();

    $item = $checkItem->get_result()->fetch_assoc();

    if ($item["status"] == "claimed") {
        die("This item has already been claimed.");
    }

    // Insert claim ///////////////////////////////////////
    $stmt = $conn->prepare("
        INSERT INTO claims (found_id, claimant_id, message)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iis", $found_id, $claimant_id, $message);
    $stmt->execute();

    header("Location: browse-found-items.php");
    exit();
}

$search = $_GET["search"] ?? "";
$term = "%$search%";
// Fetch found items excluding those posted by the logged-in user
$stmt = $conn->prepare("
    SELECT
        f.*,
        u.fullname

    FROM found_items f

    JOIN users u
        ON f.user_id = u.user_id

    WHERE f.user_id != ?
    AND f.title LIKE ?

    ORDER BY f.created_at DESC
    LIMIT ? OFFSET ?
"); //Limit and offset for pagination

$stmt->bind_param("isii", $user_id, $term, $limit, $offset); //Notice limit and offset parameters also, for pagination.
$stmt->execute();

$items = $stmt->get_result();    

/*
$items = $conn->query("
    SELECT * FROM found_items
    ORDER BY created_at DESC
");
*/

// Get total count of items for pagination, considering search.
$count = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM found_items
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

    <h1>Browse Found Items</h1>
    
    <!-- Live search item -->
    <form method="GET">
        <input type="text" name="search"
            placeholder="Search items..."
            value="<?php echo $_GET['search'] ?? ''; ?>">
        <button type="submit">Search</button>
    </form>
    
    <!-- <div id="results"></div> -->

    <!-- Display found items -->

    <div class="items-grid">

        <?php while ($row = $items->fetch_assoc()) { ?>

        <div class="item-card searchable-card">

            <h3><?php echo $row["title"]; ?></h3>

            <p>
                <strong>Posted by:</strong>
                <?php echo htmlspecialchars($row["fullname"]); ?>
            </p>

            <?php if (!empty($row["image"])) { ?>
                <img src="uploads/<?php echo $row["image"]; ?>" width="150">
            <?php } ?>

            <p><?php echo $row["description"]; ?></p>
            <p>Location: <?php echo $row["location"]; ?></p>

            <?php if ($row["status"] == "claimed") { ?>

                <span class="status-badge status-approved">
                    CLAIMED
                </span>

            <?php } else { ?>

                <!-- CLAIM FORM -->
                <form method="POST">

                    <input type="hidden" name="found_id"
                        value="<?php echo $row["found_id"]; ?>">

                    <textarea name="message"
                            placeholder="Explain why this item is yours"
                            required></textarea>
                    <small class="counter">0 / 200</small>
                    
                    <button type="submit">Claim This Item</button>

                </form> 

            <?php } ?>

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

    