<?php
include 'config.php';
session_start();  

if ($_SERVER["REQUEST_METHOD"] == "POST") {    
    $user = trim($_POST['usuario'] ?? '');    
    $pass = trim($_POST['senha'] ?? '');      
    
    // ✅ BUSCA APENAS O USUÁRIO
    $stmt = $conn->prepare("SELECT id, usuario, senha FROM admins WHERE usuario = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();      
    
    if ($result->num_rows > 0) {        
        $admin = $result->fetch_assoc();
        
        // ✅ VERIFICA SENHA HASHED
        if (password_verify($pass, $admin['senha'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_usuario'] = $admin['usuario'];
            $_SESSION['admin_logado'] = true;
            
            // ✅ REDIRECIONA PARA ADMIN
           header("Location: admin_painel.php");
            exit();    
        } 
    } 
    
    // ❌ LOGIN FALHOU
    $_SESSION['erro_login'] = "Usuário ou senha incorretos!";
    header("Location: login-admin.php");
    exit();
}
?>
