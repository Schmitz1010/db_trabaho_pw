<?php
require_once 'Show.class.php';
$showObj = new Show();

$busca = $_GET['busca'] ?? '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $showObj->excluir($_GET['id']);
    header("Location: ShowList.php");
    exit;
}

$shows = $showObj->listar($busca);

include '../admin/header.php'; 
?>



<div class="container my-5 text-white">
    <h2 class="mb-4">Gerenciamento de <span class="text-warning">Shows</span></h2>
    
    <form method="GET" class="d-flex mb-4">
        <div class="input-group me-3">
            <span class="input-group-text bg-secondary text-white border-secondary">Pesquisar</span>
            <input type="text" name="busca" class="form-control form-control-custom" placeholder="Pesquisar por título ou artista..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit" class="btn btn-warning fw-bold">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
        </div>
        <a href="ShowForm.php" class="btn btn-success fw-bold text-nowrap">
            <i class="fa-solid fa-plus"></i> Cadastrar Show
        </a>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered table-hover text-center align-middle">
            <thead>
                <tr class="text-white">
                    <th>#</th>
                    <th>Título</th>
                    <th>Artista</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($shows) > 0): ?>
                    <?php foreach ($shows as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><strong class="text-warning"><?php echo htmlspecialchars($s['titulo']); ?></strong></td>
                            <td><?php echo htmlspecialchars($s['artista']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($s['data_show'])); ?></td>
                            <td><?php echo htmlspecialchars($s['hora_show']); ?></td>
                            <td class="text-nowrap">
                                <a href="ShowForm.php?id=<?php echo $s['id']; ?>" class="btn btn-info btn-sm fw-bold text-dark mx-1">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                                <a href="ShowList.php?action=delete&id=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm fw-bold mx-1" onclick="return confirm('Deseja mesmo remover este show?')">
                                    <i class="fa-solid fa-trash"></i> Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">Nenhum show cadastrado ou encontrado.</td>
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