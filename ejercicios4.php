

//5. Bucles WHILE-----------------------------------------------------------------------------------------------------------------------------------------------------------

//21.Mostrar números del 10 al 1.
<?php
$i = 10;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}
?>

//22.Sumar números hasta llegar a 50.

<?php
$numero = 0;
while ($numero <= 50) {
    $numero++;
    echo $numero ." ";
}
?>

//23.Pedir números hasta ingresar uno negativo.

<?php
$numero = 5;
while ($numero < 0) {
    echo "El número es negativo";
    break;
}

while ($numero >= 0) {
    echo "El número es positivo";
    break;
}
?>


//24. Contar números ingresados por el usuario.

<?php
$a = 0;
$b = 2;
while ($a >= 0 && $b >= 0) {
    $suma = $a + $b;
    echo "La suma de " . $a . " y " . $b . " es: " . $suma;
    break;    
}

?>


//25.Mostrar números múltiplos de 4 hasta 100.

<?php
$numero = 1;
while ($numero <= 100) {
    if ($numero % 4 == 0) {
        echo $numero . " ";
    }
    $numero++;
}
?>

