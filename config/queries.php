<?php



function creatContact($conn){
    $sql = "INSERT INTO contact(firstname, lastname, phone, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt;
}