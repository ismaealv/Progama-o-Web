<?php

    require_once "config.inc.php";

    echo "<a href='?pg=carros-form'>Cadastrar Carros</a>";

    echo "<h1>Lista de Carros</h1>";

    $sql = "SELECT * FROM carros";
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){
        while($dados = mysqli_fetch_array($resultado)){
            echo "ID: ".$dados['id']."<br>";
            echo "Modelo: ".$dados['Modelo']."<br>";
            echo "Fabricação: ".$dados['Fabricação']."<br>";
            echo "Marca: ".$dados['Marca']."<br>";
            echo " <a href='?pg=carros-form-alterar&id=$dados[id]'>Editar</a>";
            echo "| <a href='?pg=carros-excluir&id=$dados[id]'>Excluir</a>";
            echo "<hr>";
        }
    }else{
        echo "<h3>Modelo não encontrado!</h3>";
    }

?>
