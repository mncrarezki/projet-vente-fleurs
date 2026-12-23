<?php
session_start();
require 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['message' => 'Vous devez être connecté.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$nom = $data['nom'];
$prix = $data['prix'];
$image = $data['image'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_name, product_price, product_image) VALUES (?, ?, ?, ?)");
$stmt->execute([$user_id, $nom, $prix, $image]);