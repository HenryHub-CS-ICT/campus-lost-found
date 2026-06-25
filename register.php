<?php
$page_title = "Register";
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (fullname, email, password)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("sss", $fullname, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

}
?>


<!-- Universal header -->
<?php include "includes/header.php"; ?>

<div class="auth-container">
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password"
                id="confirm_password" 
                placeholder="Confirm Password"
                required> <!-- ID for JS validation; no name since there is no need to send/store to php via $_POST  -->
        <button type="submit">Register</button>
    </form>
</div>

<div class="auth-links">
    <p>Already have an account? <a href="login.php" class="inline-link">Login here</a></p>
    <br>
    <p>Back to Home: <a href="index.php" class="inline-link">Click here</a>
</div>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner" style="display:none;"></div>

<!-- Password Validation Script Done -->

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>


