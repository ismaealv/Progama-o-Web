<?php

    require_once "admin/config.inc.php";

    $sql = "SELECT * FROM carros";
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){

    echo "<h1>Carros</h1>";
?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Modelo</th>
            <th>Fabricação</th>
            <th>Marca</th>
        </tr>
    </thead>
    <tbody>
    <?php
        while($dados = mysqli_fetch_array($resultado)){
    ?>
        <tr>
            <td><?=$dados['Modelo']?></td>
            <td><?=$dados['Fabricação']?></td>
            <td><?=$dados['Marca']?></td>
        </tr>
    <?php
        }
    ?>
    </tbody>
</table>
<?php
    }else{
        echo "<h2>Nenhum carro cadastrado no momento.</h2>";
    }