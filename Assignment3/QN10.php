<!-- Create a simple calculator that performs:

 Addition, Subtraction, Multiplication, Division
 Display the absolute value of the result
 Display result rounded to 2 decimal places
   Given:

    $num1 = 15.567;

    $num2 = 7.234;

  Expected Output:

    Addition: 15.57 + 7.23 = 22.80

    Subtraction: 15.57 - 7.23 = 8.34

    Multiplication: 15.57 × 7.23 = 112.56

    Division: 15.57 ÷ 7.23 = 2.15 -->


    <?php
$num1 = 15.567;
$num2 = 7.234;

$a = round($num1,2);
$b = round($num2,2);

echo "Addition: $a + $b = " . round($a+$b,2) . "<br>";
echo "Subtraction: $a - $b = " . round($a-$b,2) . "<br>";
echo "Multiplication: $a × $b = " . round($a*$b,2) . "<br>";
echo "Division: $a ÷ $b = " . round($a/$b,2) . "<br>";
?>
