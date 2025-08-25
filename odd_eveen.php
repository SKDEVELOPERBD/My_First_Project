<?php
//check the number is even or odd.
echo "Enter Your Number: ";
$number = (int)readline();

if ($number % 2 == 0) {
    echo "$number is Even.";
} else {
    echo "$number is Odd.";
}
?>