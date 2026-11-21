<?php
require_once __DIR__ .  '/../../_conn/conect.php';
require_once __DIR__ . '/../../_inc/config.php';
require_once __DIR__ . '/../../_inc/base.php';


$idAluno = $_SESSION['usuario']['alunoID'] ?? null;
   if (!$idAluno) {
        responderErro(403, 'aluno_naologado');
}

//Procura a ficha e valida se existe
$stmt = $conn->prepare("SELECT * FROM tblFicha WHERE idAluno = ? ORDER BY idFicha DESC LIMIT 1");
$stmt->execute([$idAluno]);
$ficha = $stmt->fetch(PDO::FETCH_ASSOC);

   if (!$ficha) {
     responderErro(404, 'ficha_naoencontrada');
}

// Função auxiliar: devolve erro em JSON e encerra
function responderErro(int $status, string $codigo): void {
    http_response_code($status);
    echo json_encode(['erro' => $codigo]);
    exit;
}

// 1. Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderErro(405, 'metodo_invalido');
}

  header('Content-type: application/json; charset=utf-8');
  $dadosRecebidos = file_get_contents('php://input');
  $dadosDecodificados = json_decode($dadosRecebidos, true);

// 2. JSON recebido é valido o formato

  if (json_last_error() !== JSON_ERROR_NONE || !is_array($dadosDecodificados)) {
    responderErro(400, 'json_invalido');
}

// 3. Os campos existem?
if (!isset($dadosDecodificados['idDia'], $dadosDecodificados['idMusculo'])) {
    responderErro(400, 'campos_ausentes');
}

// 4.   idMusculo é um array não vazio?
if (!is_array($dadosDecodificados['idMusculo']) || count($dadosDecodificados['idMusculo']) === 0) {
    responderErro(400, 'idMusculo_invalido');
}

// 5. Limite de tamanho (evita requisições abusivas)
if (count($dadosDecodificados['idMusculo']) > 30) {
    responderErro(400, 'musculos_demais');
}

// 9. O dia pertence ao aluno logado?
try {
    $stmt = $conn->prepare("
        SELECT idDias
        FROM tblAluno_divisao_dias dd
        INNER JOIN tblAluno_Divisao ad ON dd.idDivisao_Aluno = ad.idDivisao_Aluno
        WHERE dd.idAlunoDivisaoDia = ? AND ad.idAluno = ?
    ");
    $stmt->execute([$dadosDecodificados['idDia'], $idAluno]);

    if (!$stmt->fetchColumn()) {
        responderErro(403, 'dia_nao_pertence_ao_aluno');
    }
} catch (PDOException $e) {
    error_log('Erro em buscarExercicios: ' . $e->getMessage());
    responderErro(500, 'erro_banco');
}


//Buscando exercicios no banco relacionados ao que foi marcado na ficha técnica:

try {
    // 1. Ficha mais recente do aluno (nível e objetivo, em texto)
    $stmt = $conn->prepare("SELECT idFicha, ficNivel, ficObjetivo
                            FROM tblFicha
                            WHERE idAluno = ?
                            ORDER BY idFicha DESC LIMIT 1");
    $stmt->execute([$idAluno]);
    $ficha = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ficha) {
        responderErro(404, 'ficha_naoencontrada');
    }

    // 2. Monta a consulta principal
    $phMusc = implode(',', array_fill(0, count($dadosDecodificados['idMusculo']), '?'));

    $sql = "
        SELECT
            e.idExercicio,
            e.exe_Nome,
            e.exe_Instrucao,
            e.exe_Imagem,
            e.exe_Gif,
            n.niv_Nome,
            GROUP_CONCAT(DISTINCT m.muscNome      ORDER BY m.muscNome      SEPARATOR '||') AS musculos,
            GROUP_CONCAT(DISTINCT o.objNome       ORDER BY o.objNome       SEPARATOR '||') AS objetivos,
            GROUP_CONCAT(DISTINCT eq.equi_Nome    ORDER BY eq.equi_Nome    SEPARATOR '||') AS equipamentos
        FROM tblExercicio e
        INNER JOIN tblNivel n ON n.idNivel = e.idNivel
        INNER JOIN tblExercicio_Musculo em ON em.idExercicio = e.idExercicio
        INNER JOIN tblMusculo m ON m.idMusculo = em.idMusculo
        INNER JOIN tblExercicio_Objetivo eo ON eo.idExercicio = e.idExercicio
        INNER JOIN tblObjetivo o ON o.idObjetivo = eo.idObjetivo
        LEFT  JOIN tblEquipamento_Exercicio ee ON ee.idExercicio = e.idExercicio
        LEFT  JOIN tblEquipamento eq ON eq.idEquipamento = ee.idEquipamento
        WHERE n.niv_Nome = ?
          AND e.idExercicio IN (
                SELECT idExercicio FROM tblExercicio_Objetivo eo2
                INNER JOIN tblObjetivo o2 ON o2.idObjetivo = eo2.idObjetivo
                WHERE o2.objNome = ?
          )
          AND e.idExercicio IN (
                SELECT idExercicio FROM tblExercicio_Musculo
                WHERE idMusculo IN ($phMusc)
          )
          AND NOT EXISTS (
                SELECT 1
                FROM tblExercicio_Limitacao el
                INNER JOIN tblAluno_Lesao al ON al.idLesao = el.idLesao
                WHERE el.idExercicio = e.idExercicio
                  AND al.idAluno = ?
          )
        GROUP BY e.idExercicio
        ORDER BY e.exe_Nome ASC
        LIMIT 50
    ";

    $params = array_merge(
        [$ficha['ficNivel'], $ficha['ficObjetivo']],
        $dadosDecodificados['idMusculo'],
        [$idAluno]
    );

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $exercicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Transforma as strings concatenadas em arrays
    foreach ($exercicios as &$ex) {
        foreach (['musculos', 'objetivos', 'equipamentos'] as $campo) {
            $ex[$campo] = $ex[$campo] ? explode('||', $ex[$campo]) : [];
        }
    }
    unset($ex);

    echo json_encode(['ok' => true, 'idDia' => $dadosDecodificados['idDia'], 'exercicios' => $exercicios]);
    exit;

} catch (PDOException $e) {
    error_log('Erro em buscarExercicios: ' . $e->getMessage());
    responderErro(500, 'erro_banco');
}

/*echo json_encode([
    'ok'         => true,
    'idDia'      => $dadosDecodificados['idDia'],
    'idsMusculo' => $dadosDecodificados['idMusculo']
]);
exit;
*/


?>