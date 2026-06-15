<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Gestão | Guri's Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos base do Painel */
        body { background-color: #212529; color: #fff; }
        .text-warning { color: #ffc107 !important; }
        .btn-warning { background-color: #ffc107; color: #000; font-weight: bold; }
        .navbar-brand { font-weight: bold; color: #ffc107 !important; }
        .card { background-color: #0b0c10; border: 1px solid #333; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary py-3">
    <div class="container">
        <a class="navbar-brand" href="../admin/index.php">GURI'S CLUB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuGuris">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuGuris">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="../admin/index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="../show/ShowList.php">Shows</a></li>
                <li class="nav-item"><a class="nav-link" href="../espaco/EspacoList.php">Mesas</a></li>
                <li class="nav-item"><a class="nav-link" href="../usuario/UsuarioList.php">Usuários</a></li>
                <li class="nav-item"><a class="nav-link" href="../reserva/ReservaList.php">Reservas</a></li>

                <a href="/projeto_comedy_club/site/usuario/logout.php" class="btn btn-danger fw-bold ms-3">Sair do Sistema</a>
            </ul>
        </div>
    </div>
</nav>