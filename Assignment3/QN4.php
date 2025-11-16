<!-- . Create an associative array with subject names as keys and marks as values:

`$marks = [

      "Internet Technology" => 85,

      "Data Structure" => 78,

      "Database" => 92,

      "Java Programming" => 88

];

Calculate and display:

    - Each subject with marks

    - Total marks

    - Average marks

    - Percentage (assume each subject is out of 100)

    - Grade based on percentage:

      - A: 80% and above

      - B: 60% - 79%

      - C: 40% - 59%

      - F: Below 40%

Expected Output:

MARK SHEET

Internet Technology: 85

Data Structure: 78

Database: 92

Java Programming: 88

----------------------

Total Marks: 343

Average: 85.75

Percentage: 85.75%

Grade: A -->


<?php
$marks = [
    "Internet Technology" => 85,
    "Data Structure" => 78,
    "Database" => 92,
    "Java Programming" => 88
];

echo "MARK SHEET<br><br>";

$total = 0;
foreach($marks as $subject => $mark){
    echo "$subject: $mark <br>";
    $total += $mark;
}

$avg = $total / count($marks);
$percentage = $avg;

echo "----------------------<br>";
echo "Total Marks: $total <br>";
echo "Average: $avg <br>";
echo "Percentage: $percentage% <br>";

if($percentage >= 80) $grade = "A";
elseif($percentage >= 60) $grade = "B";
elseif($percentage >= 40) $grade = "C";
else $grade = "F";

echo "Grade: $grade";
?>
