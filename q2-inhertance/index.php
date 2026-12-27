
<?php
declare(strict_types=1);
// Asamoah Kingsley Ofosu 22468576 Question 2

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

//Method to Create two food items
$food1 = new FoodItem(
    "Gino Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milk Can",
    85.00,
    "FD-002",
    "2027-06-30"
);

//Method to Create an electronic item
$electronic = new ElectronicItem(
    "Samsung airconditioner",
    2500.00,
    "EL-001",
    24
);

//Method to Create a smartphone
$phone = new SmartPhone(
    "Iphone 12",
    3500.00,
    "SP-001",
    12,
    256
);

//Method to Print product summaries
echo "PRODUCT SUMMARIES<br>";

echo $food1->getSummary() . "<br>";
echo $food2->getSummary() . "<br>";
echo $electronic->getSummary() . "<br>";
echo $phone->getSummary() . "<br><br>";

//Method to Check expiry dates
$today = "2026-12-27";

echo "EXPIRY CHECK<br>";

var_dump($food1->isExpired($today));
echo " - Gino Rice<br>";

var_dump($food2->isExpired($today));
echo " - Milk Can<br><br>";

//Method to Apply discount to smartphone
echo "PHONE DISCOUNT<br>";

$phone->applyDiscount(10);

echo $phone->getSummary() . "<br><br>";

//Method to Test inheritance
echo "INHERITANCE TEST<br>";

var_dump($phone instanceof Product);

echo "<br>";

echo "Parent class: " . get_parent_class($phone);

echo "<br>";

var_dump(is_subclass_of($phone, "Product"));

echo "<br>";
