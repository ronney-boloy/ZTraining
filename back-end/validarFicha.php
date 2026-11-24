<?php

require_once __DIR__ .'/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require __DIR__ .'/../_inc/base.php';

function voltarParaFichaComErro(string $codigo): void
{
    $_SESSION['erro_ficha'] = $codigo;
    header('Location: ' . rtrim(BASE_URL, '/') . '/aluno/fichaTecnica.php', true, 303);
    exit;
}

//VERIFICAÇÃO DE AUTENTICAÇÃO

//Meus ids vem daa chave usuario que foi gravada o lloginn nela no aarquvio validarLogin
if (!isset($_SESSION['usuario']['id']) || !isset($_SESSION['usuario']['alunoID'])) {
    // Redireciona para o login caso a sessão tenha expirado ou não exista
    redirecionarComErro('login.php', 'sessao_expirada');
    exit;
}

$idUsuario = $_SESSION['usuario']['id'];
$idAluno   = $_SESSION['usuario']['alunoID'];

//Recebimento dos dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //Filtragem doss dados
    $filtrosRecebidos = [
        'objetivo' => FILTER_SANITIZE_SPECIAL_CHARS, // Texto 'emagrecimento', 'hipertrofia'
        'nivel'    => FILTER_SANITIZE_SPECIAL_CHARS, // Texto  'iniciante', 'avancado'
        'duracao'  => FILTER_SANITIZE_SPECIAL_CHARS, // Texto ou número do tempo de treino

        'peso' => [
            'filter' => FILTER_SANITIZE_NUMBER_FLOAT, // Aceita números com ponto/vírgula
            'flags'  => FILTER_FLAG_ALLOW_FRACTION | FILTER_FLAG_ALLOW_THOUSAND,  //Remove ponnto e virgula para eu fazer o replace na validação a seguir
        ],

        'altura' => [
            'filter' => FILTER_SANITIZE_NUMBER_FLOAT,
            'flags'  => FILTER_FLAG_ALLOW_FRACTION,
        ],

        'dias' => [
            'filter' => FILTER_SANITIZE_SPECIAL_CHARS,   //Valida ou Limpa
            'flags'  => FILTER_REQUIRE_ARRAY, //Avisa ao PHP quee o valor recebido o HTML é um array
        ],

        'divisao' => [
            'flags'  => FILTER_REQUIRE_ARRAY,
            'filter' => FILTER_SANITIZE_SPECIAL_CHARS,
        ],

        'lesoes' => [
            'filter' => FILTER_SANITIZE_SPECIAL_CHARS,
            'flags'  => FILTER_REQUIRE_ARRAY,
        ]
    ];

    $dadosRecebidos = filter_input_array(INPUT_POST, $filtrosRecebidos);

    if (!is_array($dadosRecebidos) || in_array(false, $dadosRecebidos, true)) {
        voltarParaFichaComErro('dados_invalidos');
    }

    // Pega os valores e trata possíveis nulos/espaços
    $peso              = str_replace(',', '.', trim($dadosRecebidos['peso'] ?? ''));
    $altura            = trim($dadosRecebidos['altura'] ?? '');
    $objetivo          = trim($dadosRecebidos['objetivo'] ?? '');
    $nivel             = trim($dadosRecebidos['nivel'] ?? '');
    $tmpTreino         = trim($dadosRecebidos['duracao'] ?? '');
    $dias              = $dadosRecebidos['dias'] ?? [];
    $divisao           = $dadosRecebidos['divisao'] ?? [];
    $lesoesSelecionadas = $dadosRecebidos['lesoes'] ?? [];

    // Salva os dados na sessão para preencher o formulário novamente em caso de erro
    $_SESSION['old_ficha'] = [
        'peso'     => $peso,
        'altura'   => $altura,
        'objetivo' => $objetivo,
        'nivel'    => $nivel,
        'duracao'  => $tmpTreino,
        'dias'     => $dias,
        'divisao'  => $divisao,
        'lesoes'   => $lesoesSelecionadas,
    ];

    // 1. Validação de campos obrigatórios que estão vazios
    if ($peso === '' || $altura === '' || $objetivo === '' || $nivel === ''
        || $tmpTreino === '' || $dias === [] || $divisao === []) {
        voltarParaFichaComErro('campos_vazios');
    }

    // 2. Validação do Peso (numérico e faixa aceitável entre 20 e 300 kg)
    if (!is_numeric($peso) || $peso < 20 || $peso > 300) {
        voltarParaFichaComErro('peso_invalido');
    }

    // 3. Validação da Altura (número inteiro e faixa aceitável entre 100 e 220 cm)
    if (filter_var($altura, FILTER_VALIDATE_INT) === false || $altura < 100 || $altura > 220) {
        voltarParaFichaComErro('altura_invalida');
    }

    // 4. Validação do Objetivo 
    $objetivosValidos = ['Hipertrofia', 'Força', 'Resistência', 'Emagrecimento'];
    if (!in_array($objetivo, $objetivosValidos, true)) {
        voltarParaFichaComErro('objetivo_invalido');
    }

    // 5. Validação do Nível de Experiência 
    $niveisValidos = ['Iniciante', 'Intermediário', 'Avançado'];
    if (!in_array($nivel, $niveisValidos, true)) {
        voltarParaFichaComErro('nivel_invalido');
    }

    try {
        //Procura os dias cadastrados no banco para fazer a validação
        $DiasSQL = $conn->prepare("SELECT idDias FROM tblDias ORDER BY idDias DESC");
        $DiasSQL->execute();

        $diasValidos = array_map('strval', $DiasSQL->fetchAll(PDO::FETCH_COLUMN)); //Associou no array [1,2,3,4,5 etc]

        // 6. Validação dos Dias da Semana 
        foreach ($dias as $dia) {
            if (!in_array($dia, $diasValidos, true)) {
                voltarParaFichaComErro('dias_invalidos');
            }
        }

        // 7. Validação da Duração do Treino (Whitelist)
        $temposValidos = ['30', '45', '60', '90', '120', '150'];
        if (!in_array($tmpTreino, $temposValidos, true)) {
            voltarParaFichaComErro('tempo_invalido');
        }

        //8. Validação de divisões de treinos
        $sqlDivisao = $conn->prepare("SELECT idDivisao from tblDivisao ORDER BY idDivisao DESC");
        $sqlDivisao->execute();

        $divisoesValidas = array_map('strval', $sqlDivisao->fetchAll(PDO::FETCH_COLUMN));

        if (count($divisao) !== 1 || !in_array(reset($divisao), $divisoesValidas, true)) {
            voltarParaFichaComErro('divisoes_invalidas');
        }

        // 9. Validação das Lesões (Garante que são números inteiros válidos)
        foreach ($lesoesSelecionadas as $idLesao) {
            if (!filter_var($idLesao, FILTER_VALIDATE_INT)) {
                voltarParaFichaComErro('lesao_invalida');
            }
        }

        //Conversao  do array de dias para string com virgula
        //Ajuda a ficar  organizado nno banco
        $diasFormat = implode(',', $dias);
        $statusFicha = 'Aprovada';

        $conn->beginTransaction(); //Evita inserção de dados inconsistentes no banco de dados

        $queryFicha = $conn->prepare("INSERT INTO tblFicha(idAluno, ficPeso, ficAltura, ficNivel, ficObjetivo,  ficTmpTreino, ficStatus ) VALUES (?,?,?,?,?,?,?) ");
        $queryFicha->execute([$idAluno, $peso, $altura, $nivel, $objetivo, $tmpTreino, $statusFicha]);

        $idFicha = $conn->lastInsertId(); //Captura o id da ficha que acabou de ser criada

        //Enviando os dados para a tabela de relacionamento
        $queryDias = $conn->prepare("INSERT INTO tblficha_dias (idFicha, idDias) VALUES (?, ?) ");
        //Foreach para poder percorrer o array de dias e inseri-lo exatamente como o aluno escolheu no formulário
        foreach ($dias as $idDia) {
            $queryDias->execute([$idFicha, $idDia]);
        }

        //Envio de dados para a 2° tabela de relacionamento
        $queryDivisao = $conn->prepare("INSERT INTO tblAluno_Divisao (idAluno, idDivisao) VALUES (?,?)");
        //Foreach seguindo a mesma lógica do anterior
        foreach ($divisao as $idDivisao) {
            $queryDivisao->execute([$idAluno, $idDivisao]);
        }

        $idAlunoDivisao = $conn->lastInsertId();

        //Chamada da stored procedure para aderir a divisão escolhida pelo aluno ao dia exato escolhido pelo mesmo
        //Ex: Divisão ABC - 3 Dias de treino, dias escolhido: Seg, Qua, Sex, -> A = Seg, B = Qua, C = Sex
        $storedProcedure = $conn->prepare("CALL gerarLetraDivisao(?,?)");
        $storedProcedure->execute([$idAlunoDivisao, $idFicha]);
        $storedProcedure->closeCursor();

        $conn->commit(); //Confima td que foi feito desde "begintransaction" salvando realmente no banco de dados
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack(); //Desfaz tudo que foi feito em caso de erro 
        }

        voltarParaFichaComErro('erro_banco');
    }

    //Salvando a ficha na sessão
    $_SESSION['ficha'] = $idFicha;

    // Limpa os dados salvos da sessão em caso de sucesso
    unset($_SESSION['old_ficha'], $_SESSION['erro_ficha']);

    // Redireciona com sucesso
    redirecionarComSucesso('aluno/dashboard.php', 'ficha_cadastrada');
    exit;

} else {
    // Caso alguém acesse o arquivo diretamente sem ser por POST
    redirecionarComErro('index.php', 'login_naoidentificado');
    exit;
}