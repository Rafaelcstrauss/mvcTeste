<?php
include '../controll/arquivo.php';

if($_GET){
    $id = $_GET['id_produto'];
    deletarProduto($id);
    header('Location: lista.php');
}



?>