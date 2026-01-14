<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     $odd = 0;
        for ($i = 0; $i <= 20; $i++) {
           if ($i %2== 1) {
               echo $i . ", ";
           }
        }
    ?>
</body>
</html>