<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuario/login.php");
    exit;
}

include __DIR__ . '/../admin/header.php';
require_once __DIR__ . '/Reserva.class.php';

$conn = DB::getConexao();

// Carrega os shows e espaços para os selects
$shows = $conn->query("SELECT id, artista FROM `show` ORDER BY artista ASC")->fetchAll(PDO::FETCH_ASSOC);
$mesas = $conn->query("SELECT id, numero_mesa, setor, capacidade FROM espaco ORDER BY numero_mesa ASC")->fetchAll(PDO::FETCH_ASSOC);

$mensagem = "";

// VARIÁVEIS DO FORMULÁRIO
$id_reserva = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nome_cliente = "";
$telefone_cliente = "";
$id_show_selecionado = "";
$id_mesa_selecionada = "";
$quantidade_pessoas = "";
$data_reserva = "";

if ($id_reserva > 0 && $_SERVER['REQUEST_METHOD'] != 'POST') {
    $stmt = $conn->prepare("SELECT * FROM reserva WHERE id = :id");
    $stmt->execute([':id' => $id_reserva]);
    $reservaAtual = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($reservaAtual) {
        $nome_cliente = $reservaAtual['nome_cliente'];
        $telefone_cliente = $reservaAtual['telefone_cliente'];
        $id_show_selecionado = $reservaAtual['id_show'];
        $id_mesa_selecionada = $reservaAtual['id_espaco'];
        $quantidade_pessoas = $reservaAtual['quantidade_pessoas'];
        $data_reserva = date('Y-m-d', strtotime($reservaAtual['data_reserva']));
    }
}

// PROCESSAMENTO DO FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_show = $_POST['id_show'];
    $id_mesa = $_POST['id_espaco'];
    $quantidade_pessoas = (int)$_POST['quantidade_pessoas'];
    $data_reserva = $_POST['data_reserva'];
    $nome_cliente = $_POST['nome_cliente'];
    $telefone_cliente = $_POST['telefone_cliente'];

    $dataDaReservaFormatada = date('Y-m-d', strtotime($data_reserva));
    $erro_detectado = false;


    // Verifica se a mesa selecionada já foi reservada para o show escolhido (ignora a si mesma se for edição)
    $sqlMesaNoShow = "SELECT COUNT(*) FROM reserva WHERE id_espaco = :id_mesa AND id_show = :id_show AND id != :id_reserva";
    $stmtMesaShow = $conn->prepare($sqlMesaNoShow);
    $stmtMesaShow = $conn->prepare($sqlMesaNoShow);
    $stmtMesaShow->execute([
        ':id_mesa' => $id_mesa,
        ':id_show' => $id_show,
        ':id_reserva' => $id_reserva
    ]);
    $mesaJaOcupadaNoShow = $stmtMesaShow->fetchColumn();

    if ($mesaJaOcupadaNoShow > 0) {
        // Busca o número da mesa para exibir na mensagem de erro
        $stmtInfoMesa = $conn->prepare("SELECT numero_mesa FROM espaco WHERE id = :id_mesa");
        $stmtInfoMesa->execute([':id_mesa' => $id_mesa]);
        $numMesa = $stmtInfoMesa->fetchColumn();

        $mensagem = "<div class='alert alert-danger shadow fw-bold'>
                        <i class='fa-solid fa-triangle-exclamation me-2'></i> 
                        Erro: A Mesa nº {$numMesa} já está reservada para este Show! Não é permitido alocar a mesma mesa duas vezes no mesmo espetáculo.
                     </div>";
        $erro_detectado = true;
    }


    // 2. VALIDAÇÃO: BUSCAR DATA DO SHOW DETECTANDO A COLUNA CORRETA
    if (!$erro_detectado) {
        $stmtCampos = $conn->query("DESCRIBE `show`");
        $colunasShow = $stmtCampos->fetchAll(PDO::FETCH_COLUMN);
        $colunaDataDefinida = "";
        foreach (['data_show', 'data_evento', 'data'] as $opcao) {
            if (in_array($opcao, $colunasShow)) {
                $colunaDataDefinida = $opcao;
                break;
            }
        }

        if (!empty($colunaDataDefinida)) {
            $stmtShow = $conn->prepare("SELECT {$colunaDataDefinida} FROM `show` WHERE id = :id_show");
            $stmtShow->execute([':id_show' => $id_show]);
            $dataDoShowCompleta = $stmtShow->fetchColumn();

            if ($dataDoShowCompleta) {
                $dataDoShowFormatada = date('Y-m-d', strtotime($dataDoShowCompleta));

                if ($dataDaReservaFormatada > $dataDoShowFormatada) {
                    $dataShowBR = date('d/m/Y', strtotime($dataDoShowCompleta));
                    $mensagem = "<div class='alert alert-danger shadow fw-bold'>
                                    <i class='fa-solid fa-calendar-times me-2'></i> 
                                    Erro: A data de reserva já passou do show! Este show aconteceu/acontecerá em {$dataShowBR}.
                                 </div>";
                    $erro_detectado = true;
                }
            }
        }
    }

    // -----------------------------------------------------------------
    // 3. VALIDAÇÃO: VERIFICAR SE A MESA JÁ ESTÁ RESERVADA NESTA DATA
    // -----------------------------------------------------------------
    if (!$erro_detectado) {
        $sqlMesaOcupada = "SELECT COUNT(*) FROM reserva WHERE id_espaco = :id_mesa AND DATE(data_reserva) = :data_reserva AND id != :id_reserva";
        $stmtMesa = $conn->prepare($sqlMesaOcupada);
        $stmtMesa->execute([
            ':id_mesa' => $id_mesa,
            ':data_reserva' => $dataDaReservaFormatada,
            ':id_reserva' => $id_reserva
        ]);
        $mesaJaReservada = $stmtMesa->fetchColumn();

        if ($mesaJaReservada > 0) {
            $mensagem = "<div class='alert alert-danger shadow fw-bold'>
                            <i class='fa-solid fa-ban me-2'></i> 
                            Erro: Esta mesa já está selecionada/reservada para este dia! Por favor, escolha outra mesa.
                         </div>";
            $erro_detectado = true;
        }
    }

    // -----------------------------------------------------------------
    // GRAVAÇÃO NO BANCO
    // -----------------------------------------------------------------
    if (!$erro_detectado) {
        $reservaObj = new Reserva();
        
        if ($id_reserva > 0) {
            $capacidade_maxima = $reservaObj->buscarCapacidadeMesa($id_mesa);
            if ($quantidade_pessoas > $capacidade_maxima) {
                $mensagem = "<div class='alert alert-danger shadow fw-bold'><i class='fa-solid fa-triangle-exclamation me-2'></i> A mesa selecionada suporta no máximo {$capacidade_maxima} pessoas!</div>";
            } else {
                try {
                    $sql = "UPDATE reserva SET id_show = :id_show, id_espaco = :id_mesa, quantidade_pessoas = :quantidade_pessoas, 
                            data_reserva = :data_reserva, nome_cliente = :nome_cliente, telefone_cliente = :telefone_cliente WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':id_show' => $id_show,
                        ':id_mesa' => $id_mesa,
                        ':quantidade_pessoas' => $quantidade_pessoas,
                        ':data_reserva' => $data_reserva,
                        ':nome_cliente' => $nome_cliente,
                        ':telefone_cliente' => $telefone_cliente,
                        ':id' => $id_reserva
                    ]);
                    
                    header("Location: ReservaList.php");
                    exit;
                } catch (PDOException $e) {
                    $mensagem = "<div class='alert alert-danger shadow'>Erro ao atualizar: " . $e->getMessage() . "</div>";
                }
            }
        } else {
            $retorno = $reservaObj->inserir($id_show, $id_mesa, $quantidade_pessoas, $data_reserva, $nome_cliente, $telefone_cliente);
            if ($retorno['status'] === true) {
                header("Location: ReservaList.php");
                exit;
            } else {
                $mensagem = "<div class='alert alert-danger shadow fw-bold'><i class='fa-solid fa-triangle-exclamation me-2'></i> " . $retorno['erro'] . "</div>";
            }
        }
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
    select.form-control-custom option {
        background-color: #1e293b;
        color: #f8fafc;
    }
