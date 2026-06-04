<?php

// 1
$numbers1 = [5, 10, 15, 20];
$sum = 0;

foreach ($numbers1 as $num) {
    $sum = $sum + $num;
}
echo "1. Сумма элементов: " . $sum . "\n";


// 2
$numbers2 = [3, 8, 2, 10, 5, 1];
$max = $numbers2[0];

foreach ($numbers2 as $num) {
    if ($num > $max) {
        $max = $num;
    }
}
echo "2. Максимальный элемент: " . $max . "\n";


// 3
$numbers3 = [1, 2, 3, 4, 5, 6, 7, 8];
$evenCount = 0;

foreach ($numbers3 as $num) {
    if ($num % 2 == 0) {
        $evenCount = $evenCount + 1;
    }
}
echo "3. Количество чётных чисел: " . $evenCount . "\n";


// 4
$numbers4 = [10, 20, 30, 40];
$sum4 = 0;

foreach ($numbers4 as $num) {
    $sum4 = $sum4 + $num;
}
$count4 = count($numbers4);
$average4 = $sum4 / $count4;

echo "4. Среднее арифметическое: " . $average4 . "\n";


// 5
$numbers5 = [10, -5, 3, -2, 0, -8];

for ($i = 0; $i < count($numbers5); $i++) {
    if ($numbers5[$i] < 0) {
        $numbers5[$i] = 0;
    }
}
echo "5. Массив после замены: " . implode(", ", $numbers5) . "\n";


// 6
$numbers6 = [1, 2, 3, 4, 5];
echo "6. Массив в обратном порядке: ";

for ($i = count($numbers6) - 1; $i >= 0; $i--) {
    echo $numbers6[$i];
    if ($i > 0) {
        echo ", ";
    }
}
echo "\n";


// 7
$numbers7 = [10, 20, 30, 40, 50];
$x = 30;
$index = -1;

for ($i = 0; $i < count($numbers7); $i++) {
    if ($numbers7[$i] == $x) {
        $index = $i;
        break;
    }
}

if ($index != -1) {
    echo "7. Число " . $x . " найдено по индексу: " . $index . "\n";
} else {
    echo "7. Число " . $x . " не найдено\n";
}


// 8
$numbers8 = [1, 5, 10, 15, 20];
$sum8 = 0;

foreach ($numbers8 as $num) {
    $sum8 = $sum8 + $num;
}
$average8 = $sum8 / count($numbers8);

$countGreater = 0;
foreach ($numbers8 as $num) {
    if ($num > $average8) {
        $countGreater = $countGreater + 1;
    }
}
echo "8. Среднее: " . $average8 . ", Количество элементов > среднего: " . $countGreater . "\n";


// 9
$strings9 = ["apple", "banana", "kiwi", "strawberry", "pear"];
echo "9. Строки длиннее 5 символов: ";

$filteredStrings = [];

foreach ($strings9 as $str) {
    if (strlen($str) > 5) {
        $filteredStrings[] = $str;
    }
}
echo implode(", ", $filteredStrings) . "\n";


// 10
echo "10. Таблица умножения:\n";

for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        $result = $i * $j;
        
        if ($result < 10) {
            echo "   " . $result;
        } elseif ($result < 100) {
            echo "  " . $result;
        } else {
            echo " " . $result;
        }
    }
    echo "\n";
}