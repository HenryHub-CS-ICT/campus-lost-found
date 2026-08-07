<?php
$page_title = "Found Items";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

if (isset($_GET["delete"])) {

    $found_id = $_GET["delete"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        DELETE FROM found_items
        WHERE found_id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $found_id, $user_id);
    $stmt->execute();

    if (isset($_GET["ajax"])) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "success", "message" => "Item deleted", "id" => $found_id, "type" => "found"]);
        exit();
    }

    header("Location: found-items.php");
    exit();
}

$edit_mode = false;
$edit_item = null;
if (isset($_GET["edit"])) {

    $found_id = $_GET["edit"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        SELECT *
        FROM found_items
        WHERE found_id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $found_id, $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $edit_item = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $category_id = $_POST["category_id"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $date_found = $_POST["date_found"];

    $image = "";

    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
    }

    // UPDATE
    if (isset($_POST["found_id"])) {

        $current_image = $edit_item["image"] ?? "";

        if (!empty($_FILES["image"]["name"])) {

            $image = time() . "_" . basename($_FILES["image"]["name"]);

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                "uploads/" . $image
            );

        } else {
            $image = $current_image;
        }

        $stmt = $conn->prepare("
            UPDATE found_items
            SET category_id = ?,
                title = ?,
                description = ?,
                location = ?,
                date_found = ?,
                image = ?
            WHERE found_id = ? AND user_id = ?
        ");

        $stmt->bind_param(
            "isssssii",
            $category_id,
            $title,
            $description,
            $location,
            $date_found,
            $image,
            $_POST["found_id"],
            $user_id
        );

        $stmt->execute();

        header("Location: found-items.php");
        exit();
    }

    // INSERT
    $stmt = $conn->prepare("
        INSERT INTO found_items
        (user_id, category_id, title, description, location, date_found, image)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisssss",
        $user_id,
        $category_id,
        $title,
        $description,
        $location,
        $date_found,
        $image
    );

    $stmt->execute();
}

$categories = $conn->query("
    SELECT * FROM categories
    ORDER BY category_name
");

?>




<!-- Universal header -->
<?php include "includes/header.php"; ?>

    <!-- Form for reporting found items -->
    <h2>Report Found Item</h2>

    <form method="POST" enctype="multipart/form-data">

    <?php if ($edit_mode) { ?>
        <input type="hidden" name="found_id"
            value="<?php echo $edit_item['found_id']; ?>">
    <?php } ?>

    <input type="text" name="title"
    value="<?php echo $edit_mode ? $edit_item['title'] : ''; ?>"
    placeholder="Item Title" required>

    <textarea name="description" placeholder="Description"><?php
    echo $edit_mode ? $edit_item['description'] : '';
    ?></textarea>

    <input type="text" name="location"
    value="<?php echo $edit_mode ? $edit_item['location'] : ''; ?>"
    placeholder="Where found">

    <input type="date" name="date_found"
    value="<?php echo $edit_mode ? $edit_item['date_found'] : ''; ?>"
    required>

    <select name="category_id" required>
        <option value="">Select Category</option>

        <?php while($category = $categories->fetch_assoc()) { ?>
            <option value="<?php echo $category['category_id']; ?>">
                <?php echo $category['category_name']; ?>
            </option>
        <?php } ?>
    </select>

    <!-- Preview image -->
    <input type="file" id="image" name="image" accept="image/*">
    <br>
    <img id="preview" class="image-preview">
    <br>

    <button type="submit">
        <?php echo $edit_mode ? 'Update Item' : 'Submit'; ?>
    </button>

    </form>

    <!-- List of Found Items -->
    <h2>My Found Items</h2>

    <?php
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        SELECT * FROM found_items
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    echo "<div class='items-grid'>";
    while ($row = $result->fetch_assoc()) {
        echo "<div class='item-card' id='found-card-" . $row["found_id"] . "'>";
        echo "<h3>" . htmlspecialchars($row["title"]) . "</h3>";

        if (!empty($row["image"])) {
            echo "<img src='uploads/" . $row["image"] . "' alt='Item Image'>";
        }

        echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
        echo "<p>Location: " . htmlspecialchars($row["location"]) . "</p>";
        echo "<p>Date: " . htmlspecialchars($row["date_found"]) . "</p>";

        echo "<a href='found-items.php?edit=" . $row["found_id"] . "' class='action-link action-edit'>Edit</a> ";
        echo "<a href='found-items.php?delete=" . $row["found_id"] . "' class='action-link action-delete' data-type='found' data-id='" . $row["found_id"] . "'>Delete</a>";

        echo "</div>";
    }
    echo "</div>";
    ?>

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>






