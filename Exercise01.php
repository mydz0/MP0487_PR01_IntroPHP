<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    //Declare dos variables numéricas,
    $number1 = 4; //php
    $number2 = 5; //php

    //logic
    $resultSum = $number1 + $number2;
    $resultSub = $number1 - $number2;
    $resultMult = $number1 * $number2;
    $resultDiv = $number1 / $number2;

    //outptut
    echo "The numbers are " . $number1 . " and " . $number2 . "<br>";
    echo "The sum of " . $number1 . " + " . $number2 . " = " . $resultSum . "<br>";
    echo "The sub of " . $number1 . " - " . $number2 . " = " . $resultSub . "<br>";
    echo "The mult of " . $number1 . " * " . $number2 . " = " . $resultMult . "<br>";
    echo "The div of " . $number1 . " / " . $number2 . " = " . $resultDiv . "<br>";


    if ($number1 > $number2) {
        # code...
        echo "the number " . $number1 . " is the greatest number<br>";
    } else if ($number1 < $number2) {
        echo "the number " . $number2 . " is the greatest number<br>";
    } else {
        # code...
        echo "the numbers are equal<br>";
    }


    if ($number1 > 1 && $number2 > 1) {
        # code...
        $resultArea = ($number2 * $number1) / 2;
        echo "The triangle area is " . $resultArea;
    }


    ?>
</body>

</html>