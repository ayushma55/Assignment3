 <!-- Calculate a person's age from their birthdate:

Calculate exact age in years
Display birthdate in readable format
Display current date
Given:

$birthdate = "2000-05-15";

Expected Output:

Birthdate: May 15, 2000

Current Date: November 03, 2025

Age: 25 years old -->

<?php
$birthdate = "2000-05-15";
$dob = date_create($birthdate);
$today = date_create(date("Y-m-d"));

$age = date_diff($dob, $today)->y;

echo "Birthdate: " . date("F d, Y", strtotime($birthdate)) . "<br>";
echo "Current Date: " . date("F d, Y") . "<br>";
echo "Age: $age years old";
?>
