<?php
require '../controll/arquivo.php';
$prod = Lista();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
 <div class="container">
<?php foreach($prod as $produto):?>
  <div class="produto">
    <div class="produto__nome"><?= $produto['nome'] ?></div>
    <div class="produto__acoes">
      <a href="deletar.php?id_produto=<?= $produto['id'];?>">Deletar</a>
    </div>
  </div>
<?php endforeach?>

<a class="cadastro" href="cadastrar.php">Cadastro</a>
</div>
</body>
</html>