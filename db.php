<?php
    $host="localhost";
    $user="root";
    $password="";
    $dbname="user_notes_db";

    $connect=new mysqli($host,$user,$password,$dbname);
    if($connect->connect_error){
        die("Connection failed: " . $connect->connect_error);
    }

?>