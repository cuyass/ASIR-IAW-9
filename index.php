<Doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarea 9</title>
</head>
<body>
    <?php 

    //Variables

    $numero1 = 46;
    $numero2 = 93;
    $nombre = "Mariona";

    echo "Hola mundo, soy " . $nombre . " y este es mi primer proyecto en PHP";

    $suma = $numero1 + $numero2;

    echo "<br>La suma de " . $numero1 . " y " . $numero2 . " es: " . $suma;

    $resta = $numero1 - $numero2;

    echo "<br> La resta de " . $numero1 . " y " . $numero2 . " es: " . $resta;

    $multiplicacion = $numero1 * $numero2;

    echo "<br> La multiplicación de " . $numero1 . " y " . $numero2 . " es: " . $multiplicacion;

    $division = $numero1 / $numero2;

    echo "<br> La división de " . $numero1 . " y " . $numero2 . " es: " . $division;

    //Condicionales

    if ($suma > 100) {
        echo "<br> La suma es mayor que 100";
    } else {
        echo "<br> La suma es menor o igual a 100";
    }

    if ($resta < 0) {
        echo "<br> La resta es negativa";
    } else {
        echo "<br> La resta es positiva o cero";
    }

    //Bucles

    echo "<br> Vamos a mostrar los números del 1 al 10: ";
    for ($i = 1; $i <= 10; $i++) {
        echo "<br>" . $i;
    }

    echo "<br> Y ahora, vamos a ver si son pares o impares: ";
    for ($i = 1; $i <= 10; $i++) {
        if ($i % 2 == 0) {
            echo "<br> El número " . $i . " es par";
        } else {
            echo "<br> El número " . $i . " es impar";
        }
    }

    ?>
</body>
</html>