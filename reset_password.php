<?php
header('Content-Type: text/html; charset=utf-8');
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    echo "<style>
        .message {
            padding: 15px;
            margin: 20px auto;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            font-size: 16px;
            text-align: center;
        }
        .success {
            background-color: #e6ffed;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .error {
            background-color: #ffe6e6;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
    </style>";

    if ($newPassword !== $confirmPassword) {
        echo "<div class='message error'>❌ Les mots de passe ne correspondent pas.</div>";
        exit();
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");

    if ($stmt->execute([$hashedPassword, $email])) {
        echo "<div class='message success'>✅ Mot de passe mis à jour avec succès.</div>";
    } else {
        echo "<div class='message error'>⚠️ Une erreur est survenue lors de la mise à jour du mot de passe.</div>";
    }
}
?>