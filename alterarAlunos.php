<?php
include "util.php";

$conn = conecta();

$id = $_GET['id'];

$sql = "SELECT * FROM alunos WHERE id = :id";

$consulta = $conn->prepare($sql);
$consulta->bindParam(":id", $id);
$consulta->execute();

$aluno = $consulta->fetch(PDO::FETCH_ASSOC);
?>

<form action="updateAlunos.php" method="POST">

    <input type="hidden" name="id"
           value="<?php echo $aluno['id']; ?>">

    
    <input type="text" name="nome"
           value="<?php echo $aluno['nome']; ?>">
    <br><br>

    Email:
    <input type="text" name="email"
           value="<?php echo $aluno['email']; ?>">
    <br><br>

    Idade:
    <input type="number" name="idade"
           value="<?php echo $aluno['idade']; ?>">
    <br><br>

    <input type="submit" value="Atualizar">

</form>