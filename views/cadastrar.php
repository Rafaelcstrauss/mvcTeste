

<?php
    require '../controll/arquivo.php';

    if($_POST){
    Produto($_POST['nome'], $_POST['preco'], $_POST['estoque']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<div class="form-container">
  <h2>Cadastrar Produto</h2>

  <form method="post">
    <input type="text" name="nome" placeholder="Nome do produto" required>
    <input type="number" name="preco" placeholder="Preço" required>
    <input type="number" name="estoque" placeholder="Estoque" required>
    <input type="submit" value="Cadastrar">
  </form>

  <a href="lista.php" class="link">← Voltar para lista</a>
</div>
</body>
</html>