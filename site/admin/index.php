    <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuario/login.php");
    exit;
}

// Inclusões locais (estão na mesma pasta admin)
require_once __DIR__ . '/db.class.php';
include __DIR__ . '/header.php';

$total_shows = 0;
$total_mesas = 0;
$total_reservas = 0;

try {
    $conn = DB::getConexao();
    $total_shows = $conn->query("SELECT COUNT(*) FROM `show`")->fetchColumn();
    $total_mesas = $conn->query("SELECT COUNT(*) FROM espaco")->fetchColumn();
    $total_reservas = $conn->query("SELECT COUNT(*) FROM reserva")->fetchColumn();
} catch (PDOException $e) {
    echo "<div class='container mt-3'><div class='alert alert-danger'>
            <strong>Erro no Banco:</strong> " . htmlspecialchars($e->getMessage()) . "
          </div></div>";
}
?>
<div class="container my-5 text-white">
    <div class="row mb-5">
        <div class="col">
            <h2 class="fw-bold">Painel de Controle | <span class="text-warning">Guri's Club</span></h2>
            <p class="text-muted">Gerenciamento centralizado do sistema.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-dark text-white border border-primary h-100 shadow-lg">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <h5 class="card-title text-primary fw-bold">Shows / Artistas</h5>
                        <p class="card-text fs-1 fw-bold my-3"><?php echo $total_shows; ?></p>
                    </div>
                    <a href="../show/ShowList.php" class="btn btn-outline-primary mt-4 w-100 fw-bold">Gerenciar Shows</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-white border border-success h-100 shadow-lg">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <h5 class="card-title text-success fw-bold">Mesas e Setores</h5>
                        <p class="card-text fs-1 fw-bold my-3"><?php echo $total_mesas; ?></p>
                    </div>
                    <a href="../espaco/EspacoList.php" class="btn btn-outline-success mt-4 w-100 fw-bold">Gerenciar Mesas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-white border border-warning h-100 shadow-lg">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div>
                        <h5 class="card-title text-warning fw-bold">Reservas Realizadas</h5>
                        <p class="card-text fs-1 fw-bold my-3"><?php echo $total_reservas; ?></p>
                    </div>
                    <a href="../reserva/ReservaList.php" class="btn btn-outline-warning mt-4 w-100 fw-bold">Gerenciar Reservas</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>