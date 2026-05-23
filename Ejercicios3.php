4. Bucles FOR-----------------------------------------------------------------------------------------------------------------------------------------------------------

//16.Mostrar números del 5 al 50 de 5 en 5.

<?php
for ($i = 5; $i <= 50; $i += 5) {
    echo $i . " ";
}   
?>


//17.Generar tabla de multiplicar del 5.

<?php
for ($i = 1; $i <= 10; $i++) {
    echo "5 x " . $i . " = " . (5 * $i);}
?> 


//18.Sumar los números pares del 1 al 50.
<?php
$suma = 0;
for ($i=1 ; $i<=50 ; $i++){
    if ($i % 2 == 0){
        $suma += $i;
    }
}  echo "La suma de los números pares del 1 al 50 es: " . $suma; 

?>



//19.Mostrar los cuadrados de los números del 1 al 10.


<?php
for ($i = 1; $i <= 10; $i++) {
    echo $i . "^2 = ".($i * $i)."," ;
}
?>



//20.Contar cuántos números son múltiplos de 3 entre 1 y 100.

<?php
$contador = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0) {
        $contador++;
    }
}
echo "Hay " . $contador . " números múltiplos de 3 entre 1 y 100.";
?>