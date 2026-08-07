<?php
$page_title = "Lost Items";
session_start();
include "config/db.php";

if (!isset($_SESSION["user_id"])) { // User cannot access page minus login
    header("Location: login.php");
    exit();
}

if (isset($_GET["delete"])) {

    $lost_id = $_GET["delete"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        DELETE FROM lost_items
        WHERE lost_id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $lost_id, $user_id);
    $stmt->execute();

    if (isset($_GET["ajax"])) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "success", "message" => "Item deleted", "id" => $lost_id, "type" => "lost"]);
        exit();
    }

    header("Location: lost-items.php");
    exit();
}

$edit_mode = false;
$edit_item = null;
if (isset($_GET["edit"])) {

    $lost_id = $_GET["edit"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        SELECT *
        FROM lost_items
        WHERE lost_id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $lost_id, $user_id);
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
    $date_lost = $_POST["date_lost"];
    $image = "";
        if (!empty($_FILES["image"]["name"])) {

            $image = time() . "_" . basename($_FILES["image"]["name"]);

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                "uploads/" . $image
            );
        }

    if (isset($_POST["lost_id"])) {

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
            UPDATE lost_items
            SET category_id = ?,
                title = ?,
                description = ?,
                location = ?,
                date_lost = ?,
                image = ?
            WHERE lost_id = ? AND user_id = ?
        ");

        $stmt->bind_param(
            "isssssii",
            $category_id,
            $title,
            $description,
            $location,
            $date_lost,
            $image,
            $_POST["lost_id"],
            $user_id
        );

        $stmt->execute();

        header("Location: lost-items.php");
        exit();
    }

    $stmt = $conn->prepare("
        INSERT INTO lost_items 
        (user_id, category_id, title, description, location, date_lost, image)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisssss",
        $user_id,
        $category_id,
        $title,
        $description,
        $location,
        $date_lost,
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
    
    <!-- Add Lost Item Form -->

    <h2>Report Lost Item</h2>

    <form method="POST" enctype="multipart/form-data">

        <?php if ($edit_mode) { ?>
            <input type="hidden" name="lost_id"
                value="<?php echo $edit_item['lost_id']; ?>">
        <?php } ?>

        <input  type="text"
                name="title"
                placeholder="Item Title"
                value="<?php echo $edit_mode ? $edit_item['title'] : ''; ?>"
                required>

        <textarea name="description" placeholder="Description"><?php
            echo $edit_mode ? $edit_item['description'] : '';
            ?></textarea>

        <input  type="text"
                name="location"
                placeholder="Where lost"
                value="<?php echo $edit_mode ? $edit_item['location'] : ''; ?>">

        <input  type="date"
                name="date_lost"
                value="<?php echo $edit_mode ? $edit_item['date_lost'] : ''; ?>"
                required>

        <select name="category_id" required>
            <option value="">Select Category</option>
                <?php while($category = $categories->fetch_assoc()) { ?>
                    <option value="<?php echo $category['category_id']; ?>">
                        <?php echo $category['category_name']; ?>
                    </option>
                <?php } ?>
        </select>
        
        <input type="file" id="image" name="image" accept="image/*">
        <br>
        <img id="preview" class="image-preview">
        <br>

        <button type="submit">
            <?php echo $edit_mode ? 'Update Item' : 'Submit'; ?>
        </button>

    </form>

    <!-- List of Lost Items -->

    <h2>My Lost Items</h2>

    <?php
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("
        SELECT * FROM lost_items
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    echo "<div class='items-grid'>";
    while ($row = $result->fetch_assoc()) {
        echo "<div class='item-card' id='lost-card-" . $row["lost_id"] . "'>";
        echo "<h3>" . htmlspecialchars($row["title"]) . "</h3>";
        if (!empty($row["image"])) {
            echo "<img src='uploads/" . $row["image"] . "' alt='Item Image'>";
        }
        echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
        echo "<p>Location: " . htmlspecialchars($row["location"]) . "</p>";
        echo "<p>Date: " . htmlspecialchars($row["date_lost"]) . "</p>";
        echo "<a href='lost-items.php?edit=" . $row["lost_id"] . "' class='action-link action-edit'>Edit</a> ";
        echo "<a href='lost-items.php?delete=" . $row["lost_id"] . "' class='action-link action-delete' data-type='lost' data-id='" . $row["lost_id"] . "'>Delete</a>";
        echo "</div>"; 
    }
    echo "</div>";
    ?>
    

<!-- Universal loading spinner -->
<div id="spinner" class="spinner"></div>

<!-- Universal footer -->
<?php include "includes/footer.php"; ?>
