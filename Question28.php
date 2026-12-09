<?php

$text = "Hello Prince Welcome to PHP";

echo "Original: " . $text . "<br>";
echo "Uppercase: " . strtoupper($text) . "<br>";
echo "Replace: " . str_replace("Prince", "Student", $text) . "<br>";
echo "Substring: " . substr($text, 0, 5) . "<br>";
echo "Length: " . strlen($text);

?>