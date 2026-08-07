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
        if (isset($_POST["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "Message cannot be empty."]);
            exit();
        }
        echo "Message cannot be empty.";
        exit();
    }

    // Prevent self-claiming //////////////////////////////
    $check_owner = $conn->prepare("
        SELECT user_id
        FROM found_items
        WHERE found_id = ?
    ");

    $check_owner->bind_param("i", $found_id);
    $check_owner->execute();
    $owner = $check_owner->get_result()->fetch_assoc();

    if ($owner["user_id"] == $claimant_id) {
        if (isset($_POST["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "You cannot claim your own item."]);
            exit();
        }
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
        if (isset($_POST["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "You already have an active claim for this item."]);
            exit();
        }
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
        if (isset($_POST["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "This item has already been claimed."]);
            exit();
        }
        die("This item has already been claimed.");
    }

    // Insert claim ///////////////////////////////////////
    $stmt = $conn->prepare("
        INSERT INTO claims (found_id, claimant_id, message)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iis", $found_id, $claimant_id, $message);
    $stmt->execute();

    if (isset($_POST["ajax"])) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "success", "message" => "Claim submitted successfully!", "found_id" => $found_id]);
        exit();
    }

    header("Location: browse-found-items.php");
    exit();
}

$search = $_GET["search"] ?? "";
$term = "%$search%";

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
");

$stmt->bind_param("isii", $user_id, $term, $limit, $offset);
$stmt->execute();

$items = $stmt->get_result();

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

if (isset($_GET["ajax"])) {
    // Return only items grid & pagination for AJAX live search
    ?>
    <div id="ajax-container">
        <div class="items-grid">
            <?php if ($items->num_rows === 0) { ?>
                <p class="no-results">No found items match your search.</p>
            <?php } ?>
            <?php while ($row = $items->fetch_assoc()) { ?>
            <div class="item-card searchable-card" id="item-card-<?php echo $row['found_id']; ?>">
                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
                <p><strong>Posted by:</strong> <?php echo htmlspecialchars($row["fullname"]); ?></p>
                <?php if (!empty($row["image"])) { ?>
                    <img src="uploads/<?php echo $row["image"]; ?>" width="150" alt="Item Image">
                <?php } ?>
                <p><?php echo htmlspecialchars($row["description"]); ?></p>
                <p>Location: <?php echo htmlspecialchars($row["location"]); ?></p>

                <?php if ($row["status"] == "claimed") { ?>
                    <span class="status-badge status-approved">CLAIMED</span>
                <?php } else { ?>
                    <form method="POST" class="claim-form">
                        <input type="hidden" name="found_id" value="<?php echo $row["found_id"]; ?>">
                        <textarea name="message" placeholder="Explain why this item is yours" required></textarea>
                        <small class="counter">0 / 200</small>
                        <button type="submit">Claim This Item</button>
                    </form>
                <?php } ?>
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
<?php include "includes/header.php"; ?>

    <h1>Browse Found Items</h1>
    
    <form method="GET" class="search-form">
        <input type="text" name="search"
            placeholder="Search items..."
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <button type="submit">Search</button>
    </form>
    
    <div id="ajax-container">
        <div class="items-grid">
            <?php if ($items->num_rows === 0) { ?>
                <p class="no-results">No found items match your search.</p>
            <?php } ?>
            <?php while ($row = $items->fetch_assoc()) { ?>

            <div class="item-card searchable-card" id="item-card-<?php echo $row['found_id']; ?>">

                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>

                <p>
                    <strong>Posted by:</strong>
                    <?php echo htmlspecialchars($row["fullname"]); ?>
                </p>

                <?php if (!empty($row["image"])) { ?>
                    <img src="uploads/<?php echo $row["image"]; ?>" width="150" alt="Item Image">
                <?php } ?>

                <p><?php echo htmlspecialchars($row["description"]); ?></p>
                <p>Location: <?php echo htmlspecialchars($row["location"]); ?></p>

                <?php if ($row["status"] == "claimed") { ?>

                    <span class="status-badge status-approved">
                        CLAIMED
                    </span>

                <?php } else { ?>

                    <!-- CLAIM FORM -->
                    <form method="POST" class="claim-form">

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

            <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>

        <?php } ?>

        </div>
    </div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>
 
<!-- Universal footer -->
<?php include "includes/footer.php"; ?>

    