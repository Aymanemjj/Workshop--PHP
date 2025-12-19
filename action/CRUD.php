<?php

require '../function/creat.php';
require '../function/read.php';
require '../function/update.php';
require '../function/delete.php';


switch ($_POST['submit']) {
    case 'creat':
        creatContact($data = gatherdata(),$stmt= creatStatment($conn));
        header("Location: ../index.php");
        break;

    default:
        # code...
        break;
};



function gatherData()
{
    
    $data = [
        'firstname' => $_POST['firstname'],
        'lastname' => $_POST['lastname'],
        'phone' => $_POST['phone'],
        'email' => $_POST['email']
    ];
    return $data;
};
