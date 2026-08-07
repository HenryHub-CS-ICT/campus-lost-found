<?php
$page_title = "My Claims";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

// CLAIM APPROVAL/REJECTION
if (isset($_GET["action"]) && isset($_GET["claim_id"])) {

    $action = $_GET["action"];
    $claim_id = $_GET["claim_id"];

    
    if (in_array($action, ['approved', 'rejected'])) { //prevents accidental or malicious values like: ?action=delete_all; 
    // unlike: if ($action == "approved" || $action == "rejected") which is also valid but less concise (action is taken directly from URL)

        // 1. Update claim status
        $stmt = $conn->prepare("
            UPDATE claims
            SET status = ?
            WHERE claim_id = ?
        ");

        $stmt->bind_param("si", $action, $claim_id);
        $stmt->execute();

        // 2. If approved: Mark found item as claimed
        if ($action == "approved") {

            $stmt2 = $conn->prepare("
                UPDATE found_items f
                JOIN claims c ON f.found_id = c.found_id
                SET f.status = 'claimed'
                WHERE c.claim_id = ?
            ");

            $stmt2->bind_param("i", $claim_id);
            $stmt2->execute();
        }

        if (isset($_GET["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode([
                "status" => "success",
                "message" => "Claim status updated to " . $action,
                "action" => $action,
                "claim_id" => $claim_id
            ]);
            exit();
        }

        header("Location: claims.php");
        exit();
    }
}

// Fetch claims for the logged-in user
$stmt = $conn->prepare("
    SELECT
        c.claim_id,
        c.message,
        c.status,
        c.created_at,

        u.fullname,
        f.title,
        f.image

    FROM claims c

    JOIN users u
        ON c.claimant_id = u.user_id

    JOIN found_items f
        ON c.found_id = f.found_id

    WHERE f.user_id = ?

    ORDER BY c.created_at DESC
");

$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();

$claims = $stmt->get_result();
?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <h1>Claims Received</h1>

    <div id="ajax-container">
        <div class="items-grid">

            <?php while ($row = $claims->fetch_assoc()) { ?>

            <div class="item-card" id="claim-card-<?php echo $row['claim_id']; ?>">

                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
                <?php if (!empty($row["image"])) { ?>
                    <img src="uploads/<?php echo $row["image"]; ?>" width="150" alt="Item Image">
                <?php } ?>

                <p>
                    <strong>Claimant:</strong>
                    <?php echo htmlspecialchars($row["fullname"]); ?>
                </p>

                <p>
                    <strong>Message:</strong>
                    <?php echo htmlspecialchars($row["message"]); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status-badge status-<?php echo $row['status']; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </p>

                <p>
                    <strong>Submitted:</strong>
                    <?php echo htmlspecialchars($row["created_at"]); ?>
                </p>

                <div class="claim-actions">
                <?php if ($row["status"] == "pending") { ?>

                    <a href="claims.php?action=approved&claim_id=<?php echo $row['claim_id']; ?>"
                    class="action-link action-approve" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="approved">
                        Approve
                    </a> 

                    <a href="claims.php?action=rejected&claim_id=<?php echo $row['claim_id']; ?>"
                    class="action-link action-reject" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="rejected">
                        Reject
                    </a>

                <?php } elseif ($row["status"] == "approved") { ?>

                    <a href="claims.php?action=rejected&claim_id=<?php echo $row['claim_id']; ?>"
                    class="action-link action-reject" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="rejected">
                        Reject
                    </a>

                <?php } elseif ($row["status"] == "rejected") { ?>

                    <a href="claims.php?action=approved&claim_id=<?php echo $row['claim_id']; ?>"
                    class="action-link action-approve" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="approved">
                        Approve
                    </a>

                <?php } ?>
                </div>

            </div>

            <?php } ?>

        </div>
    </div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
