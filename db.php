<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "donation_site"
);

if(!$conn){
    die("Database Connection Failed");
}

?>