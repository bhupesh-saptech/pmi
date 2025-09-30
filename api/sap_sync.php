<?php
    session_start();
    include('../incld/autoload.php');

    header("Content-Type: application/json");

    $mthd = $_SERVER['REQUEST_METHOD'];
    
    $cntr = new Contr\SAPContr();
    $util = new Model\Util();

    switch ($mthd) {
        case 'GET':
            $rqst = json_decode(json_encode($_GET));
            $query = "select * from obj_type where objty = ?";
            $param = array($rqst->objty);
            $objty = $util->execQuery($query,$param,1);
            $query = "select * from {$objty->table} where objky = ?";
            $param = array($rqst->objky);
            $items  = $util->execQuery($query,$param);
            $resp = new stdClass();
            $resp->methd = "readData";
            $resp->objty = "{$rqst->objty}";
            $resp->items = $items;
            echo json_encode($resp);
            die();
            break;  
        case 'POST':
            $rqst = json_decode(file_get_contents('php://input'));
            call_user_func_array([$cntr, $rqst->methd], array($rqst));
            echo json_encode(["message" => "Data Updated"]);
            die();
            break;
    } 
    

?>