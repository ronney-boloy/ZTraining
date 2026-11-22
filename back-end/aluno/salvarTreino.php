<?php
require_once __DIR__ . '/../../_conn/conect.php';
require_once __DIR__ . '/../../_inc/config.php';
require_once __DIR__ . '/../../_inc/base.php';

header('Content-Type: application/json; charset=utf-8');

$idAluno = $_SESSION['usuario']['alunoID'] ?? null;
$dadosJSON = json_decode(file_get_contents('php://input'), true);

$nome = trim($dadosJSON['nome'] ?? '');
$dias = $dadosJSON['dias'] ?? []; //Guarda os dias que o treino possui

//1° Validação
if (!$idAluno || $nome === '' || empty($dias)) {
    echo json_encode(['ok' => false, 'erro' => 'Dados inválidos.']);
    exit;
}

try {
    $conn->beginTransaction();

    // Ficha mais recente do aluno
    $stmtFicha = $conn->prepare("SELECT idFicha FROM tblFicha WHERE idAluno = ? ORDER BY idFicha DESC LIMIT 1");
    $stmtFicha->execute([$idAluno]);
    $idFicha = $stmtFicha->fetchColumn();

    foreach ($dias as $dia) {
        $idAlunoDivisaoDia = (int) $dia['idAlunoDivisaoDia'];

        // Pega o dia da semana e a letra (A, B, C...) desse dia de treino
        $stmt = $conn->prepare("SELECT idDias, letra FROM tblAluno_divisao_dias WHERE idAlunoDivisaoDia = ?");
        $stmt->execute([$idAlunoDivisaoDia]);
        $infoDia = $stmt->fetch(PDO::FETCH_ASSOC);

        // 1) tblTreino
        $stmt = $conn->prepare(
            "INSERT INTO tblTreino (idAluno, idFicha, idAlunoDivisaoDia, treNome, treStatus, treDataCriacao, treDataInicio, treDataFim )
             VALUES (?, ?, ?, ?, 'ativo', CURDATE(), CURDATE(), null)"
        );
        $stmt->execute([$idAluno, $idFicha, $idAlunoDivisaoDia, $nome . ' - ' . $infoDia['letra']]);
        $idTreino = $conn->lastInsertId();

        // 2) tblTreino_Dias
        $stmt = $conn->prepare("INSERT INTO tblTreino_Dias (idTreino, idDias) VALUES (?, ?)");
        $stmt->execute([$idTreino, $infoDia['idDias']]);

        // 3) tblTreino_Exercicio (um insert por exercício)
        $stmt = $conn->prepare(
            "INSERT INTO tblTreino_Exercicio (idTreino, idExercicio, treSeries, treRepeticoes, treCarga, treDescanso)
             VALUES (?, ?, 3, 12, '', 60)"
        );
        foreach ($dia['exercicios'] as $idExercicio) {
            $stmt->execute([$idTreino, (int) $idExercicio]);
        }
    }

    $conn->commit();
    echo json_encode(['ok' => true]);

} catch (PDOException $e) {
    $conn->rollBack();
    error_log('Erro ao salvar treino: ' . $e->getMessage());
    echo json_encode(['ok' => false, 'erro' => 'Erro ao salvar no banco.']);
}