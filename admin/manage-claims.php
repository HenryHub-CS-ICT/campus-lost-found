<?php
include "../includes/admin-auth.php";

// Fetch ALL claims
$stmt = $conn->prepare("
    SELECT
        c.claim_id,
        c.message,
        c.status,
        c.created_at,

        u.fullname AS claimant,
        f.title AS found_item,
        f.image

    FROM claims c

    JOIN users u ON c.claimant_id = u.user_id
    JOIN found_items f ON c.found_id = f.found_id

    ORDER BY c.created_at DESC
");

$stmt->execute();
$claims = $stmt->get_result();

//Handle admin actions (approve / reject)
if (isset($_GET["action"]) && isset($_GET["claim_id"])) {

    $action = $_GET["action"];
    $claim_id = $_GET["claim_id"];

    $allowed = ["approved", "rejected"];

    if (in_array($action, $allowed)) {

        $stmt = $conn->prepare("
            UPDATE claims
            SET status = ?
            WHERE claim_id = ?
        ");

        $stmt->bind_param("si", $action, $claim_id);
        $stmt->execute();

        // If approved -> mark item as claimed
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
        elseif ($action == "rejected") {

            $stmt2 = $conn->prepare("
                UPDATE found_items f
                JOIN claims c ON f.found_id = c.found_id
                SET f.status = 'found'
                WHERE c.claim_id = ?
            ");

            $stmt2->bind_param("i", $claim_id);
            $stmt2->execute();
        }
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

    header("Location: manage-claims.php");
    exit();
}

?>


<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<h1>Manage Claims (Admin)</h1>

<div id="ajax-container">
    <div class="items-grid">

        <?php while ($row = $claims->fetch_assoc()) { ?>

        <div class="item-card" id="claim-card-<?php echo $row['claim_id']; ?>">

            <h3><?php echo htmlspecialchars($row["found_item"]); ?></h3>

            <?php if (!empty($row["image"])) { ?>
                <img src="../uploads/<?php echo $row["image"]; ?>" alt="Claim Image">
            <?php } ?>

            <p>
                <strong>Claimant:</strong>
                <?php echo htmlspecialchars($row["claimant"]); ?>
            </p>

            <p><?php echo htmlspecialchars($row["message"]); ?></p>

            <p>
                <strong>Status:</strong>
                <span class="status-badge status-<?php echo $row["status"]; ?>">
                    <?php echo $row["status"]; ?>
                </span>
            </p>

            <p><?php echo htmlspecialchars($row["created_at"]); ?></p>

            <div class="claim-actions">
            <?php if ($row["status"] == "pending") { ?>

                <a href="manage-claims.php?action=approved&claim_id=<?php echo $row['claim_id']; ?>"
                class="action-link action-approve" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="approved">
                    Approve
                </a>

                <a href="manage-claims.php?action=rejected&claim_id=<?php echo $row['claim_id']; ?>"
                class="action-link action-reject" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="rejected">
                    Reject
                </a>

            <?php } elseif ($row["status"] == "approved") { ?>

                <a href="manage-claims.php?action=rejected&claim_id=<?php echo $row['claim_id']; ?>"
                class="action-link action-reject" data-claim-id="<?php echo $row['claim_id']; ?>" data-action="rejected">
                    Reject
                </a>

            <?php } elseif ($row["status"] == "rejected") { ?>

                <a href="manage-claims.php?action=approved&claim_id=<?php echo $row['claim_id']; ?>"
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
<?php include "../includes/footer.php"; ?>