<?php
$page_title = "Login";
session_start();
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("
        SELECT * FROM users WHERE email = ?
    ");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["fullname"] = $user["fullname"];
        $_SESSION["role"] = $user["role"];

        /*
        var_dump($_SESSION);
        exit();
        */
        // redirect (temporarily unreachable)


        if (in_array($_SESSION["role"], ["admin", "super_admin"])) {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <?php
    if(isset($error)){
        echo "<p>$error</p>";
    }
    ?>

    <div class="auth-container">

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

    </div>

    <div class="auth-links">
    
        <p>Don't have an account? <a href="register.php" class="inline-link">Register here</a></p>
        <br>
        <p>Back to Home: <a href="index.php" class="inline-link">Click here</a>
    
    </div>

    <br>
    <br>
    <br>
    
<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
