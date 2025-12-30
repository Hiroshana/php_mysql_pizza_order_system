<?php 
   // connect to database
    $conn = mysqli_connect("localhost","root","","pizza_ordering_system");

    // check connection
    if(!$conn){
        echo 'Connection error: ' . mysqli_connect_error();
    }
?>