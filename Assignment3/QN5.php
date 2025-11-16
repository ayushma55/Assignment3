 <!-- Create a 2D array containing information of 3 students:

Each student has: name, age, faculty. Display all student information.

Expected Output:

`Student 1: Ram, Age: 20, Faculty: BCA

Student 2: Sita, Age: 19, Faculty: BIT

Student 3: Hari, Age: 21, Faculty: BCA` -->


<?php
$students = [
    ["Ram", 20, "BCA"],
    ["Sita", 19, "BIT"],
    ["Hari", 21, "BCA"]
];

for($i = 0; $i < 3; $i++){
    echo "Student " . ($i+1) . ": " . 
         $students[$i][0] . ", Age: " . 
         $students[$i][1] . ", Faculty: " . 
         $students[$i][2] . "<br>";
}
?>
