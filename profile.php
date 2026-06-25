<?php
$page_title = "Profile";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];


// Update fullname & email
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);

    // check duplicate email
    $check = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE email = ? AND user_id != ?
    ");

    $check->bind_param("si", $email, $user_id);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        die("Email already in use.");
    }

    $stmt = $conn->prepare("
        UPDATE users
        SET fullname = ?, email = ?
        WHERE user_id = ?
    ");

    $stmt->bind_param("ssi", $fullname, $email, $user_id);
    $stmt->execute();

    $_SESSION["fullname"] = $fullname;

    header("Location: profile.php");
    exit();
}


// Update password
if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST["change_password"])
) {

    $new_password =
        password_hash(
            $_POST["new_password"],
            PASSWORD_DEFAULT
        );

    $stmt = $conn->prepare("
        UPDATE users
        SET password = ?
        WHERE user_id = ?
    ");

    $stmt->bind_param("si", $new_password, $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}


// Fetch user details
$stmt = $conn->prepare("
    SELECT fullname, email
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

?>




<!-- Universal header -->
<?php include "includes/header.php"; ?>


    <h1>My Profile</h1>


    <div class="auth-container">

        <h2>Profile Details</h2>

        <form method="POST">

            <input
                type="text"
                name="fullname"
                value="<?php echo htmlspecialchars($user['fullname']); ?>"
                required>
            <!--
            <input type="text" name="fullname"
                value="<?//php echo $_SESSION['fullname']; ?>" required>
            -->

            <input
                type="email" name="email"
                value="<?php echo htmlspecialchars($user['email']); ?>"
                required> 
            <!-- Add readonly displays if needed later -->

            <button
                type="submit"
                name="update_profile">
                Update Profile
            </button>

        </form>

    </div>


    <div class="auth-container">

        <h2>Change Password</h2>

        <form method="POST">

            <input
                type="password"
                name="new_password"
                placeholder="New Password"
                required>

            <button
                type="submit"
                name="change_password">
                Change Password
            </button>

        </form>

    </div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>


