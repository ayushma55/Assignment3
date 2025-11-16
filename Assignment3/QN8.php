 <!-- Write a program to validate an email address:

 Check if it contains "@" symbol
 Extract the part before @ (username)
 Extract the part after @ (domain)
 Convert email to lowercase for storage
   Test with: `$email = "RAM.Sharma@EXAMPLE.com"; 

   Expected Output: 

    Original: RAM.Sharma@EXAMPLE.com

    Cleaned: ram.sharma@example.com

    Valid email format

    Username: ram.sharma

    Domain: example.com -->


    <?php
$email = "RAM.Sharma@EXAMPLE.com";

echo "Original: $email<br>";

$email_clean = strtolower(trim($email));
echo "Cleaned: $email_clean<br>";

if(strpos($email_clean, "@") !== false){
    echo "Valid email format<br>";
    list($user, $domain) = explode("@", $email_clean);
    echo "Username: $user<br>";
    echo "Domain: $domain<br>";
}
?>
