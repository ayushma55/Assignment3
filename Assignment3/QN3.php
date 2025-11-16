 <!-- Create an associative array for your student profile with the following keys:

name, roll_number, faculty, semester, email

Display the information in a formatted way.

Expected Output:

STUDENT PROFILE

Name: Ram Sharma

Roll Number: 25

Faculty: BCA

Semester: 3

Email: ram.sharma@example.com` -->


<?php
$student = [
    "name" => "Ram Sharma",
    "roll_number" => 25,
    "faculty" => "BCA",
    "semester" => 3,
    "email" => "ram.sharma@example.com"
];

echo "STUDENT PROFILE<br><br>";
echo "Name: " . $student['name'] . "<br>";
echo "Roll Number: " . $student['roll_number'] . "<br>";
echo "Faculty: " . $student['faculty'] . "<br>";
echo "Semester: " . $student['semester'] . "<br>";
echo "Email: " . $student['email'] . "<br>";
?>
