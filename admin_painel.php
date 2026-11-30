<?php
session_start();
require 'db.php';

// RS02 e RS03: Validação rigorosa no back-end
if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'administrador') {
    header('Location: login.php');
    exit;
}

// RF05: Obter indicadores globais calculados dinamicamente
$stmt = $pdo->query("SELECT status, COUNT(*) as total FROM tickets GROUP BY status");
$indicadores = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$pendentes = $indicadores['Pendente'] ?? 0;
$em_atendimento = $indicadores['Em atendimento'] ?? 0;
$resolvidos = $indicadores['Resolvido'] ?? 0;

// Obter todos os chamados com o nome do autor (RF03)
$stmt = $pdo->query("
    SELECT t.id, t.titulo, t.prioridade, t.status, u.nome as autor 
    FROM tickets t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.created_at DESC
");
$todos_chamados = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador</title>
</head>
<body>
    <h2>Bem-vindo, Administrador <?php echo htmlspecialchars($_SESSION['nome']); ?></h2>
    <a href="logout.php">Sair</a>
    <hr>
    
    <h3>Indicadores (RF05)</h3>
    <ul>
        <li>Pendentes: <b><?php echo $pendentes; ?></b></li>
        <li>Em Atendimento: <b><?php echo $em_atendimento; ?></b></li>
        <li>Resolvidos: <b><?php echo $resolvidos; ?></b></li>
    </ul>
    
    <h3>Todos os Chamados</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Autor</th>
            <th>Título</th>
            <th>Prioridade</th>
            <th>Status</th>
        </tr>
        <?php foreach ($todos_chamados as $chamado): ?>
        <tr>
            <td><?php echo $chamado['id']; ?></td>
            <!-- RS05: Escape HTML -->
            <td><?php echo htmlspecialchars($chamado['autor']); ?></td>
            <td><?php echo htmlspecialchars($chamado['titulo']); ?></td>
            <td><?php echo htmlspecialchars($chamado['prioridade']); ?></td>
            <td><?php echo htmlspecialchars($chamado['status']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>