<?php
// =======================
// SIMPLE PHP FUNCTIONS EXAMPLES
// =======================

// -----------------------
// MATH FUNCTIONS
// -----------------------
echo "<h2>Math Functions</h2>";

// 1. abs() - returns the absolute value
$number = -10;
echo "abs($number) = " . abs($number) . "<br>"; // 10

// 2. round() - rounds a number
$number = 4.6;
echo "round($number) = " . round($number) . "<br>"; // 5

// 3. ceil() - rounds up
$number = 4.2;
echo "ceil($number) = " . ceil($number) . "<br>"; // 5

// 4. floor() - rounds down
$number = 4.8;
echo "floor($number) = " . floor($number) . "<br>"; // 4

// 5. pow() - power of a number
$base = 2;
$exp = 3;
echo "pow($base, $exp) = " . pow($base, $exp) . "<br>"; // 8

// 6. sqrt() - square root
$number = 16;
echo "sqrt($number) = " . sqrt($number) . "<br>"; // 4

// 7. max() / min() - find largest / smallest
echo "max(1, 5, 3) = " . max(1, 5, 3) . "<br>"; // 5
echo "min(1, 5, 3) = " . min(1, 5, 3) . "<br>"; // 1

// 8. rand() - random number
echo "rand(1, 100) = " . rand(1, 100) . "<br>"; // random between 1 and 100

// -----------------------
// STRING FUNCTIONS
// -----------------------
echo "<h2>String Functions</h2>";

// 1. strlen() - get string length
$str = "Hello World";
echo "strlen('$str') = " . strlen($str) . "<br>"; // 11

// 2. strtoupper() - convert to uppercase
echo "strtoupper('$str') = " . strtoupper($str) . "<br>"; // HELLO WORLD

// 3. strtolower() - convert to lowercase
echo "strtolower('$str') = " . strtolower($str) . "<br>"; // hello world

// 4. strpos() - find position of substring
echo "strpos('$str', 'World') = " . strpos($str, "World") . "<br>"; // 6

// 5. str_replace() - replace substring
echo "str_replace('World', 'PHP', '$str') = " . str_replace("World", "PHP", $str) . "<br>"; // Hello PHP

// 6. substr() - get part of a string
echo "substr('$str', 6, 5) = " . substr($str, 6, 5) . "<br>"; // World

// 7. trim() - remove spaces from both ends
$str2 = "   Hello PHP   ";
echo "trim('$str2') = '" . trim($str2) . "'<br>"; // 'Hello PHP'

// 8. explode() - split string into array
$str3 = "apple,banana,orange";
$fruits = explode(",", $str3);
echo "explode(',', '$str3') = ";
print_r($fruits); // Array ( [0] => apple [1] => banana [2] => orange )
echo "<br>";

// 9. implode() - join array into string
$joined = implode(" - ", $fruits);
echo "implode(' - ', fruits) = $joined<br>"; // apple - banana - orange

// 10. strrev() - reverse a string
echo "strrev('$str') = " . strrev($str) . "<br>"; // dlroW olleH

?>