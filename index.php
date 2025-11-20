<?php
require_once 'config.php';

// Processar exclusão se necessário
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = filter_var($_GET['delete'], FILTER_SANITIZE_NUMBER_INT);
    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $mensagem = "Usuário excluído com sucesso!";
        $tipo_mensagem = "success";
    } catch(PDOException $e) {
        $mensagem = "Erro ao excluir usuário: " . $e->getMessage();
        $tipo_mensagem = "error";
    }
}

// Buscar usuários
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM usuarios";

if (!empty($search)) {
    $query .= " WHERE nome LIKE :search OR email LIKE :search OR telefone LIKE :search OR cargo LIKE :search";
}

$query .= " ORDER BY data_cadastro DESC";

$stmt = $pdo->prepare($query);

if (!empty($search)) {
    $searchParam = "%{$search}%";
    $stmt->bindValue(':search', $searchParam, PDO::PARAM_STR);
}

$stmt->execute();
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Usuários - Saint-Gobain</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏢 Sistema de Usuários</h1>
            <p>Gerenciamento de Cadastros do Sistema</p>
        </div>

        <?php if (isset($mensagem)): ?>
            <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <div class="actions">
            <div class="search-box">
                <form method="GET" action="index.php" style="display: flex; gap: 10px; flex: 1;">
                    <input type="text" name="search" placeholder="Buscar por nome, email, telefone ou cargo..." 
                           value="<?php echo htmlspecialchars($search); ?>" style="flex: 1;">
                    <button type="submit" class="btn btn-secondary">🔍 Buscar</button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary">Limpar</a>
                    <?php endif; ?>
                </form>
            </div>
            <a href="create.php" class="btn btn-primary">➕ Novo Usuário</a>
        </div>

        <div class="table-container">
            <?php if (count($usuarios) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Cargo</th>
                            <th>Data de Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                                <td><strong><?php echo htmlspecialchars($usuario['nome']); ?></strong></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['telefone'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($usuario['cargo'] ?? '-'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="edit.php?id=<?php echo $usuario['id']; ?>" class="btn btn-secondary btn-small">✏️ Editar</a>
                                        <a href="index.php?delete=<?php echo $usuario['id']; ?>" 
                                           class="btn btn-danger btn-small"
                                           onclick="return confirm('Tem certeza que deseja excluir este usuário?')">🗑️ Excluir</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Nenhum usuário encontrado</h3>
                    <p><?php echo !empty($search) ? 'Tente uma nova busca ou ' : ''; ?>Cadastre um novo usuário para começar.</p>
                    <?php if (empty($search)): ?>
                        <a href="create.php" class="btn btn-primary" style="margin-top: 20px;">➕ Cadastrar Primeiro Usuário</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (count($usuarios) > 0): ?>
            <div style="margin-top: 20px; text-align: center; color: var(--saint-gobain-gray-dark);">
                <p>Total de usuários: <strong><?php echo count($usuarios); ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>



