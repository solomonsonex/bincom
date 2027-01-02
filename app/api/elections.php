<?php
    // define type to json 
    header('Content-Type: application/json');
    header('method: GET');
    header('Access-Control-Allow-Origin: *');
    require_once __DIR__ . '/../../core/conn.php';
    require_once __DIR__ . '/../modules/Lists.php';

    $response = [
        'status' => true,
        'data' => [],
        'message' => ''
    ];
    
    $data =  json_decode(file_get_contents('php://input'), true) ?? []; 
    
    $action  = $data['action'] ?? $_GET['action'] ??  null;
    $action = strtolower($action);
    $value = $data['value'] ?? $_GET['value'] ?? null;
    
    if(!$action){
        $response['status'] = false;
        $response['message'] = 'Action is required';
        echo json_encode($response);
        exit;
    }else{
        if($action == 'po_results'){
            $Elections = new Elections($conn);
            $response['data'] = $Elections->getresultsbyPU($value);
            $response['message'] = 'PO Results retrieved'.$value;
            echo json_encode($response);
            exit;
        }
        if($action == 'lga_pu_computed'){
            $Elections = new Elections($conn);
            $response['data'] = $Elections->getPUresults($value);
            $response['message'] = 'PO Results retrieved'.$value;
            echo json_encode($response);
            exit;
        }
        
        else{
            $response['status'] = false;
            echo json_encode($response);
            $response['message'] = 'Invalid action';
            exit;
        }
    }
    
?>