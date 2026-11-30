<?php
session_start();
require 'db.php';

// RS02 e RS03: Validação rigorosa no back-end
if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'funcionario') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// RF03: Obter apenas os chamados deste funcionário (Mitiga IDOR - RS06)
$stmt = $pdo->prepare("SELECT id, titulo, prioridade, status FROM tickets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$meus_chamados = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel do Funcionário</title>
</head>
<body>
    <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?> (Funcionário)</h2>
    <a href="logout.php">Sair</a>
    <hr>
    
    <h3>Os Meus Chamados</h3>
    <a href="novo_chamado.php"><button>Abrir Novo Chamado</button></a><br><br>
    <!-- O botão para abrir chamados virá depois no fluxo CRUD -->
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($meus_chamados as $chamado): ?>
        <tr>
            <td><?php echo $chamado['id']; ?></td>
            <!-- RS05: Escape HTML em todas as saídas -->
            <td><?php echo htmlspecialchars($chamado['titulo']); ?></td>
            <td><?php echo htmlspecialchars($chamado['prioridade']); ?></td>
            <td><?php echo htmlspecialchars($chamado['status']); ?></td>
            <td>
                <!-- RF04: Só pode editar/excluir se estiver Pendente -->
                <?php if ($chamado['status'] === 'Pendente'): ?>
                    <a href="editar.php?id=<?php echo $chamado['id']; ?>">Editar</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>