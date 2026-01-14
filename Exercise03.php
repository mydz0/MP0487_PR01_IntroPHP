<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    //Declarar dos variables superiores a 10
    $number1 = 12; //php
    $number2 = 15; //php
    $i = $number2;
    $c = $number1;

    //Mostrar progresión numerica pares con bucle for
    for ($x = 0; $x <= $number1; $x += 2) {
        # code...
        echo $x . ", ";
    }

    echo "<br>";

    while ($number2 >= 0) {
        # code...
        echo $number2 . ", ";
        $number2--;
    }

    echo "<br>";

    do {
        # code...
        echo $number1 . ", ";
        $number1++;
    } while ($number1 <= $i);

    echo "<br>";

    do {
        # code...
        echo $c . ", ";
    } while ($c >= $i);

    ?>
</body>

</html>