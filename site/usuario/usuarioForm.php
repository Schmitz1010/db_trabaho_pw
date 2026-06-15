<?php
require_once 'Usuario.class.php';
$usuarioObj = new Usuario();

$id = isset($_GET['id']) ? $_GET['id'] : null;
$error = '';

$nome = ''; $telefone = ''; $email = ''; $login = ''; $senha = '';

if ($id) {
    $dados = $usuarioObj->buscarPorId($id);
    if ($dados) {
        $nome = $dados['nome'];
        $telefone = $dados['telefone'];
        $email = $dados['email'];
        $login = $dados['login'];
        $senha = $dados['senha'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $telefone = trim($_POST['telefone']);
    $email = trim($_POST['email']);
    $login = trim($_POST['login']);
    $senha = trim($_POST['senha']);

    if (empty($nome) || empty($telefone) || empty($email) || empty($login) || empty($senha)) {
        $error = "Por favor, preencha todos os campos obrigatórios!";
    } else {
        if ($id) {
            $usuarioObj->editar($id, $nome, $telefone, $email, $login, $senha);
        } else {
            $usuarioObj->inserir($nome, $telefone, $email, $login, $senha);
        }
        header("Location: UsuarioList.php");
        exit;
    }
}

include '../admin/header.php';
?>

<style>
    /* Mantém a paleta de cores unificada do sistema */
    :root {
        --bg-input: #1e293b;           /* Azul ardósia escuro */
        --border-input: #475569;       /* Borda sutil */
        --text-input: #f8fafc;         /* Texto claro */
        --bg-input-focus: #0f172a;     /* Fundo no foco */
        --border-input-focus: #ffc107; /* Brilho dourado */
        --placeholder-color: #64748b;  /* Texto de ajuda */
    }

    .form-control-custom {
        background-color: var(--bg-input) !important;
        border: 1px solid var(--border-input) !important;
        color: var(--text-input) !important;
    }
    
    .form-control-custom:focus {
        background-color: var(--bg-input-focus) !important;
        border-color: var(--border-input-focus) !important;
        color: #ffffff !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
    }
    
    .form-control-custom::placeholder {
        color: var(--placeholder-color) !important;
    }
</style>

<div class="container my-5 text-white" style="max-width: 700px;">
    <h2>
        <?php echo $id ? 'Editar' : 'Cadastrar'; ?> <span class="text-warning">Usuário</span>
    </h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-dark p-4 rounded border border-warning shadow mt-4">
        
        <div class="mb-3">
            <label class="form-label fw-bold">Nome Completo</label>
            <input type="text" name="nome" class="form-control form-control-custom" placeholder="Ex: João Silva" value="<?php echo htmlspecialchars($nome); ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Telefone / Celular</label>
                <input type="text" name="telefone" class="form-control form-control-custom" placeholder="(00) 00000-0000" value="<?php echo htmlspecialchars($telefone); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control form-control-custom" placeholder="exemplo@guris.com" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">Username / Login</label>
                <input type="text" name="login" class="form-control form-control-custom" placeholder="Ex: joao.silva" value="<?php echo htmlspecialchars($login); ?>" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">Senha de Acesso</label>
                <input type="password" name="senha" class="form-control form-control-custom" placeholder="Digite a senha" value="<?php echo htmlspecialchars($senha); ?>" required>
            </div>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-warning fw-bold">Salvar Usuário</button>
            <a href="UsuarioList.php" class="btn btn-secondary ms-2">Voltar</a>
        </div>
    </form>
</div>

<?php include '../admin/footer.php'; ?>