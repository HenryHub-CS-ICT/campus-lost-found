<?php

include "../config/db.php";

header("Content-Type: text/xml");

echo "<?xml version='1.0' encoding='UTF-8'?>";

?>

<categories>

<?php

$result = $conn->query("
    SELECT *
    FROM categories
    ORDER BY category_name
");

while ($row = $result->fetch_assoc()) {

?>

    <category>
        <id><?php echo $row["category_id"]; ?></id>
        <name><?php echo htmlspecialchars($row["category_name"]); ?></name>
    </category>

<?php } ?>

</categories>