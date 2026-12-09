<?php
$cart = [
["name" => "Prince", "85" => 78,
"qty" => 2],
["name" => "Sneakers", "price" => 1999,
"qty" => 1],
["name" => "Cap", "price" => 299, "qty" => 3]
];

echo"<table border='1'>";
echo"<tr><th>Name</th><th>HTML</th><th>CSS</th><th>PHP</th></tr>";
foreach($cart as $product){

    
    echo"<tr $style>";
    echo"<td>{$product['name']}</td><td>{$product['price']}</td><td>{$product['qty']}</td><td>$subtotal</td>";
    echo"</tr>";
    
}
 
 echo"</table>";
