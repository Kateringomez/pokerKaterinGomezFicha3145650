<?php

function repartircartas(){
  $palos = array(
    "corazones",
    "picas",
    "treboles",
    "diamantes"
);
$valores = array(
    "As",
    "2",
    "3",
    "4",
    "5",
    "6",
    "7",
    "8",
    "9",
    "10",
    "J",
    "Q",
    "K"
);

$mazo = array();

foreach ($palos as $palo) {
  foreach ($valores as $valor) {
    $carta = $valor . " de " . $palo;
    $mazo[] = $carta;
  }
}
shuffle($mazo);
$mano = array();
for ($i = 0; $i < 5; $i++) {
    $mano[] = $mazo[$i];
}
return $mano;
 
}
   
function mostrarcartas($cartas){
    echo "tus cartas son:\n";
    for ($i = 0; $i < count($cartas); $i++) {
        echo $cartas[$i] . "\n";
    }
}
function evaluarMano($cartas) {
    $valores = array();

    for ($i = 0; $i < count($cartas); $i++) {
        $partes = explode(" de ", $cartas[$i]);
        $valores[] = $partes[0];
    }

    $conteo = array();

    for ($i = 0; $i < count($valores); $i++) {
        $valor = $valores[$i];
        if (isset($conteo[$valor])) {
            $conteo[$valor] = $conteo[$valor] + 1;
        } else {
            $conteo[$valor] = 1;
        }
    }

    $pareja = false;
    $trio = false;

    foreach ($conteo as $valor => $cantidad) {
        if ($cantidad == 4) {
            echo "Tienes un Poker\n";
            return;
        }
        if ($cantidad == 3) {
            $trio = true;
        }
        if ($cantidad == 2) {
            $pareja = true;
        }
    }

    if ($trio == true && $pareja == true) {
        echo "Tienes un Full House\n";
    } else if ($trio == true) {
        echo "Tienes un Trio\n";
    } else if ($pareja == true) {
        echo "Tienes una Pareja\n";
    } else {
        echo "No tienes ninguna combinacion\n";
    }
}

$cartas = repartirCartas();
mostrarCartas($cartas);
evaluarMano($cartas);
