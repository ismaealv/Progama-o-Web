<?php
require_once "config.inc.php";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Modelo = $_POST["Modelo"];
    $Fabricação = $_POST["Fabricação"];
    $Marca = $_POST["Marca"];
    $id = $_POST["id"];

    $sql = "UPDATE carros SET 
            Modelo = '$Modelo',
            Fabricação = '$Fabricação',
            Marca = '$Marca'
            WHERE id = '$id'";

    $executa = mysqli_query($conexao, $sql);
    if($executa) {
        echo "<h2>Alteração realizada com sucesso.</h2>";
        echo "<a href='?pg=carros-admin'>Voltar</a>";
    }else{
        echo "<h2>Erro ao alterar cadastro.</h2>";
        echo "<a href='?pg=carros-admin'>Voltar</a>";
    }
}else{
    echo "<h2>Acesso negado.</h2>";
    echo "<a href='?pg=carros-admin'>Voltar</a>";
}



