<?php
session_start();
include 'header.php';
if (!isset($_SESSION['usuario'])) {
    echo "<div class='container'><p>Você precisa estar logado para acessar esta página.</p></div>";
    exit;
}
?>
<div class="container">
  <h2>Empréstimos</h2>
</div>
