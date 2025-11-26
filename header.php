<?php session_start(); ?>
<link rel="stylesheet" href="style.css">
<header>
  <nav>
    <a href="index.php">Início</a>

    <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'funcionario') : ?>
      <a href="filmes.php">Filmes</a>
      <a href="reservas.php">Reservas</a>
      <a href="emprestimos.php">Empréstimos</a>
      <a href="catalogo.php">Catálogo</a>

    <?php elseif (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'cliente') : ?>
      <a href="reservas.php">Reservas</a>
      <a href="emprestimos.php">Empréstimos</a>
      <a href="catalogo.php">Catálogo</a>

    <?php else : ?>
      <a href="catalogo.php">Catálogo</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuario'])) : ?>
      <a href="logout.php">Sair</a>
    <?php else: ?>
      <a href="login.php">Entrar</a>
    <?php endif; ?>
  </nav>
</header>
