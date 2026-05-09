<?php
include 'config.php';

// ESTA LINHA É PARA TESTE: Ela vai mostrar no topo da página o que o PHP recebeu
// echo "<pre>Categoria recebida: " . (isset($_GET['cat']) ? $_GET['cat'] : 'Nenhuma') . "</pre>";

$categoria = isset($_GET['cat']) ? $_GET['cat'] : 'todos';

// Forçamos a comparação para bater certo com o teu phpMyAdmin
if ($categoria == 'todos' || $categoria == 'Todos') {
    $sql = "SELECT * FROM ementa ORDER BY categoria";
} else {
    // IMPORTANTE: Usamos o nome real da coluna 'nome_prato' e 'preco_dose'
    $sql = "SELECT * FROM ementa WHERE categoria = '$categoria' ORDER BY nome_prato";
}

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Ementa Online</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS direto para garantir que os botões funcionam e aparecem */
        .filtros-ementa { text-align: center; margin: 20px 0; }
        .btn-filtro { 
            display: inline-block; 
            padding: 10px 20px; 
            margin: 5px; 
            background: #b8945e; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px;
            font-weight: bold;
        }
        .btn-filtro:hover { background: #96794b; }
    </style>
</head>
<body>

<section class="ementa-section">
    <div class="container">
        <h2 style="text-align:center;">Ementa Online</h2>

        <div class="filtros-ementa">
            <a href="ementa.php?cat=todos" class="btn-filtro">Todos</a>
            <a href="ementa.php?cat=entradas" class="btn-filtro">Entradas</a>
            <a href="ementa.php?cat=peixe" class="btn-filtro">Peixe</a>
            <a href="ementa.php?cat=carne" class="btn-filtro">Carne</a>
            <a href="ementa.php?cat=vegetariano" class="btn-filtro">Vegetariano</a>
            <a href="ementa.php?cat=sobremesas" class="btn-filtro">Sobremesas</a>
        </div>

        <div class="ementa-grid" style="display: flex; flex-wrap: wrap; justify-content: center;">
            <?php 
            if ($resultado && $resultado->num_rows > 0): 
                while($prato = $resultado->fetch_assoc()): ?>
                    
                    <div class="prato-card" style="border: 1px solid #b8945e; width: 300px; margin: 15px; padding: 15px; border-radius: 10px;">
                        <h3><?php echo htmlspecialchars($prato['nome_prato']); ?></h3> <p><?php echo htmlspecialchars($prato['descricao']); ?></p>
                        <p><strong>Preço: <?php echo number_format($prato['preco_dose'], 2, ',', '.'); ?>€</strong></p> </div>

                <?php endwhile; 
            else: ?>
                <p style="width:100%; text-align:center; color: red;">
                    Nenhum prato encontrado para a categoria: <strong><?php echo htmlspecialchars($categoria); ?></strong>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

</body>
</html>