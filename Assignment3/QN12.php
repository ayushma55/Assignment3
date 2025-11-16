<!-- Create an OTP (One Time Password) generator:

Generate a 6-digit OTP
Generate 4 random OTPs
Display all OTPs    
   Expected Output:

    OTP Generator

    OTP 1: 482759

    OTP 2: 937264

    OTP 3: 156829

    OTP 4: 729481 -->

    <?php
echo "OTP Generator<br><br>";

for($i = 1; $i <= 4; $i++){
    echo "OTP $i: " . rand(100000,999999) . "<br>";
}
?>
