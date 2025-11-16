<!-- Create a function `calculateAverage(...$marks)` that:

Accepts any number of marks
Calculates average
Returns the average rounded to 2 decimal places -->


<?php
function calculateAverage(...$marks){
    return round(array_sum($marks) / count($marks), 2);
}

echo calculateAverage(80, 75, 90, 85);
?>
