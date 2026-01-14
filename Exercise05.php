<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    //Se genere un número aleatorio entre 0 y 20 y se muestre por pantalla.
    $sumTotal = 0;
    $numGen = [];
    $odd = 0;
    $even = 0;


    do {
        # code...
        $numRandom = rand(0, 20);
        $numGen[] = $numRandom;
        $sumTotal += $numRandom;
        echo $numRandom . ", ";

        if ($numRandom % 2 == 0) {
            # code...
            $even++;
        } else {
            # code...
            $odd++;
        }

        //Se repita la operación hasta que el total de valores sumados sea superior a 100. 

    } while ($sumTotal < 100);
    //Muestra la suma de los valores generados
    echo "<br>";
    echo "The sum total is " . $sumTotal;
    echo "<br>";
    echo "There were " . $even . " numbers";
    echo "<br>";
    echo "There were " . $odd . " numbers";

    //Muestra el total de números pares e impares generados






    ?>

</body>

</html>