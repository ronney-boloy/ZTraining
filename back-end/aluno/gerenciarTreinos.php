<?php

require_once __DIR__ . '/../../_inc/config.php';
require_once __DIR__ . '/../../_conn/conect.php';
require_once __DIR__ . '/../../_inc/base.php';

// Usa o ID da sessão para limitar o acesso aos treinos do próprio aluno.
$idAluno = (int) ($_SESSION['usuario']['alunoID'] ?? 0);

if ($idAluno <= 0) {
    header('Location: ' . rtrim(BASE_URL, '/') . '/login.php');
    exit;
}

$urlPagina = rtrim(BASE_URL, '/') . '/aluno/editarTreinos.php';

$_SESSION['token_editar_treinos'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['token_editar_treinos'];

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Prepara e executa SQL usando a conexão que o projeto já carrega.
function consultarTreinos(PDO $conn, string $sql, array $parametros = []): PDOStatement
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($parametros);
    return $stmt;
}

// Guarda a mensagem e redireciona para evitar reenvio ao atualizar a tela.
function voltarParaTreinos(string $url, string $tipo, string $mensagem): void
{
    $_SESSION['alerta_editar_treinos'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem,
    ];

    header('Location: ' . $url, true, 303);
    exit;
}

// Processa os formulários antes de carregar o HTML.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenEnviado = $_POST['token'] ?? '';
    $acao = $_POST['acao'] ?? '';
    $idTreino = filter_input(INPUT_POST, 'idTreino', FILTER_VALIDATE_INT);

    if (!is_string($tokenEnviado) || !hash_equals($token, $tokenEnviado)) {
        voltarParaTreinos($urlPagina, 'danger', 'Atualize a página e tente novamente.');
    }

    if ($idTreino <= 0 || !in_array($acao, ['salvar', 'remover', 'excluir'], true)) {
        voltarParaTreinos($urlPagina, 'danger', 'Treino ou ação inválida.');
    }

    $urlRetorno = $urlPagina . '?idTreino=' . $idTreino;

    try {
        $conn->beginTransaction();

        // Confere o dono do treino e bloqueia a linha até salvar a alteração.
        $treino = consultarTreinos($conn, '
            SELECT idTreino FROM tblTreino
            WHERE idTreino = ? AND idAluno = ?
            FOR UPDATE
        ', [$idTreino, $idAluno])->fetchColumn();

        if ($treino === false) {
            $urlRetorno = $urlPagina;
            throw new DomainException('Treino não encontrado.');
        }

        if ($acao === 'excluir') {
            // O DER usa exclusão em cascata. Protege os registros do histórico.
            $historico = consultarTreinos($conn, '
                SELECT idRegistro FROM tblRegistroTreino
                WHERE idTreino = ?
                LIMIT 1 FOR UPDATE
            ', [$idTreino])->fetchColumn();

            if ($historico !== false) {
                throw new DomainException('Este treino tem histórico e não pode ser excluído.');
            }

            consultarTreinos($conn, '
                DELETE FROM tblTreino WHERE idTreino = ? AND idAluno = ?
            ', [$idTreino, $idAluno]);

            $mensagem = 'Treino excluído.';
            $urlRetorno = $urlPagina;
        } else {
            // O valor 0 significa adicionar. Um ID positivo indica um vínculo existente.
            $idVinculo = filter_input(INPUT_POST, 'idVinculo', FILTER_VALIDATE_INT);

            if (!is_int($idVinculo) || $idVinculo < 0 || ($acao === 'remover' && $idVinculo === 0)) {
                throw new DomainException('Selecione um exercício do treino.');
            }

            if ($idVinculo > 0) {
                $vinculo = consultarTreinos($conn, '
                    SELECT idTreino_Exercicio FROM tblTreino_Exercicio
                    WHERE idTreino_Exercicio = ? AND idTreino = ?
                    FOR UPDATE
                ', [$idVinculo, $idTreino])->fetchColumn();

                if ($vinculo === false) {
                    throw new DomainException('Esse exercício não pertence ao treino.');
                }
            }

            if ($acao === 'remover') {
                // Exclui apenas o vínculo com o treino.
                consultarTreinos($conn, '
                    DELETE FROM tblTreino_Exercicio
                    WHERE idTreino_Exercicio = ? AND idTreino = ?
                ', [$idVinculo, $idTreino]);

                $mensagem = 'Exercício removido.';
            } else {
                $idExercicio = filter_input(INPUT_POST, 'idExercicio', FILTER_VALIDATE_INT);

                $existe = $idExercicio > 0 && consultarTreinos($conn, "
                    SELECT idExercicio FROM tblExercicio
                    WHERE idExercicio = ? AND TRIM(exe_Nome) <> ''
                ", [$idExercicio])->fetchColumn() !== false;

                if (!$existe) {
                    throw new DomainException('Selecione um exercício do catálogo.');
                }

                // Na troca, a própria linha fica fora da verificação de duplicidade.
                $duplicado = consultarTreinos($conn, '
                    SELECT idTreino_Exercicio FROM tblTreino_Exercicio
                    WHERE idTreino = ? AND idExercicio = ? AND idTreino_Exercicio <> ?
                    LIMIT 1
                ', [$idTreino, $idExercicio, $idVinculo])->fetchColumn();

                if ($duplicado !== false) {
                    throw new DomainException('Esse exercício já está no treino.');
                }

                if ($idVinculo === 0) {
                    // O banco exige um valor para treDescanso.
                    consultarTreinos($conn, '
                        INSERT INTO tblTreino_Exercicio (idTreino, idExercicio, treDescanso)
                        VALUES (?, ?, 0)
                    ', [$idTreino, $idExercicio]);

                    $mensagem = 'Exercício adicionado.';
                } else {
                    // Atualiza somente o exercício. Os demais campos ficam na mesma linha.
                    consultarTreinos($conn, '
                        UPDATE tblTreino_Exercicio SET idExercicio = ?
                        WHERE idTreino_Exercicio = ? AND idTreino = ?
                    ', [$idExercicio, $idVinculo, $idTreino]);

                    $mensagem = 'Exercício trocado.';
                }
            }
        }

        $conn->commit();
        voltarParaTreinos($urlRetorno, 'success', $mensagem);
    } catch (PDOException | DomainException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        if ($e instanceof DomainException) {
            voltarParaTreinos($urlRetorno, 'danger', $e->getMessage());
        }

        error_log('Erro em editarTreinos: ' . $e->getMessage());
        voltarParaTreinos($urlRetorno, 'danger', 'Não foi possível salvar a alteração.');
    }
}

// Prepara os dados que a página vai exibir.
$alerta = $_SESSION['alerta_editar_treinos'] ?? null;
unset($_SESSION['alerta_editar_treinos']);

$idSelecionado = filter_input(INPUT_GET, 'idTreino', FILTER_VALIDATE_INT);
$treinos = [];
$treinoSelecionado = null;
$exercicios = [];
$catalogo = [];
$erroConsulta = null;

try {
    $treinos = consultarTreinos($conn, '
        SELECT t.idTreino, t.treNome, adi.letra, d.diaNome
        FROM tblTreino t
        LEFT JOIN tblAluno_divisao_dias adi
            ON adi.idAlunoDivisaoDia = t.idAlunoDivisaoDia
        LEFT JOIN tblDias d ON d.idDias = adi.idDias
        WHERE t.idAluno = ?
        ORDER BY t.idTreino DESC
    ', [$idAluno])->fetchAll(PDO::FETCH_ASSOC);

    // Só abre o editor se o treino estiver na lista do aluno.
    foreach ($treinos as $treino) {
        if ((int) $treino['idTreino'] === $idSelecionado) {
            $treinoSelecionado = $treino;
            break;
        }
    }

    if ($treinoSelecionado !== null) {
        $exercicios = consultarTreinos($conn, '
            SELECT te.idTreino_Exercicio, e.exe_Nome
            FROM tblTreino_Exercicio te
            INNER JOIN tblTreino t ON t.idTreino = te.idTreino
            LEFT JOIN tblExercicio e ON e.idExercicio = te.idExercicio
            WHERE te.idTreino = ? AND t.idAluno = ?
            ORDER BY te.idTreino_Exercicio
        ', [$idSelecionado, $idAluno])->fetchAll(PDO::FETCH_ASSOC);

        $catalogo = consultarTreinos($conn, "
            SELECT idExercicio, exe_Nome FROM tblExercicio
            WHERE TRIM(exe_Nome) <> ''
            ORDER BY exe_Nome, idExercicio
        ")->fetchAll(PDO::FETCH_ASSOC);
    } elseif (isset($_GET['idTreino'])) {
        $erroConsulta = 'Treino não encontrado. Escolha um da lista.';
    }
} catch (PDOException $e) {
    error_log('Erro ao carregar treinos: ' . $e->getMessage());
    $erroConsulta = 'Não foi possível carregar os dados.';
    $treinoSelecionado = null;
}