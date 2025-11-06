<?php
    require_once "config.inc.php";
    $id = $_GET['id'];
    $sql = "SELECT * FROM carros WHERE id = '$id'";
    $resultado = mysqli_query($conexao, $sql);
    if(mysqli_num_rows($resultado) > 0){
        $carros = mysqli_fetch_array($resultado);


?>

<h2>Cadastro de Carros</h2>
<form action="?pg=clientes-alterar" method="post">
    <input type="hidden" name="id" value="<?=$carros['id']?>">
    <label>Modelo:</label>
    <input type="text" name="Modelo" value="<?=$carros['Modelo']?>"><br>
    <label>Fabricação:</label>
    <input type="text" name="Fabricação" value="<?=$carros['Fabricação']?>"><br>
    <label>Marca:</label>
    <input type="text" name="Marca" value="<?=$cliente['Marca']?>"><br>

    <input type="submit" value="Alterar Carro">
</form>

<?php
    }else{
        echo "<h2>Nenhum Carro cadastrado!</h2>";
    }
?>