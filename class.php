<!-- //website is giving free delivery only if a customer spends at least ₦10,000.
👉 Write a PHP program that checks if the amount spent is greater than or equal to ₦10,000. If yes, display “You qualify for free delivery!”. -->

<!-- 
//You are building a login system.
👉 Write a PHP program that checks if the entered password is "admin123".

If it is correct, display “Login Successful”.

If not, display “Incorrect Password”.
 -->



<!--  
Scenario: An electricity billing system charges customers differently based on units consumed:

0–100 units: ₦20 per unit

101–200 units: ₦25 per unit

Above 200 units: ₦30 per unit


👉 Write a PHP program that takes the units consumed and calculates the total bill using if-elseif-else. -->





<!-- 
//You are building a shopping discount system for an online store.

A customer buys items worth a certain amount.

If the customer spends ₦50,000 or more AND is a registered member, they get a 20% discount.

If the customer spends ₦30,000 or more OR has a coupon code, they get a 10% discount.

Otherwise, no discount is applied.


👉 Write a PHP program that:

1. Accepts the total amount spent, a boolean (true/false) for membership status, and a boolean for coupon code availability.


2. Uses arithmetic operators to calculate the discounted price.


3. Uses logical operators (AND, OR) and comparison operators (>=) inside if-elseif-else statements to determine the discount.


4. Display the final amount to be paid.
 -->


<?php

echo "QUESTION 1: <br>";
$amount = 11000; 

if ($amount >= 10000) {
    echo "You qualify for free delivery!";
} 

echo "<br>";
echo "QUESTION 2: <br>";




$entered_password = "admin";

if ($entered_password == "admin123") {
    echo "Login Successful";
} else {
    echo "Incorrect Password";
}

echo "<br>";
echo "QUESTION 3: <br>";



$power_unit = 210;

if ($power_unit <= 100) {
    $bill = $power_unit * 20;
} elseif ($power_unit <= 200) {
    $bill = $power_unit * 25;
} else {
    $bill = $power_unit * 30;
}

echo "Total Bill: ₦" . $bill;

echo "<br>";


echo "QUESTION 4: <br>";



$total_amount = 52000;
$is_member = true;
$has_coupon = false;

if ($total_amount >= 50000 && $is_member) {
    $discount = 0.2; 
} elseif ($total_amount >= 30000 || $has_coupon) {
    $discount = 0.1;
} else {
    $discount = 0;
}

$final_amount = $total_amount - ($total_amount * $discount);
echo "Final Amount to be Paid: ₦" . $final_amount;
