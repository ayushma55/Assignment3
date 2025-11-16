 <!-- Create an indexed array containing your 5 favorite foods.

Display all foods using a foreach loop
Display them in a numbered list format (1., 2., 3., etc.) -->

<?php
$foods = ["Pizza", "Momo", "Burger", "Chowmein", "Ice Cream"];

echo "Favorite Foods:<br>";
foreach($foods as $food){
    echo $food . "<br>";
}

echo "<br>Numbered List:<br>";
$i = 1;
foreach($foods as $food){
    echo $i . ". " . $food . "<br>";
    $i++;
}
?>
