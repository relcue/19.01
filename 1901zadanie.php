<?php

$price = 1500;
$shipping = 200;
$name = "Автомат АК47"; 

echo "--- Задание 1-4: Товар ---\n";
echo "Название товара: ";
echo $name;
echo "\n";

echo "Стоимость товара: ";
echo $price;
echo " р.\n";

$total_price = $price + $shipping; 

echo "Стоимость товара вместе с доставкой: ";
echo $total_price;
echo " р.\n";
echo "\n";


$salaryVasya = 25000;
$salaryPetya = 30000;

$percentVasya = ($salaryVasya * 20) / 100; 
$nextSalaryVasya = $salaryVasya + $percentVasya; 

$percentPetya = ($salaryPetya * 15) / 100;
$nextSalaryPetya = $salaryPetya + $percentPetya;

echo "--- Задание 5: Зарплаты в следующем году ---\n";
echo "Зарплата Васи: ";
echo $nextSalaryVasya;
echo " р.\n";

echo "Зарплата Пети: ";
echo $nextSalaryPetya;
echo " р.\n";
echo "\n";


$totalStocks = 1000;     
$johnStocks = 100;       
$stolermanStocks = 150;  
$ivanStocks = 235;       

$soldStocks = $johnStocks + $stolermanStocks + $ivanStocks;
$unsoldStocks = $totalStocks - $soldStocks;

$johnPercent = ($johnStocks / $totalStocks) * 100;
$stolermanPercent = ($stolermanStocks / $totalStocks) * 100;
$ivanPercent = ($ivanStocks / $totalStocks) * 100;

echo "--- Задание 6: Акции ---\n";
echo "Процент акций Джона: ";
echo $johnPercent;
echo "%\n";

echo "Процент акций Столермана: ";
echo $stolermanPercent;
echo "%\n";

echo "Процент акций Ивана: ";
echo $ivanPercent;
echo "%\n";

echo "Общее количество проданных акций: ";
echo $soldStocks;
echo "\n";

echo "Общее количество непроданных акций: ";
echo $unsoldStocks;
echo "\n";

?>