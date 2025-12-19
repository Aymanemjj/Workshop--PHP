<?php


require 'config/db.php';
require 'config/queries.php';

function creatContact($conn, $data, $stmt){

    $stmt->execute([
        $data['firstname'],
        $data['lastname'],
        $data['phone'],
        $data['email']
    ]);
}