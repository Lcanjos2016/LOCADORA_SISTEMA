<?php
session_start();
include 'header.php';
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'funcionario') {
    echo "<div class='container'><p>Acesso restrito. Apenas funcionários podem acessar esta página.</p></div>";
    exit;
}
?>
<div class="container">
  <h2>Gerenciar Filmes</h2>
</div>
