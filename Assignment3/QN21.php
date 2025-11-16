<!-- Create a function `createProfile($name, $role = "student", $status = "active")` that displays user information.

    Test with:

Only name
Name and role
All three parameters -->


<?php
function createProfile($name, $role="student", $status="active"){
    echo "Name: $name, Role: $role, Status: $status<br>";
}

createProfile("Ram");
createProfile("Sita", "teacher");
createProfile("Hari", "admin", "inactive");
?>
