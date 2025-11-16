<!-- Create a student list manager that:

Adds students to a list
Removes last student
Checks if a student exists
Displays total students
Given:

$students = ["Ram", "Sita", "Hari"];

// Add "Gita" and "Laxman"

// Remove last student

// Check if "Ram" exists

Expected Output:

Initial students: Ram, Sita, Hari

After adding: Ram, Sita, Hari, Gita, Laxman

After removing last: Ram, Sita, Hari, Gita

Total students: 4

Ram is in the list -->


<?php
$students = ["Ram", "Sita", "Hari"];

echo "Initial students: " . implode(", ", $students) . "<br>";

array_push($students, "Gita", "Laxman");
echo "After adding: " . implode(", ", $students) . "<br>";

array_pop($students);
echo "After removing last: " . implode(", ", $students) . "<br>";

echo "Total students: " . count($students) . "<br>";

if(in_array("Ram", $students)){
    echo "Ram is in the list";
}
?>
