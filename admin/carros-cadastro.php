<?php

    require_once "config.inc.php";

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $Modelo = $_POST["Modelo"];
        $Fabricação = $_POST["Fabricação"];
        $Marca = $_POST["Marca"];

        $sql = "INSERT INTO carros (Modelo, Fabricação, Marca) 
            VALUES ('$Modelo', '$Fabricação', '$Marca')";

        $executa = mysqli_query($conexao, $sql);
        if($executa) {
            echo "<h2>Cadastro realizado com sucesso.</h2>";
            echo "<a href='?pg=carros-admin'>Voltar</a>";
        }else{
            echo "<h2>Erro ao cadastrar.</h2>";
            echo "<a href='?pg=carros-admin'>Voltar</a>";
        }
    }else{
        echo "<h2>Acesso negado.</h2>";
        echo "<a href='?pg=carros-admin'>Voltar</a>";
    }


