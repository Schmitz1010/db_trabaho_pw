<?php
require_once 'Show.class.php';
$showObj = new Show();

$id = isset($_GET['id']) ? $_GET['id'] : null;
$error = '';

$titulo = ''; $artista = ''; $data_show = ''; $hora_show = ''; $descricao = '';

if ($id) {
    $dados = $showObj->buscarPorId($id);
    if ($dados) {
        $titulo = $dados['titulo'];
        $artista = $dados['artista'];
        $data_show = $dados['data_show'];
        $hora_show = $dados['hora_show'];
        $descricao = $dados['descricao'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo']);
    $artista = trim($_POST['artista']);
    $data_show = trim($_POST['data_show']);
    $hora_show = trim($_POST['hora_show']);
    $descricao = trim($_POST['descricao']);

    if (empty($titulo) || empty($artista) || empty($data_show) || empty($hora_show) || empty($descricao)) {
        $error = "Por favor, preencha todos os campos obrigatórios!";
    } else {
        if ($id) {
            $showObj->editar($id, $titulo, $artista, $data_show, $hora_show, $descricao);
        } else {
            $showObj->inserir($titulo, $artista, $data_show, $hora_show, $descricao);
        }
        header("Location: ShowList.php");
        exit;
    }
}

include '../admin/header.php';
?>

<style>
    /* Centraliza a paleta de cores idêntica ao modelo solicitado */
    :root {
        --bg-input: #1e293b;           /* Azul ardósia escuro */
        --border-input: #475569;       /* Borda sutil */
        --text-input: #f8fafc;         /* Texto claro */
        --bg-input-focus: #0f172a;     /* Fundo ainda mais escuro no foco */
        --border-input-focus: #ffc107; /* Amarelo ouro ao focar */
        --placeholder-color: #64748b;  /* Cor do texto de exemplo */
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
        <?php echo $id ? 'Editar' : 'Cadastrar'; ?> <span class="text-warning">Show / Evento</span>
    </h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-dark p-4 rounded border border-warning shadow mt-4">
        
        <div class="mb-3">
            <label class="form-label fw-bold">Título do Show</label>
            <input type="text" name="titulo" class="form-control form-control-custom" placeholder="Ex: Especial de Ano Novo" value="<?php echo htmlspecialchars($titulo); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Artista / Stand-up Comedian</label>
            <input type="text" name="artista" class="form-control form-control-custom" placeholder="Ex: Nome do Humorista" value="<?php echo htmlspecialchars($artista); ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Data do Show</label>
                <input type="date" name="data_show" class="form-control form-control-custom" value="<?php echo htmlspecialchars($data_show); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Horário</label>
                <input type="time" name="hora_show" class="form-control form-control-custom" value="<?php echo htmlspecialchars($hora_show); ?>" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Descrição / Detalhes</label>
            <textarea name="descricao" class="form-control form-control-custom" rows="4" placeholder="Escreva brevemente os detalhes do evento..." required><?php echo htmlspecialchars($descricao); ?></textarea>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-warning fw-bold">Salvar Evento</button>
            <a href="ShowList.php" class="btn btn-secondary ms-2">Voltar</a>
        </div>
    </form>
</div>

<?php include '../admin/footer.php'; ?>