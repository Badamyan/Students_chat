<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once "AuthController.php";

$auth = new AuthController();

$action = $_GET['action'] ?? '';

if ($action === "login") {
    $auth->login();
} elseif ($action === "register") {
    $auth->register();
} elseif ($action === "updateProfile") {
    $auth->updateProfile();
} else {
    echo json_encode(["success"=>false,"message"=>"Invalid action"]);
} 