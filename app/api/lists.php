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
        if($action == 'states'){
            $lists = new Lists($conn);
            $response['data'] = $lists->getStates();
            $response['message'] = 'States retrieved';
            echo json_encode($response);
            exit;
        }
        else if($action == 'lgas'){
            $lists = new Lists($conn);
            $response['data'] = $lists->getLgas($value);
            $response['message'] = 'LGAs retrieved';
            echo json_encode($response);
            exit;
       }
        else if($action == 'polling_units'){
            $lists = new Lists($conn);
            $response['data'] = $lists->getPollingUnits($value);
            $response['message'] = 'Polling Units retrieved';
            echo json_encode($response);
            exit;
        }
        else if($action == 'wards'){
            $lists = new Lists($conn);
            $response['data'] = $lists->getWards($value);
            $response['message'] = 'Wards retrieved';
            echo json_encode($response);
            exit;
        }
        else if($action == 'party'){
            $lists = new Lists($conn);
            $response['data'] = $lists->getParty();
            $response['message'] = 'Parties retrieved';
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