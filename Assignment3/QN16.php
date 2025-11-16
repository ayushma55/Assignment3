 <!-- Create a tool that compares prices from different sellers:

Find highest price
Find lowest price
Calculate average price
Sort prices in ascending order
Given:

$prices = [

    "Amazon" => 5000,

    "Flipkart" => 4500,

    "eBay" => 4800,

    "Snapdeal" => 5200

];

Expected Output

PRICE COMPARISON

Amazon: Rs. 5,000

Flipkart: Rs. 4,500

eBay: Rs. 4,800

Snapdeal: Rs. 5,200

Statistics:

Highest Price: Rs. 5,200 (Snapdeal)

Lowest Price: Rs. 4,500 (Flipkart)

Average Price: Rs. 4,875

Savings: Rs. 700 (if you buy from Flipkart)

Sorted by Price (Low to High):

Flipkart: Rs. 4,500

eBay: Rs. 4,800

Amazon: Rs. 5,000

Snapdeal: Rs. 5,200 -->


<?php
$prices = [
    "Amazon" => 5000,
    "Flipkart" => 4500,
    "eBay" => 4800,
    "Snapdeal" => 5200
];

echo "PRICE COMPARISON<br><br>";

foreach($prices as $site => $price){
    echo "$site: Rs. " . number_format($price) . "<br>";
}

$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = array_sum($prices)/count($prices);

$maxSite = array_search($maxPrice, $prices);
$minSite = array_search($minPrice, $prices);

echo "<br>Statistics:<br>";
echo "Highest Price: Rs. $maxPrice ($maxSite)<br>";
echo "Lowest Price: Rs. $minPrice ($minSite)<br>";
echo "Average Price: Rs. $avgPrice<br>";
echo "Savings: Rs. " . ($maxPrice - $minPrice) . " (if you buy from $minSite)<br>";

asort($prices);

echo "<br>Sorted by Price (Low to High):<br>";
foreach($prices as $site => $price){
    echo "$site: Rs. $price<br>";
}
?>
