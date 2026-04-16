<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "FriendController.php";

$controller = new FriendController();

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'getFriends':
        $data = $controller->getFriends();
        echo json_encode([
            "success" => true,
            "data" => $data
        ]);
        break;

    case 'getUsers':
        $data = $controller->getUsers();
        echo json_encode([
            "success" => true,
            "data" => $data
        ]);
        break;

    case 'addFriend':
        $result = $controller->addFriend();
        echo json_encode($result);
        break;

    case 'removeFriend':
        $result = $controller->removeFriend();
        echo json_encode($result);
        break;

    default:
        echo json_encode([
            "success" => false,
            "message" => "Invalid action"
        ]);
}