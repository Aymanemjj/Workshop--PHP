<?php


require '../config/db.php';
require '../config/queries.php';



function creatContact($data, $stmt){
    $stmt->execute([
        $data['firstname'],
        $data['lastname'],
        $data['phone'],
        $data['email']
    ]);
}