</style>

<div class="container my-5 text-white">
    <h2 class="fw-bold">
        <?php echo $id_reserva > 0 ? 'Editar' : 'Efetuar Nova'; ?> <span class="text-warning">Reserva de Mesa</span>
    </h2>
    
    <div class="my-3">
        <?php echo $mensagem; ?>
    </div>

    <form method="POST" action="" class="bg-dark p-4 rounded border border-warning shadow mt-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nome do Cliente</label>
                <input type="text" name="nome_cliente" class="form-control form-control-custom" placeholder="Ex: João Silva" value="<?php echo htmlspecialchars($nome_cliente); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Telefone de Contato</label>
                <input type="text" name="telefone_cliente" class="form-control form-control-custom" placeholder="Ex: (49) 99999-9999" value="<?php echo htmlspecialchars($telefone_cliente); ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Selecione o Show / Artista</label>
            <select name="id_show" class="form-select form-control-custom" required>
                <option value="">-- Escolha o espetáculo --</option>
                <?php foreach($shows as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo $id_show_selecionado == $s['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['artista']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Selecione a Mesa / Setor</label>
            <select name="id_espaco" class="form-select form-control-custom" required>
                <option value="">-- Escolha a mesa --</option>
                <?php foreach($mesas as $m): ?>
                    <option value="<?php echo $m['id']; ?>" <?php echo $id_mesa_selecionada == $m['id'] ? 'selected' : ''; ?>>
                        Mesa nº <?php echo $m['numero_mesa']; ?> - Setor: <?php echo htmlspecialchars($m['setor']); ?> (Máx: <?php echo $m['capacidade']; ?> pessoas)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Quantidade de Pessoas nesta Mesa</label>
            <input type="number" name="quantidade_pessoas" min="1" class="form-control form-control-custom" placeholder="Ex: 4" value="<?php echo htmlspecialchars($quantidade_pessoas); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Data da Reserva</label>
            <input type="date" name="data_reserva" class="form-control form-control-custom" value="<?php echo htmlspecialchars($data_reserva); ?>" required>
        </div>
        
        <button type="submit" class="btn btn-warning fw-bold mt-3">
            <?php echo $id_reserva > 0 ? 'Salvar Alterações' : 'Confirmar Reserva'; ?>
        </button>
        <a href="ReservaList.php" class="btn btn-secondary mt-3 ms-2">Voltar para Listagem</a>
    </form>
</div>
<?php 
if (file_exists(__DIR__ . '/../admin/footer.php')) {
    include __DIR__ . '/../admin/footer.php'; 
}
?>