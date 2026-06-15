<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuario/login.php");
    exit;
}
include '../admin/header.php';

// Carrega a classe de forma absoluta e segura
require_once __DIR__ . '/Espaco.class.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero_mesa = $_POST['numero_mesa'];
    $setor = $_POST['setor'];
    $capacidade = $_POST['capacidade'];
    $preco = $_POST['preco'];

    $espacoObj = new Espaco();
    
    // Passa exatamente os 4 parâmetros exigidos pela assinatura da classe
    if ($espacoObj->inserir($numero_mesa, $setor, $capacidade, $preco)) {
        // REDIRECIONA DIRETO PARA A LISTAGEM DE ESPAÇOS APÓS SALVAR
        header("Location: EspacoList.php");
        exit;
    } else {
        $mensagem = "<div class='alert alert-danger m-3'>Erro ao cadastrar Mesa/Espaço.</div>";
    }
}
?>

<style>
    .form-control-custom {
        background-color: #1e293b !important;
        border: 1px solid #475569 !important;
        color: #f8fafc !important;
    }
    .form-control-custom:focus {
        background-color: #0f172a !important;
        border-color: #ffc107 !important;
        color: #ffffff !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
    }
    .form-control-custom::placeholder {
        color: #64748b !important;
    }
</style>

<div class="container my-5 text-white">
    <h2>Cadastrar <span class="text-warning">Mesa / Espaço</span></h2>
    
    <?php echo $mensagem; ?>

    <form method="POST" action="" class="bg-dark p-4 rounded border border-warning shadow mt-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Número da Mesa</label>
            <input type="number" name="numero_mesa" class="form-control form-control-custom" placeholder="Ex: 12" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Setor / Localização</label>
            <input type="text" name="setor" class="form-control form-control-custom" placeholder="Ex: VIP, Pista, Camarote" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Capacidade Máxima (Pessoas)</label>
            <input type="number" name="capacidade" class="form-control form-control-custom" placeholder="Ex: 4" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Preço da Reserva (R$)</label>
            <input type="number" step="0.01" name="preco" class="form-control form-control-custom" placeholder="0.00" required>
        </div>
        
        <button type="submit" class="btn btn-warning fw-bold mt-3">Salvar Espaço</button>
        <a href="EspacoList.php" class="btn btn-secondary mt-3 ms-2">Voltar</a>
    </form>
</div>
<?php include '../admin/footer.php'; ?>