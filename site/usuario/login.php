<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/Usuario.class.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $usuarioObj = new Usuario();
    $usuarioLogado = $usuarioObj->logar($login, $senha);

    if ($usuarioLogado) {
        $_SESSION['usuario_id'] = $usuarioLogado['id'];
        $_SESSION['usuario_nome'] = $usuarioLogado['nome'];

        header("Location: http://localhost/projeto_comedy_club/site/admin/index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Guri's Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #121212; color: #fff; }
        .card-login { background-color: #ffffff; border: 1px solid #ffc107; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card card-login shadow-lg p-4 rounded">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-warning"><i class="fa-solid fa-microphone-lines"></i> Guri's Club</h2>
                    <p class="text-muted small">Área de Autenticação</p>
                </div>

                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger text-center py-2"><?php echo $erro; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Usuário</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="login" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="senha" class="form-control">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100 fw-bold text-dark mt-2">Entrar no Sistema</button>
                </form>
                
                <div class="text-center mt-3">
                    <span class="text-muted small">Acesso de Testes: admin | 123</span>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>