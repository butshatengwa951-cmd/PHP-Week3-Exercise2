<?php
// Declare variables
$name = "John";
$age = 25;
$favoriteColor = "blue";
$favoriteHobby = "playing chess";

// Display as formatted paragraph
echo "Hi, I'm $name. I'm $age years old, my favorite color is $favoriteColor, and I love $favoriteHobby.";
?>

<?php
$weight = 70; // in kilograms
$height = 1.75; // in meters

$bmi = $weight / ($height * $height);
$bmiRounded = round($bmi, 1);

// Determine category
if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi < 25) {
    $category = "Normal weight";
} elseif ($bmi < 30) {
    $category = "Overweight";
} else {
    $category = "Obesity";
}

echo "Your BMI is: $bmiRounded ($category).";
?>

<?php
$globalVar = 10; // Global variable

function modifyVariables() {
    global $globalVar; // Bring global into function scope
    $localVar = 5; // This exists ONLY inside the function
    
    echo "Inside function - localVar: $localVar\n";
    echo "Inside function - globalVar before: $globalVar\n";
    
    $globalVar = 20; // Modifying the global
    echo "Inside function - globalVar after: $globalVar\n";
}

echo "Outside - globalVar before function call: $globalVar\n";
modifyVariables();
echo "Outside - globalVar after function call: $globalVar\n";

// echo $localVar; // This would cause an error - undefined
?>

<?php
$floatValue = 19.89;
$intValue = intval($floatValue); // Converts to int - truncates, doesn't round

echo "Original float value: $floatValue\n";
echo "Converted integer value: $intValue\n";
echo "Original type: " . gettype($floatValue) . "\n";
echo "Converted type: " . gettype($intValue) . "\n";

// Alternative casting method:
$intValue2 = (int) $floatValue;
echo "Using (int) cast: $intValue2\n";
?>

<?php
$intVar = 42;
$floatVar = 3.14;
$stringVar = "Hello PHP";
$arrayVar = ["apple", "banana", "orange"];

echo "intVar value: $intVar - Type: " . gettype($intVar) . "\n";
echo "floatVar value: $floatVar - Type: " . gettype($floatVar) . "\n";
echo "stringVar value: $stringVar - Type: " . gettype($stringVar) . "\n";
echo "arrayVar type: " . gettype($arrayVar) . "\n";

// More detailed with var_dump()
echo "\n--- Detailed with var_dump() ---\n";
var_dump($intVar);
var_dump($floatVar);
var_dump($stringVar);
var_dump($arrayVar);
?>