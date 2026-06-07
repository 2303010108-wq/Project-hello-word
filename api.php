<?php
header('Content-Type: application/json');

$data = [
    "message" => "Hello World dari Backend PHP!"
];

echo json_encode($data);
?>