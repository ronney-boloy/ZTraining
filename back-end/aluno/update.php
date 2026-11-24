<?php

require_once __DIR__ . '/../../_conn/conect.php';
require_once __DIR__ . '/../../_inc/config.php';
require_once __DIR__ . '/../../_inc/base.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
try {


//vai me dizer as informações do usuário
$usuario = $_SESSION['usuario'];

//vai pegar o id do usuário
$idUsuario = $usuario['id'];
//vai pegar o id do aluno()
$idAluno   = $usuario['alunoID'];

$idFicha = $_POST['idFicha'];

//coleta o que foi colocado pelo usuário
$peso = $_POST['peso'];
$altura = $_POST['altura'];
$objetivo = $_POST['objetivo'];
$nivel = $_POST['nivel'];
$dias = $_POST['dias'];
$duracao = $_POST['duracao'];
$divisao = $_POST['divisao'];
$lesoes = $_POST['lesoes'] ?? [];
$idFicha = $_POST['idFicha'];


$query = $conn->prepare("UPDATE tblFicha SET
        ficPeso = ?,
        ficAltura = ?,
        ficNivel = ?,
        ficObjetivo = ?,
        ficTmpTreino = ?
    WHERE idFicha = ? AND idAluno = ?");

$query->bindValue(1, $peso);
$query->bindValue(2, $altura);
$query->bindValue(3, $nivel);
$query->bindValue(4, $objetivo);
$query->bindValue(5, $duracao);
$query->bindValue(6, $idFicha);
$query->bindValue(7, $idAluno);
$query->execute();

// ocorre a exclusão pois o aluno pode querer selecionar uma a mais ou uma a menos
$sqlDias = $conn->prepare("DELETE FROM tblficha_dias WHERE idFicha = ?");
$sqlDias->bindValue(1, $idFicha);
$sqlDias->execute();

//insere as novas esscolhas
$sqlDias = $conn->prepare("INSERT INTO tblficha_dias (idFicha, idDias) VALUES (?, ?)");

foreach ($dias as $dia) {
    $sqlDias->bindValue(1, $idFicha);
    $sqlDias->bindValue(2, $dia);
    $sqlDias->execute();
}

//faz o update da divisão, como acontece em tabelas diferentes fiz em trechos diferentes
$sqlDivisao = $conn->prepare("UPDATE tblAluno_Divisao SET idDivisao = ? WHERE idAluno = ?");

$sqlDivisao->bindValue(1, $divisao);
$sqlDivisao->bindValue(2, $idAluno);
$sqlDivisao->execute();

//as lesões ocorre o msm que os dias
$sqlLesoes = $conn->prepare("DELETE FROM tblAluno_Lesao WHERE idAluno = ?");

$sqlLesoes->bindValue(1, $idAluno);
$sqlLesoes->execute();

$sqlLesoes = $conn->prepare("INSERT INTO tblAluno_Lesao (idAluno, idLesao) VALUES (?, ?)");

foreach ($lesoes as $lesao) {
    $sqlLesoes->bindValue(1, $idAluno);
    $sqlLesoes->bindValue(2, $lesao);
    $sqlLesoes->execute();
}

redirecionarComSucesso('aluno/dashboard.php', 'ficha_atualizada');
exit;

}catch (PDOException $e) {
    redirecionarComErro('aluno/ficha.php' , 'erro_aoatualizar');
    exit;

}

?>