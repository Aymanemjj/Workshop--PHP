<?php
require '../config/db.php';



function creatStatment(){
    global $conn;
    $sql = "INSERT INTO contact(firstname, lastname, telephone, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt;
}