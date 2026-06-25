<?php
$page_title = "My Claims";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("
    SELECT
        c.claim_id,
        c.message,
        c.status,
        c.created_at,

        f.title,
        f.image,

        u.fullname

    FROM claims c

    JOIN found_items f
        ON c.found_id = f.found_id

    JOIN users u
        ON f.user_id = u.user_id

    WHERE c.claimant_id = ?

    ORDER BY c.created_at DESC
");

$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();

$claims = $stmt->get_result();

?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <h1>My Claims</h1>

    <div class="items-grid">

        <?php while ($row = $claims->fetch_assoc()) { ?>

        <div class="item-card">

            <h3><?php echo $row["title"]; ?></h3>

            <p>
                <strong>Posted by:</strong>
                <?php echo htmlspecialchars($row["fullname"]); ?>
            </p>

            <?php if (!empty($row["image"])) { ?>
                <img src="uploads/<?php echo $row["image"]; ?>" width="150">
            <?php } ?>

            <p>
                Claim Message:
                <?php echo $row["message"]; ?>
            </p>

            <p >
                Status:
                <span class="status-badge status-<?php echo $row['status']; ?>">
                    <?php echo $row['status']; ?>
                </span>
            </p>

            <p>
                Submitted:
                <?php echo $row["created_at"]; ?>
            </p>

        </div>

        <?php } ?>

    </div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
