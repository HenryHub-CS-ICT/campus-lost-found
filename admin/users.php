<?php
include "../includes/admin-auth.php";


if ($_SESSION["role"] != "super_admin") {
    die("Only super admin can manage roles.");
}


// User management (promote / demote)
if (isset($_GET["action"]) && isset($_GET["id"])) {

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
        die("User not found");
    }

    $target_user_role = $target["role"];

    // Protect super admin
    if ($target_user_role == "super_admin") {
        die("You cannot modify super admin.");
    }

    // Actions
    if ($action == "make_admin") {

        $stmt = $conn->prepare("
            UPDATE users
            SET role = 'admin'
            WHERE user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

    } elseif ($action == "make_student") {

        $stmt = $conn->prepare("
            UPDATE users
            SET role = 'student'
            WHERE user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }

    header("Location: users.php");
    exit();
}



//Fetch all users
$result = $conn->query("
    SELECT
        user_id,
        fullname,
        email,
        role
    FROM users
    ORDER BY user_id DESC
");

?>


<!-- Universal header -->
<?php include "../includes/header.php"; ?>

<h1>Manage Users</h1>

<table>

<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>

    <td><?php echo $row["user_id"]; ?></td>

    <td><?php echo htmlspecialchars($row["fullname"]); ?></td>

    <td><?php echo htmlspecialchars($row["email"]); ?></td>

    <td><?php echo $row["role"]; ?></td>

    <td> <!-- Promotion / demotion action -->
    <?php if ($row["user_id"] == $_SESSION["user_id"]) { ?>

        <span>Current User</span>

    <?php } elseif ($row["role"] == "student") { ?>

        <a href="users.php?action=make_admin&id=<?php echo $row['user_id']; ?>"
            class="action-link action-promote">
            Promote
        </a>

    <?php } else { ?>

        <a href="users.php?action=make_student&id=<?php echo $row['user_id']; ?>"
            class="action-link action-demote">
            Demote
        </a>

    <?php } ?>
    </td>

</tr>

<?php } ?>

</table>


<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "../includes/footer.php"; ?>
