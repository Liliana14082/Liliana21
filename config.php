<?php
// 1. Configurações de erro e performance
set_time_limit(300);          // Resolve o erro de "Maximum execution time exceeded"
ini_set('display_errors', 1);  // Força a exibição de erros para debug
error_reporting(E_ALL);

// 2. Parâmetros de ligação à base de dados
$host = "localhost";
$user = "root";
$pass = "";
$db   = "residencial_estancia"; // Nome exato que aparece no teu phpMyAdmin

// 3. Criar a ligação (usando o estilo que já tinhas começado)
$conn = new mysqli($host, $user, $pass, $db);

// 4. Verificar se a ligação funcionou
if ($conn->connect_error) {
    die("Erro de ligação: " . $conn->connect_error);
}

// 5. Definir o charset para evitar problemas com acentos (ex: Restaurante, Estância)
$conn->set_charset("utf8mb4");

// Opcional: Podes descomentar a linha abaixo para testar se a ligação dá OK
// echo "Ligação estabelecida com sucesso!"; 
?>
