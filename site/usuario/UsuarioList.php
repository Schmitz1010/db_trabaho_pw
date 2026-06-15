<?php
require_once 'Usuario.class.php';
$usuarioObj = new Usuario();

$busca = $_GET['busca'] ?? '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    session_start();
    if ($_GET['id'] == $_SESSION['usuario_id']) {
        echo "<script>alert('Você não pode excluir o seu próprio usuário logado!'); window.location='UsuarioList.php';</script>";
        exit;
    }
    
    $usuarioObj->excluir($_GET['id']);
    header("Location: UsuarioList.php");
    exit;
}

$usuarios = $usuarioObj->listar($busca);

include '../admin/header.php'; 
?>



<div class="container my-5 text-white">
    <h2 class="mb-4">Gerenciamento de <span class="text-warning">Usuários</span></h2>
    
    <form method="GET" class="d-flex mb-4">
        <div class="input-group me-3">
            <span class="input-group-text bg-secondary text-white border-secondary">Pesquisar</span>
            <input type="text" name="busca" class="form-control form-control-custom" placeholder="Pesquisar por nome ou e-mail..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit" class="btn btn-warning fw-bold">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
        </div>
        <a href="UsuarioForm.php" class="btn btn-success fw-bold text-nowrap">
            <i class="fa-solid fa-plus"></i> Cadastrar Usuário
        </a>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered table-hover text-center align-middle">
            <thead>
                <tr class="text-white">
                    <th>#</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Login</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($usuarios) > 0): ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><strong class="text-warning"><?php echo htmlspecialchars($u['nome']); ?></strong></td>
                            <td><?php echo htmlspecialchars($u['telefone']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><code><?php echo htmlspecialchars($u['login']); ?></code></td>
                            <td class="text-nowrap">
                                <a href="UsuarioForm.php?id=<?php echo $u['id']; ?>" class="btn btn-info btn-sm fw-bold text-dark mx-1">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                                <a href="UsuarioList.php?action=delete&id=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm fw-bold mx-1" onclick="return confirm('Deseja mesmo remover este usuário?')">
                                    <i class="fa-solid fa-trash"></i> Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">Nenhum usuário encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <a href="/projeto_comedy_club/site/admin/index.php" class="btn btn-secondary">Voltar ao Início</a>
    </div>
</div>

<?php include '../admin/footer.php'; ?>