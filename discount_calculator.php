<?php

$original_price = 5000;
$discount_rate = 0.20;

$discount_amount = $original_price * $discount_rate;
$final_price = $original_price - $discount_amount;

echo "元の価格:{$original_price}円<br>";
echo "割引率:".($discount_rate*100)."％<br>";
echo "割引後の価格:{$final_price}<br>";



$number = 4;

if ($number % 2 == 0) {
    echo "{$number}は偶数です";
} else {
    echo "{$number}は奇数です";
}


?>