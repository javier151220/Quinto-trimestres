//1. Variables y operaciones básicas


//1. Calcular el perímetro de un rectángulo.  //
<?php
$base = 11;
$altura = 5;
$perimetro = 2 * ($base + $altura);
echo "El perímetro del rectángulo es: " . $perimetro;
?>


//2.Calcular el promedio de 4 números.

<?php

$a = 5;
$b = 10;
$c = 12;
$d = 22;

$promedio = ($a + $b + $c + $d) / 4;
echo "El promedio de " . $a . ", " . $b . ", " . $c . " y " . $d . " es: " . $promedio;
?>



//3.Convertir kilómetros a metros.

<?php
$kilometros = 3;
$metros = $kilometros * 1000;

echo $kilometros . " kilómetros equivalen a " . $metros . " metros.";
?>



//4.Calcular el IVA (19%) de un producto.
<?php

$precio = 100000;
$iva = $precio * 0.19;
$total = $precio + $iva;
echo "Precio del producto: $" . $precio ;
echo "IVA (19%): $" . $iva ;
echo "Precio total: $" . $total;
?>



//5.Elevar un número a la cuarta potencia.
<?php
$numero = 2;
$potencia = $numero ** 4;
echo "El numero ".$numero.",". "elevado a la cuarta potencia es: " . $potencia;
?>