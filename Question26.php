<?php
function calculateDiscount($price, $discount){
    return $price - ($price * $discount / 100);
}
echo"10% price: ".calculateDiscount(1000, 10)."<br>";
echo"15% Discount: " .calculateDiscount(1000, 15)."<br>";
echo"20% Discount: " .calculateDiscount(1000, 20)."<br>";