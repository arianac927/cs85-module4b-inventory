<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title>show_inventory</title>
    </head>
    <body>
<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=inventory_db", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->query("SELECT * FROM items");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        echo "<p>{$item['item_name']} ({$item['quantity']} units)</p>";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

/*
REFLECTION:
I chose my phone as an item because I always have it on me or near me.
I chose my laptop as an item because I'm literally using it while
creating this assignment. For the next three items, I chose random
items I like that were different to create other categories that
wouldn't be part of 'Electronics'. I recently bought cargo pants and
I really like the style, so that's the main clothing item that came
to mind when I considered adding 'Clothing' as a category. I just
bought Magic: The Gathering cards last night because I enjoy playing
the card game, so I added the deck that I bought. I also recently
played RE Requiem and love the game franchise, so I figured I'd add
this video game as an item as well. This could definitely be used
for literal inventory purposes, specifically for my job. I work at
a movie theater as a manager and one of the departments we work in
is Food & Beverage. I could potentially use this simple list and print
it out to show what we currently have and reference it to create our
weekly order or even for counting purposes to see how much of each
item we've gone through for the week. I'm only thinking of ideas that
relate to me, but I'm sure there are a lot more practical uses for
this method in other areas or personal or work life. Using PDO protects
from SQL injection because of the prepared statements. We can set
specific data types so that if an attacker passes the wrong data type
to overwrite your database, the database itself will correct what was
entered into the correct data type.
*/

?>
    </body>
</html>
