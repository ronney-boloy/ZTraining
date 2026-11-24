<?php

require_once __DIR__ . '/../../_conn/conect.php';
require_once __DIR__ . '/../../_inc/config.php';
require_once __DIR__ . '/../../_inc/base.php';


header('Content-Type: application/json; charset=utf-8');

// Função auxiliar: devolve erro em JSON e encerra
function responder(int $status, string $codigo): void {
    http_response_code($status);
    echo json_encode(['erro' => $codigo]);
    exit;
}


//Erros devolvidos em formato de JSON
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405,  'Método não permitido.');
}

$idAluno = $_SESSION['usuario']['alunoID'] ?? null;

if (!$idAluno) {
    responder(401,  'Aluno não autenticado.');
}

// Recebe o JSON enviado pelo JavaScript
$dados = json_decode(file_get_contents('php://input'), true);

if (!is_array($dados)) {
    responder(400, 'JSON inválido.');
}

$idTreino = filter_var(
    $dados['idTreino'] ?? null,
    FILTER_VALIDATE_INT  
);

$observacao = $dados['observacao'] ?? '';

if (!$idTreino || $idTreino <= 0) {
    responder(400, 'Treino inválido.');
}

if (!is_string($observacao) ||
    mb_strlen($observacao, 'UTF-8') > 150) {
    responder(400, 'Observação inválida.');
}

$observacao = trim($observacao); //Limpa espaços em branco

try {

    // Verifica se o treino pertence ao aluno
    $sqlVerificar = "
        SELECT idTreino
        FROM tblTreino
        WHERE idTreino = ?
          AND idAluno = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sqlVerificar);
    $stmt->execute([$idTreino, $idAluno]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        responder(404,  'Treino não encontrado.');
    }

    // Impede registrar duas vezes o mesmo treino
    $sqlDuplicado = "
        SELECT idRegistro
        FROM tblRegistroTreino
        WHERE idAluno = ?
          AND idTreino = ?
          AND regStatus = 'finalizado'
        LIMIT 1
    ";

    $stmt = $conn->prepare($sqlDuplicado);
    $stmt->execute([$idAluno, $idTreino]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        responder(409,  'Este treino já foi finalizado.');
    }

    // Insere o registro de finalização
    $sqlInserir = "
        INSERT INTO tblRegistroTreino
            (idAluno, idTreino, regObservacao, regStatus)
        VALUES
            (?, ?, ?, 'finalizado')
    ";

    $stmt = $conn->prepare($sqlInserir);

    $stmt->execute([
        $idAluno,
        $idTreino,
        $observacao
    ]);

   echo json_encode ([
        'sucesso' => true,
        'mensagem' => "Treino finalizado com sucesso!"
    ]);

} catch (PDOException $e) {

    error_log('Erro ao finalizar treino: ' . $e->getMessage());

    responder(500, 'Erro ao salvar a finalização.');
}