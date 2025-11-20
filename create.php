<?php
require_once 'config.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
            // Verificar se o email já existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $mensagem = "Este email já está cadastrado!";
                $tipo_mensagem = "error";
            } else {
                // Inserir novo usuário
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, telefone, cargo) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nome, $email, $telefone ?: null, $cargo ?: null]);
                $mensagem = "Usuário cadastrado com sucesso!";
                $tipo_mensagem = "success";
                
                // Limpar campos após sucesso
                $nome = $email = $telefone = $cargo = '';
            }
        } catch(PDOException $e) {
            $mensagem = "Erro ao cadastrar usuário: " . $e->getMessage();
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
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>➕ Cadastrar Novo Usuário</h1>
            <p>Preencha os dados do usuário</p>
        </div>

        <?php if ($mensagem): ?>
            <div class="alert alert-<?php echo $tipo_mensagem; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="create.php">
                <div class="form-group">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" 
                           value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>" 
                           required placeholder="Digite o nome completo">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                           required placeholder="exemplo@email.com">
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" id="telefone" name="telefone" 
                           value="<?php echo isset($telefone) ? htmlspecialchars($telefone) : ''; ?>" 
                           placeholder="(00) 00000-0000">
                </div>

                <div class="form-group">
                    <label for="cargo">Cargo</label>
                    <input type="text" id="cargo" name="cargo" 
                           value="<?php echo isset($cargo) ? htmlspecialchars($cargo) : ''; ?>" 
                           placeholder="Ex: Desenvolvedor, Gerente, etc.">
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">← Voltar</a>
                    <button type="submit" class="btn btn-primary">💾 Salvar Usuário</button>
                </div>
            </form>
        </div>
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



