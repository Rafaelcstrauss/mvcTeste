<?php
require '../models/crud.php';

function Lista(){
    $lista = listar();

    if(!$lista){
        echo "Não tem itens";
        return [];
    }

    else
        return $lista;
}

function Produto($nome, $preco, $estoque){
    if(!is_numeric($nome)){
        if(is_string($preco || $estoque)){
            echo "String não podeeeeee";
            die;
        }
        else
            cadastrar($nome, $preco, $estoque);
            echo "foi carambolas: " . $nome;
    }
    else{
        echo "Nome deve ser string";
        die;
    }
}

function deletarProduto($id){
    $coisa = findProduct($id);

    if($coisa){
        deletar($id);
        echo "Foi caralho";
    }
    else{
        echo "Não foi :(";
        die;
    }

}


?>