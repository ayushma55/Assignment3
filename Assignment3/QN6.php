 <!-- Create a product inventory array:

$inventory = [

    ["id" => 101, "name" => "Laptop", "price" => 75000, "stock" => 10],

    ["id" => 102, "name" => "Mouse", "price" => 500, "stock" => 50],

    ["id" => 103, "name" => "Keyboard", "price" => 1200, "stock" => 0],

    ["id" => 104, "name" => "Monitor", "price" => 25000, "stock" => 5]

];

Display:

All products in a formatted table
Products that are out of stock (stock = 0)
Products that need reorder (stock < 10)
Total value of inventory (sum of price × stock for all products)
Expected Output:

PRODUCT INVENTORY

ID   | Name      | Price    | Stock

-----|-----------|----------|------

101  | Laptop    | 75000    | 10

102  | Mouse     | 500      | 50

103  | Keyboard  | 1200     | 0

104  | Monitor   | 25000    | 5

OUT OF STOCK:

- Keyboard (ID: 103)

LOW STOCK (Need Reorder):

- Monitor (ID: 104) - Only 5 units left

Total Inventory Value: Rs. 900000 -->


<?php
$inventory = [
    ["id" => 101, "name" => "Laptop", "price" => 75000, "stock" => 10],
    ["id" => 102, "name" => "Mouse", "price" => 500, "stock" => 50],
    ["id" => 103, "name" => "Keyboard", "price" => 1200, "stock" => 0],
    ["id" => 104, "name" => "Monitor", "price" => 25000, "stock" => 5]
];

echo "PRODUCT INVENTORY<br><br>";
echo "ID | Name | Price | Stock<br>";
echo "-------------------------<br>";

$totalValue = 0;

foreach($inventory as $item){
    echo $item['id']." | ".$item['name']." | ".$item['price']." | ".$item['stock']."<br>";
    $totalValue += $item['price'] * $item['stock'];
}

echo "<br>OUT OF STOCK:<br>";
foreach($inventory as $item){
    if($item['stock'] == 0){
        echo "- " . $item['name'] . " (ID: " . $item['id'] . ")<br>";
    }
}

echo "<br>LOW STOCK (Need Reorder):<br>";
foreach($inventory as $item){
    if($item['stock'] < 10){
        echo "- " . $item['name'] . " (ID: " . $item['id'] . ") - Only " . $item['stock'] . " units left<br>";
    }
}

echo "<br>Total Inventory Value: Rs. $totalValue";
?>
