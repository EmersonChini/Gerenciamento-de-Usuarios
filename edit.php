<?php
require_once 'config.php';

$mensagem = '';
$tipo_mensagem = '';
$usuario = null;

// Verificar se foi passado um ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

// Buscar usuário
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        header('Location: index.php');
        exit;
    }
} catch(PDOException $e) {
    $mensagem = "Erro ao buscar usuário: " . $e->getMessage();
    $tipo_mensagem = "error";
}

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $usuario) {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $cargo = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_STRING);

    // Validações
    if (empty($nome) || empty($email)) {
        $mensagem = "Nome e email são obrigatórios!";
        $tipo_mensagem = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Email inválido!";
        $tipo_mensagem = "error";
    } else {
        try {
            // Verificar se o email já existe em outro usuário
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                $mensagem = "Este email já está cadastrado para outro usuário!";
                $tipo_mensagem = "error";
            } else {
                // Atualizar usuário
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, cargo = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone ?: null, $cargo ?: null, $id]);
                $mensagem = "Usuário atualizado com sucesso!";
                $tipo_mensagem = "success";
                
                // Atualizar dados do usuário na variável
                $usuario['nome'] = $nome;
                $usuario['email'] = $email;
                $usuario['telefone'] = $telefone;
                $usuario['cargo'] = $cargo;
            }
        } catch(PDOException $e) {
            $mensagem = "Erro ao atualizar usuário: " . $e->getMessage();
            $tipo_mensagem = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário - Saint-Gobain</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Editar Usuário</h1>
            <p>Atualize os dados do usuário</p>
        </div>

        <?php if ($mensagem): ?>
            <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <?php if ($usuario): ?>
            <div class="form-container">
                <form method="POST" action="edit.php?id=<?php echo $id; ?>">
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" 
                               value="<?php echo htmlspecialchars($usuario['nome']); ?>" 
                               required placeholder="Digite o nome completo">
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($usuario['email']); ?>" 
                               required placeholder="exemplo@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="text" id="telefone" name="telefone" 
                               value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>" 
                               placeholder="(00) 00000-0000">
                    </div>

                    <div class="form-group">
                        <label for="cargo">Cargo</label>
                        <input type="text" id="cargo" name="cargo" 
                               value="<?php echo htmlspecialchars($usuario['cargo'] ?? ''); ?>" 
                               placeholder="Ex: Desenvolvedor, Gerente, etc.">
                    </div>

                    <div class="form-group">
                        <label>Data de Cadastro</label>
                        <input type="text" value="<?php echo date('d/m/Y H:i:s', strtotime($usuario['data_cadastro'])); ?>" 
                               disabled style="background-color: var(--saint-gobain-gray);">
                    </div>

                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">← Voltar</a>
                        <button type="submit" class="btn btn-success">💾 Atualizar Usuário</button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-error">
                Usuário não encontrado!
            </div>
            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">← Voltar</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Máscara para telefone
        document.getElementById('telefone').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });
    </script>
</body>
</html>



