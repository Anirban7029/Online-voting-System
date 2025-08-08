<?php

$connect = mysqli_connect("localhost","root","","voting")or die("Connection Failed!");

if($connect){
    echo"connected!";
}
else{
    echo"not connected!";
}

?>