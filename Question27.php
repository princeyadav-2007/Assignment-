<?php
echo"<h1>Marks Table</h1>";

$Markss = ["Prince"=>86, "Rahul"=>76, "Chandan"=>90, "Himanshu"=>80];
echo "<table border='1'><tr><th>Student name</th><th>Marks</th></tr>";
$total = 0;
foreach ($Markss as $name=>$mark) {
echo "<tr><td>$name</td><td>$mark</td></tr>";
$total += $mark;
}
echo "<tr><td><strong>Total</strong></td><td><strong>$total</strong></td></tr></table>";
 