<?php
    //Zadanie1
    $a = 10; $b = 2;
    if ($b != 0) {
        echo "x = " . ($a / $b) . "<br>";
    } else {
        echo "Nie można dzielić przez 0<br>";
    }

    //Zadanie2
    $a = 10; $b = 2; $c = 6; $d = 3;
    if ($b != 0 && $d != 0) {
        echo "x = " . ($a / $b + $c / $d) . "<br>";
    } else {
        echo "Nie można dzielić przez 0<br>";
    }

    //Zadanie3
    $a = 5; $b = 6;
    if (($b - 4) != 0) {
        echo "x = " . (($a + 6) / ($b - 4)) . "<br>";
    } else {
        echo "Nie można dzielić przez 0<br>";
    }

    //Zadanie4
    $n = 7;
    echo ($n % 2 == 0 ? "Liczba parzysta" : "Liczba nieparzysta") . "<br>";

    //Zadanie5
    $a = 10; $b = 2;
    if ($b != 0 && $a % $b == 0) {
        echo "Podzielna<br>";
    } else {
        echo "Niepodzielna<br>";
    }

    //Zadanie6
    $x = -3;
    if ($x > 0) echo "Dodatnia<br>";
    elseif ($x < 0) echo "Ujemna<br>";
    else echo "Zero<br>";

    //Zadanie7
    $a = 3; $b = 7; $c = 5;
    echo max($a, $b, $c) . "<br>";

    //Zadanie8
    $arr = [3, 1, 2];
    sort($arr);
    echo implode(", ", $arr) . "<br>";

    //Zadanie9
    $data_urodzenia = "2000-05-10";
    $dzis = date("Y-m-d");
    $wiek = date_diff(date_create($data_urodzenia), date_create($dzis))->y;
    echo ($wiek >= 18 ? "Pełnoletni" : "Niepełnoletni") . "<br>";

    //Zadanie10
    $znak = "A";
    if (ctype_upper($znak)) echo "Duża litera<br>";
    elseif (ctype_lower($znak)) echo "Mała litera<br>";
    elseif (ctype_digit($znak)) echo "Cyfra<br>";
    else echo "Inny znak<br>";

    //Zadanie11
    $num = 121;
    $str = (string)$num;
    echo ($str == strrev($str) ? "Palindrom" : "Nie palindrom") . "<br>";

    //Zadanie12
    $num = 22;
    $digits = str_split($num);
    $allEven = true;
    foreach ($digits as $d) {
        if ($d % 2 != 0) $allEven = false;
    }
    $sum = array_sum($digits);
    echo ($allEven || $sum == 4 ? "Warunek spełniony" : "Warunek niespełniony") . "<br>";

    //Zadanie13
    $pkt = 85;
    if ($pkt <= 29) echo "Niedostateczna";
    elseif ($pkt <= 59) echo "Dopuszczająca";
    elseif ($pkt <= 74) echo "Dostateczna";
    elseif ($pkt <= 89) echo "Dobra";
    elseif ($pkt <= 99) echo "Bardzo dobra";
    elseif ($pkt == 100) echo "Celująca";
?>