<?php
    $liczba = readline("Podaj liczbę: ");

    if ($liczba === null) {
        echo "Nie podałeś liczby.";
    }
    else if  ($liczba % 2 === 0) {
        echo "Liczba $liczba jest parzysta.";
    } 
    else {
        echo "Liczba $liczba nie jest parzysta.";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    $liczba1 = readline("Podaj pierwszą liczbę: ");
    $liczba2 = readline("Podaj drugą liczbę: ");

    if  ($liczba1 % $liczba2 === 0){
        echo "$liczba1 jest podzielna przez $liczba2";
    } 
    if    ($liczba1 % $liczba2 != 0){
        echo "$liczba1 nie jest podzielna przez $liczba2";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $liczba = readline(" Podaj liczbę: ");

    if ($liczba > 0 && $liczba < 11 ){
        echo "$liczba jest w przedziale od 1 do 10";
    }
    if ($liczba > 16 && $liczba < 22){
        echo "$liczba jest w przedziale od 17 do 21";
    }
    if ($liczba >10 && $liczba < 21){
        echo "$liczba nie jest w żadnym przedziale";
    }
    if ($liczba > 21){
        echo "$liczba nie jest w żadnym przedziale";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $liczba = readline(" Podaj liczbę: ");

    if ($liczba > 0){
        echo "$liczba jest większa od zera";
    }
    if ($liczba < 0){
        echo "$liczba jest mniejsza od zera";
    }
    if ($liczba == 0){
        echo "$liczba jest równe zeru";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $liczba = readline(" Podaj swój wiek: ");

    if ($liczba < 11){
        echo "Jeśli masz $liczba lat jesteś dzieckiem.";
    }
    if ($liczba > 10 && $liczba < 18){
        echo "Jeśli masz $liczba lat jesteś nastolatkiem.";
    }
    if ($liczba > 18){
        echo "Jeśli masz $liczba lat jesteś dorosłym.";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $haslo = readline("Podaj hasło:");
    $dlugosc = strlen($haslo);

    if ($dlugosc < 5){
        echo "Twoje haslo jest bardzo słabe :(";
    }
    else if ($dlugosc > 4 && $dlugosc < 9){
        echo "Twoje haslo jest słabe :|";
    }
    else if ($dlugosc > 8 && $dlugosc < 12){
        echo "Twoje haslo jest silne :)";
    }
    else if ($dlugosc > 11){
        echo "Twoje haslo jest bardzo silne :D";
    }
/////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

?>