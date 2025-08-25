<?php
//check the number is positive or negative

echo "Enter Your Number: ";
$number = (int)readline();

if($number > 0){
    echo $number . "Number is Positive";
}elseif($number < 0){
    echo $number . " Number is Nagitive";
}else{
    echo $number . " The Number is Zero";
}


?>