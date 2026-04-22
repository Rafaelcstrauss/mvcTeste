<?php
include '../config/db.php';

function listar(){
    global $pdo;
    $sql = "SELECT * FROM produtos";
    $stmt = $pdo->query($sql);
    return $stmt -> fetchAll(PDO::FETCH_ASSOC);
}

function cadastrar($nome, $preco, $estoque){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, estoque) VALUES (:nome, :preco, :estoque)");
    $stmt -> execute([
        ':nome' => $nome,
        ':preco' => $preco,
        ':estoque' => $estoque
    ]);
}

function deletar($id){
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->bindParam(':id',  $id , PDO::PARAM_INT);
    $stmt->execute(); 
}

function findProduct($id){
    global $pdo;
    $sql = "SELECT * FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt -> execute([
        ':id' => $id
    ]);

    $Produto = $stmt -> fetch(PDO::FETCH_ASSOC);
    return $Produto;

    if(!$produto){
        echo "niggas";
        exit();
    }
}




?>