<?php

echo "laços de repetição";


// for

for ($i = 0; $i <= 10; $i++) {
    echo "Número $i <br>";
}


echo "<br> <br>";

for ($j = 20; $j >= 0; $j--) {
    echo "Número $j diminuindo <br>";
}


// foreach

$frutas = ['maçã', 'uva'];
foreach ($frutas as $fruta) {
    echo "Fruta: $fruta <br>";
}



echo "<br> <br>";

// while

$contador = 1;

while ($contador <= 10) {
    echo "Número $contador <br>";
    $contador++;
}

// do while