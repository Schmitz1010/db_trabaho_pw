<?php
require_once 'Espaco.class.php';
$espacoObj = new Espaco();

$busca = $_GET['busca'] ?? '';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $espacoObj->excluir($_GET['id']);
    header("Location: EspacoList.php");
    exit;
}

$espacos = $espacoObj->listar($busca);

include '../admin/header.php'; 
?>



<div class="container my-5 text-white">
    <h2 class="mb-4">Gerenciamento de <span class="text-warning">Mesas e Espaços</span></h2>
    
    <form method="GET" class="d-flex mb-4">
        <div class="input-group me-3">
            <span class="input-group-text bg-secondary text-white border-secondary">Pesquisar</span>
            <input type="text" name="busca" class="form-control form-control-custom" placeholder="Pesquisar por número da mesa ou setor..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit" class="btn btn-warning fw-bold">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
        </div>
        <a href="EspacoForm.php" class="btn btn-success fw-bold text-nowrap">
            <i class="fa-solid fa-plus"></i> Cadastrar Mesa/Espaço
        </a>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered table-hover text-center align-middle">
            <thead>
                <tr class="text-white">
                    <th>#</th>
                    <th>Nº da Mesa</th>
                    <th>Setor</th>
                    <th>Capacidade</th>
                    <th>Preço</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($espacos) > 0): ?>
                    <?php foreach ($espacos as $e): ?>
                        <tr>
                            <td><?php echo $e['id']; ?></td>
                            <td><strong class="text-warning">Mesa <?php echo htmlspecialchars($e['numero_mesa']); ?></strong></td>
                            <td><?php echo htmlspecialchars($e['setor']); ?></td>
                            <td><?php echo htmlspecialchars($e['capacidade']); ?> chaves/lugares</td>
                            <td>R$ <?php echo number_format($e['preco'], 2, ',', '.'); ?></td>
                            <td class="text-nowrap">
                                <a href="EspacoForm.php?id=<?php echo $e['id']; ?>" class="btn btn-info btn-sm fw-bold text-dark mx-1">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </a>
                                <a href="EspacoList.php?action=delete&id=<?php echo $e['id']; ?>" class="btn btn-danger btn-sm fw-bold mx-1" onclick="return confirm('Deseja mesmo remover este espaço?')">
                                    <i class="fa-solid fa-trash"></i> Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">Nenhuma mesa ou espaço cadastrado.</td>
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