<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title>show_inventory</title>
    </head>
    <body>
<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=inventory_db", "root", "661966");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->query("SELECT * FROM items");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        echo "<p>{$item['item_name']} ({$item['quantity']} units)</p>";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
    </body>
</html>
