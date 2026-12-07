<?php
// Store student names in an array
$students = array("Rahul", "Anu", "John", "Meera", "Arun");
echo "Original Array:<br>";
print_r($students);
// Sort in ascending order
asort($students);
echo "<br><br>Ascending Order:<br>";
print_r($students);
// Sort in descending order
arsort($students);
echo "<br><br>Descending Order:<br>";
print_r($students);
?>
