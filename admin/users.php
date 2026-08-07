<?php
include "../includes/admin-auth.php";

$is_super_admin = ($_SESSION["role"] === "super_admin");

// User management (promote / demote) - restricted to super_admin
if (isset($_GET["action"]) && isset($_GET["id"])) {

    if (!$is_super_admin) {
        if (isset($_GET["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "Only super admin can manage roles."]);
            exit();
        }
        die("Only super admin can manage roles.");
    }

    $user_id = (int) $_GET["id"];
    $action = $_GET["action"];

    // FETCH TARGET USER
    $stmt = $conn->prepare("
        SELECT role
        FROM users
        WHERE user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $target = $stmt->get_result()->fetch_assoc();

    if (!$target) {
        if (isset($_GET["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "User not found"]);
            exit();
        }
        die("User not found");
    }

    $target_user_role = $target["role"];

    // Protect super admin
    if ($target_user_role == "super_admin") {
        if (isset($_GET["ajax"])) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "You cannot modify super admin."]);
            exit();
        }
        die("You cannot modify super admin.");
    }

    // Actions
    $new_role = $target_user_role;
    if ($action == "make_admin") {

        $stmt = $conn->prepare("
            UPDATE users
            SET role = 'admin'
            WHERE user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $new_role = 'admin';

    } elseif ($action == "make_student") {

        $stmt = $conn->prepare("
            UPDATE users
            SET role = 'student'
            WHERE user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $new_role = 'student';
    }

    if (isset($_GET["ajax"])) {
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "User role updated successfully.",
            "user_id" => $user_id,
            "new_role" => $new_role,
            "action" => $action
        ]);
        exit();
    }

    header("Location: users.php");
    exit();
}

$search = $_GET["search"] ?? "";
$term = "%$search%";

//Fetch users matching search
$stmt = $conn->prepare("
    SELECT
        user_id,
        fullname,
        email,
        role
    FROM users
    WHERE fullname LIKE ? OR email LIKE ? OR role LIKE ?
    ORDER BY user_id DESC
");
$stmt->bind_param("sss", $term, $term, $term);
$stmt->execute();
$result = $stmt->get_result();

if (isset($_GET["ajax"])) {
    // Return only table rows & table container for AJAX search
    ?>
    <div id="users-table-container">
    <table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows === 0) { ?>
        <tr><td colspan="5">No matching users found.</td></tr>
    <?php } ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr id="user-row-<?php echo $row['user_id']; ?>">
        <td><?php echo $row["user_id"]; ?></td>
        <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
        <td><?php echo htmlspecialchars($row["email"]); ?></td>
        <td><span class="role-badge role-<?php echo $row['role']; ?>"><?php echo htmlspecialchars($row["role"]); ?></span></td>
        <td>
        <?php if ($row["user_id"] == $_SESSION["user_id"]) { ?>
            <span class="badge-self">Current User</span>
        <?php } elseif (!$is_super_admin) { ?>
            <span class="badge-readonly">View Only</span>
        <?php } elseif ($row["role"] == "student") { ?>
            <a href="users.php?action=make_admin&id=<?php echo $row['user_id']; ?>"
                class="action-link action-promote" data-user-id="<?php echo $row['user_id']; ?>">
                Promote
            </a>
        <?php } else { ?>
            <a href="users.php?action=make_student&id=<?php echo $row['user_id']; ?>"
                class="action-link action-demote" data-user-id="<?php echo $row['user_id']; ?>">
                Demote
            </a>
        <?php } ?>
        </td>
    </tr>
    <?php } ?>
    </tbody>
    </table>
    </div>
    <?php
    exit();
}

?>

<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<div class="page-header-row">
    <h1>Manage Users</h1>
    <?php if (!$is_super_admin) { ?>
        <span class="role-notice">Note: Logged in as Admin (View Only mode for role management)</span>
    <?php } ?>
</div>

<!-- Live search for users -->
<form method="GET" class="search-form">
    <input type="text" name="search"
        placeholder="Search users by name, email, or role..."
        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    <button type="submit">Search</button>
</form>

<div id="users-table-container">
<table class="data-table">
<thead>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows === 0) { ?>
    <tr><td colspan="5">No matching users found.</td></tr>
<?php } ?>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr id="user-row-<?php echo $row['user_id']; ?>">

    <td><?php echo $row["user_id"]; ?></td>

    <td><?php echo htmlspecialchars($row["fullname"]); ?></td>

    <td><?php echo htmlspecialchars($row["email"]); ?></td>

    <td><span class="role-badge role-<?php echo $row['role']; ?>"><?php echo htmlspecialchars($row["role"]); ?></span></td>

    <td>
    <?php if ($row["user_id"] == $_SESSION["user_id"]) { ?>

        <span class="badge-self">Current User</span>

    <?php } elseif (!$is_super_admin) { ?>

        <span class="badge-readonly">View Only</span>

    <?php } elseif ($row["role"] == "student") { ?>

        <a href="users.php?action=make_admin&id=<?php echo $row['user_id']; ?>"
            class="action-link action-promote" data-user-id="<?php echo $row['user_id']; ?>">
            Promote
        </a>

    <?php } else { ?>

        <a href="users.php?action=make_student&id=<?php echo $row['user_id']; ?>"
            class="action-link action-demote" data-user-id="<?php echo $row['user_id']; ?>">
            Demote
        </a>

    <?php } ?>
    </td>

</tr>

<?php } ?>
</tbody>
</table>
</div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>

<!-- Universal footer -->
<?php include "../includes/footer.php"; ?>
