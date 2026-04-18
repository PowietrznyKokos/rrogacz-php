<?php
/////////////////////////////////////*1\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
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
/////////////////////////////////////*2\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    $liczba1 = readline("Podaj pierwszą liczbę: ");
    $liczba2 = readline("Podaj drugą liczbę: ");

    if  ($liczba1 % $liczba2 === 0){
        echo "$liczba1 jest podzielna przez $liczba2";
    } 
    if    ($liczba1 % $liczba2 != 0){
        echo "$liczba1 nie jest podzielna przez $liczba2";
    }
/////////////////////////////////////*3\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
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
/////////////////////////////////////*4\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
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
/////////////////////////////////////*5\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $liczba = readline(" Podaj swój wiek: ");

    if ($liczba < 11){
        echo "Jeśli masz $liczba lat jesteś dzieckiem.";
    }
    if ($liczba >= 11 && $liczba <= 17){
        echo "Jeśli masz $liczba lat jesteś nastolatkiem.";
    }
    if ($liczba >= 18){
        echo "Jeśli masz $liczba lat jesteś dorosłym.";
    }
/////////////////////////////////////*6\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $haslo = readline("Podaj hasło: ");
    $dlugosc = strlen($haslo);

    if ($dlugosc < 5){
        echo "Twoje haslo jest bardzo słabe :(";
    }
    else if ($dlugosc >= 5 && $dlugosc <= 8){
        echo "Twoje haslo jest słabe :|";
    }
    else if ($dlugosc >= 9 && $dlugosc <= 11){
        echo "Twoje haslo jest silne :)";
    }
    else if ($dlugosc > 11){
        echo "Twoje haslo jest bardzo silne :D";
    }
/////////////////////////////////////*8\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $liczba1 = readline("Podaj pierwszą liczbę: ");
    $liczba2 = readline("Podaj drugą liczbę: ");
    $liczba3 = readline("Podaj trzecią liczbę: ");

    if ($najmniejsza = min($liczba1, $liczba2, $liczba3)){
        echo "Liczba $najmniejsza, jest najmniejsza";
    }

/////////////////////////////////////*9\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    $1 = readline("Podaj pierwszą liczbę: ");
    $2 = readline("Podaj drugą liczbę: ");
    $3 = readline("Podaj trzecią liczbę: ");
    
    if ($1 == $2 || $1 == $3 || $2 == $3){
        echo "Są conajmniej dwie takie same liczby";
    } else {
        echo "Wszystkie liczby są rożne";
    }

?>
