//2. Condicionales (if, else, elseif)-----------------------------------------------------------------------------------------------------------------------------------------------------------


//6.Verificar si un número es múltiplo de 2.
<?php
$numero = 15;
if ($numero %2==0){
    echo "Es multiplo de 2 el numero es: " . $numero;
}else{
    echo "no es multiplo de 2 :  ". $numero;
}
?>


7.Determinar si un número es mayor a 100.

<?php
$numero = 100;

if ($numero > 100){
    echo "Es mayor a 100 :". $numero;
}elseif ($numero < 100){
    echo "Es menor a 100 : ". $numero;
}else{
    echo "Es igual a 100 : ". $numero;
}
?>



//8.Validar si una persona puede votar (>=18)   
<?php

$Edad = 20;
if ($Edad >= 18){
    echo "Puedes votar";
}else{
    echo "No puedes botar ";
}
?>





//9.Comparar tres números y mostrar el menor.

<?php

$num1 = 12;
$num2 = 14;
$num3 = 30;
if ($num1 == $num2 && $num2 == $num3) {
    echo "Los números son iguales: " . $num1 . ", " . $num2 . ", " . $num3;
}
elseif ($num1 <= $num2 && $num1 <= $num3) {
    echo "El número menor es: " . $num1;
} 
elseif ($num2 <= $num1 && $num2 <= $num3) {
    echo "El número menor es: " . $num2;
} 
else {
    echo "El número menor es: " . $num3;
}
?>


//10.Verificar si un número es divisible entre 4.


<?php
$numero = 15;
if ($numero % 4 == 0) {
    echo "El número " . $numero . " es divisible entre 4.";
} else {
    echo "El número " . $numero . " no es divisible entre 4.";
}
?>