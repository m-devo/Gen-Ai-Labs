<?php
require "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$hf_token   = $_ENV['HF_TOKEN'];
$gmail_user = $_ENV['GMAIL_USER'];
$gmail_pass = $_ENV['GMAIL_PASS'];
set_time_limit(0);

echo "AI Agent Started...\n";

while (true) {
    echo "Processing: " . date("Y-m-d H:i:s") . "\n";
    
    $content = getAiGuidance($hf_token);
    
    if ($content && !str_starts_with($content, "Error")) {
        echo "Sending Email...\n";
        sendEmail($gmail_user, $gmail_pass, $content);
    } else {
        echo "Log: " . $content . "\n";
    }

    echo "Waiting 5 minutes...\n";
    sleep(300);
}

function getAiGuidance($token) {
    $url = "https://router.huggingface.co/v1/chat/completions";

    $payload = [
        "model" => "Qwen/Qwen2.5-7B-Instruct",
        "messages" => [
            [
                "role" => "system",
                "content" => "You are a professional mentor. 
                    Give a short, unique coding advice. Never repeat the same advice."
            ],
            [
                "role" => "user",
                "content" => "Give me a unique advice for this moment: " . date('H:i:s')
            ]
        ],
        "max_tokens" => 80,
        "temperature" => 0.9,
        "top_p" => 0.9,
        "seed" => rand(1, 1000000) 
    ];


    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . trim($token),
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($http_code !== 200) {
        return "Error ($http_code): " . ($data["error"]["message"] ?? $response);
    }

    return $data["choices"][0]["message"]["content"] ?? "No text";
}

function sendEmail($user, $pass, $content) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = $user;
        $mail->Password   = $pass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = "UTF-8";

        $mail->setFrom($user, "AI Agent");
        $mail->addAddress($user);

        $mail->isHTML(true);
        $mail->Subject = "AI Developer Insight";
        $mail->Body    = "<strong>Advice:</strong><br>" . nl2br(htmlspecialchars($content));

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}