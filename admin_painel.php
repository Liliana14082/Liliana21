<?php
session_start();
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login-admin.php");
    exit();
}

include 'config.php'; // teu config MySQLi atual

$stmt = $conn->prepare("
    SELECT id, nome, data_reserva, pessoas, observacoes,
           DATE_FORMAT(data_reserva, '%d/%m/%Y') as data_br
    FROM reservas 
    ORDER BY data_reserva DESC, id DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Admin Painel - Reservas</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:20px}
        .container{max-width:1200px;margin:0 auto;background:white;border-radius:15px;box-shadow:0 20px 40px rgba(0,0,0,0.1);overflow:hidden}
        .header{background:linear-gradient(135deg,#2c3e50,#3498db);color:white;padding:30px;text-align:center}
        .header h1{font-size:2.5em;margin-bottom:10px}
        .nav{padding:20px;background:#34495e}
        .nav a{color:white;text-decoration:none;padding:12px 24px;margin:0 10px;border-radius:25px;transition:all 0.3s;font-weight:500}
        .nav a:hover{background:#3498db;transform:translateY(-2px)}
        .content{padding:30px}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:30px}
        .stat-card{background:#f8f9fa;padding:20px;border-radius:10px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,0.08)}
        table{width:100%;border-collapse:collapse;margin-top:20px;background:white;border-radius:10px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.1)}
        th{background:linear-gradient(135deg,#2c3e50,#34495e);color:white;padding:18px;font-weight:600;text-align:left}
        td{padding:16px;border-bottom:1px solid #eee;transition:background 0.3s}
        tr:hover{background:#f8f9ff}
        .btn{display:inline-block;padding:8px 16px;background:#e74c3c;color:white;text-decoration:none;border-radius:6px;font-size:14px;transition:all 0.3s}
        .btn:hover{background:#c0392b;transform:translateY(-1px)}
        .empty-state{text-align:center;padding:60px;color:#7f8c8d}
        @media(max-width:768px){table{font-size:14px}.nav a{display:block;margin:5px 0}}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍽️ Residencial Estância</h1>
            <p>Painel Administrativo</p>
        </div>
        
        <div class="nav">
            <a href="admin_painel.php">📊 Dashboard</a>
            <a href="logout.php">🚪 Sair</a>
        </div>
        
        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <h3><?php echo $result->num_rows; ?></h3>
                    <p>Total Reservas</p>
                </div>
            </div>
            
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Tipo</th>
                            <th>Data</th>
                            <th>Pessoas</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><span style="background:#3498db;color:white;padding:4px 8px;border-radius:12px;font-size:12px">Reserva</span></td>
                            <td><?php echo $row['data_br']; ?></td>
                            <td><strong style="color:#27ae60"><?php echo $row['pessoas']; ?></strong></td>
                            <td>
                                <a href="#" class="btn" onclick="apagar(<?php echo $row['id']; ?>)">🗑️ Apagar</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <h3>📭 Nenhuma reserva</h3>
                    <p>Aguardando primeiras reservas...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function apagar(id) {
            if (confirm('Eliminar reserva #' + id + '?')) {
                fetch('reservas.php', {  // ou processar_reservas.php
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'acao=apagar&id=' + id
                })
                .then(r=>r.json())
                .then(d=> {
                    if (d.sucesso) location.reload();
                    else alert('Erro: ' + d.mensagem);
                });
            }
        }
    </script>
</body>
</html>