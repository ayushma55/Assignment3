<!-- Create a function `celsiusToFahrenheit($celsius)` that converts Celsius to Fahrenheit and returns the result.

Formula: F = (C × 9/5) + 32

Test with: 0°C, 25°C, 100°C -->

<?php
function celsiusToFahrenheit($c){
    return ($c * 9/5) + 32;
}

echo celsiusToFahrenheit(0) . "<br>";
echo celsiusToFahrenheit(25) . "<br>";
echo celsiusToFahrenheit(100) . "<br>";
?>
