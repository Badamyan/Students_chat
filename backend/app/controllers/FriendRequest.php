<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit();

require_once "FriendRequestController.php";

$c = new FriendRequestController();

$action = $_GET['action'] ?? '';

switch ($action) {
    case "send":
        $c->send();
        break;

    case "get":
        $c->get();
        break;

    case "accept":
        $c->accept();
        break;

    case "reject":
        $c->reject();
        break;
}