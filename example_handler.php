<?php
// URL: example.php?name=John&age=30
//http://localhost/conditions/exmple_handler.php?name=David+Palma
$name = $_GET['name'];
$age = $_GET['age'];
echo "Hello, $name! You are $age years old.";
?>