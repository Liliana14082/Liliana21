<?php
include 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) die('ID inválido');

$stmt = $conn->prepare("SELECT * FROM reservas WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) die('Reserva não encontrada');
?>
<!DOCTYPE html>
<html>
<head>
    <title>✅ Reserva Confirmada</title>
    <meta charset="utf-8">
    <style>body{font-family:Arial;background:#f0f8f0;padding:40px;text-align:center}
    .card{max-width:500px;margin:auto;background:white;padding:40px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.1)}
    h1{color:#27ae60;font-size:3em} .detalhe{font-size:18px;margin:15px 0}
    .btn{padding:15px 30px;background:#3498db;color:white;text-decoration:none;border-radius:10px;display:inline-block;font-size:18px}
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size:80px;color:#27ae60">✅</div>
        <h1>Reserva Confirmada!</h1>
        <p style="color:#666;font-size:20px">Obrigado por reservar connosco!</p>
        
        <div style="background:#f8f9fa;padding:25px;border-radius:15px;margin:30px 0;text-align:left">
            <div class="detalhe"><strong>ID:</strong> #<?php echo $row['id']; ?></div>
            <div class="detalhe"><strong>Nome:</strong> <?php echo htmlspecialchars($row['nome']); ?></div>
            <div class="detalhe"><strong>Data:</strong> <?php echo date('d/m/Y',strtotime($row['data_reserva'])); ?></div>
            <div class="detalhe"><strong>Hora:</strong> <?php echo $row['hora_reserva']; ?></div>
            <div class="detalhe"><strong>Pessoas:</strong> <?php echo $row['pessoas']; ?></div>
        </div>
        
        <a href="index.html" class="btn">← Voltar ao Site</a>
    </div>
</body>
</html>