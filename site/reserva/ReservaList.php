<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuario/login.php");
    exit;
}

include __DIR__ . '/../admin/header.php';
require_once __DIR__ . '/Reserva.class.php';

$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

$reservaObj = new Reserva();
$reservas = $reservaObj->listarTodos($busca);
?>
<div class="container my-5 text-white">
    <h2 class="mb-4">Listagem de <span class="text-warning">Reservas</span></h2>
    
    <form method="GET" class="d-flex mb-4">
        <div class="input-group me-3">
            <span class="input-group-text bg-secondary text-white border-secondary">Pesquisar</span>
            <input type="text" name="busca" class="form-control" placeholder="Buscar por cliente ou artista..." value="<?php echo htmlspecialchars($busca); ?>">
            <button type="submit" class="btn btn-warning">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
        </div>
        <a href="ReservaForm.php" class="btn btn-success fw-bold text-nowrap">
            <i class="fa-solid fa-plus"></i> Cadastrar Reserva
        </a>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered table-hover text-center align-middle">
            <thead>
                <tr class="text-white">
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Show / Artista</th>
                    <th>Mesa</th>
                    <th>Qtd. Pessoas</th>
                    <th>Data da Reserva</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($reservas) > 0): ?>
                    <?php foreach($reservas as $res): ?>
                    <tr>
                        <td><?php echo $res['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($res['nome_cliente']); ?></strong></td>
                        <td><?php echo htmlspecialchars($res['telefone_cliente']); ?></td>
                        <td><span class="text-warning"><?php echo htmlspecialchars($res['show_titulo'] ?? 'Não alocado'); ?></span></td>
                        <td>Mesa <?php echo htmlspecialchars($res['mesa_numero'] ?? 'Não alocada'); ?></td>
                        <td><?php echo htmlspecialchars($res['quantidade_pessoas']); ?> pessoas</td>
                        <td><?php echo date('d/m/Y', strtotime($res['data_reserva'])); ?></td>
                        
                        <td class="text-nowrap">
                            <a href="ReservaForm.php?id=<?php echo $res['id']; ?>" class="btn btn-info btn-sm fw-bold text-dark mx-1" title="Editar Reserva">
                                <i class="fa-solid fa-pen-to-square"></i> Editar
                            </a>
                            
                            <a href="ReservaExcluir.php?id=<?php echo $res['id']; ?>" class="btn btn-danger btn-sm fw-bold mx-1" title="Excluir Reserva" onclick="return confirm('Tem certeza que deseja excluir esta reserva?');">
                                <i class="fa-solid fa-trash"></i> Excluir
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-3">Nenhuma reserva encontrada.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        <a href="/projeto_comedy_club/site/admin/index.php" class="btn btn-secondary">Voltar ao Início</a>
    </div>
</div>
<?php 
if (file_exists(__DIR__ . '/../admin/footer.php')) {
    include __DIR__ . '/../admin/footer.php'; 
}
?>