<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "concept_academy"
);

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}

?>