<?php
// reservas.php — Guarda o pedido de reserva na tabela `reservas`

// ──────────────────────────────────────────────
// CONFIGURAÇÃO DA BASE DE DADOS
// ──────────────────────────────────────────────
$host    = 'localhost';
$db      = 'residencial_estancia';
$user    = 'root';   // alterar se necessário
$pass    = '';       // alterar se necessário
$charset = 'utf8mb4';

$dsn     = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}

// ──────────────────────────────────────────────
// RECOLHA E VALIDAÇÃO DOS DADOS
// ──────────────────────────────────────────────
$nome        = trim($_POST['nome']        ?? '');
$telefone    = trim($_POST['telefone']    ?? '');
$email       = trim($_POST['email']       ?? '');
$data        = trim($_POST['data']        ?? '');
$hora        = trim($_POST['hora']        ?? '');
$pessoas     = intval($_POST['pessoas']   ?? 0);
$observacoes = trim($_POST['observacoes'] ?? '');

if (!$nome || !$telefone || !$email || !$data || !$hora) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos obrigatórios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'E-mail inválido.']);
    exit;
}

// ──────────────────────────────────────────────
// INSERÇÃO NA BASE DE DADOS
// ──────────────────────────────────────────────
try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $stmt = $pdo->prepare("
        INSERT INTO reservas (nome, telefone, email, data_reserva, hora_reserva, pessoas, observacoes)
        VALUES (:nome, :telefone, :email, :data, :hora, :pessoas, :observacoes)
    ");

    $stmt->execute([
        ':nome'        => $nome,
        ':telefone'    => $telefone,
        ':email'       => $email,
        ':data'        => $data,
        ':hora'        => $hora,
        ':pessoas'     => $pessoas,
        ':observacoes' => $observacoes,
    ]);

    $id = $pdo->lastInsertId();

    echo json_encode([
        'sucesso'    => true,
        'mensagem'   => 'Reserva registada com sucesso!',
        'reserva_id' => $id
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Erro ao guardar na base de dados: ' . $e->getMessage()
    ]);
}
?>