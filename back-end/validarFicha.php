<?php

require __DIR__ .'/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_inc/base.php';




//VERIFICAÇÃO DE AUTENTICAÇÃO


//Meus ids vem daa chave usuario que foi gravada o lloginn nela no aarquvio validarLogin
if (!isset($_SESSION['usuario']['id']) || !isset($_SESSION['usuario']['alunoID'])) {
    // Redireciona para o login caso a sessão tenha expirado ou não exista
    redirecionarComErro('login.php', 'sessao_expirada');
}

$idUsuario = $_SESSION['usuario']['id'];
$idAluno   = $_SESSION['usuario']['alunoID'];


//Recebimento dos dados
if($_SERVER['REQUEST_METHOD'] ==='POST') {

//Filtragem doss dados
$filtrosRecebidos = [
    'objetivo'  => FILTER_SANITIZE_SPECIAL_CHARS, // Texto 'emagrecimento', 'hipertrofia'
    'nivel'     => FILTER_SANITIZE_SPECIAL_CHARS, // Texto  'iniciante', 'avancado'
    'tmp_treino' => FILTER_SANITIZE_SPECIAL_CHARS, // Texto ou número do tempo de treino

    'peso' => [
        'filter' => FILTER_SANITIZE_NUMBER_FLOAT, // Aceita números com ponto/vírgula
        'flags' => FILTER_FLAG_ALLOW_FRACTION,  //Remove ponnto e virgula para eu fazer o replace na validação a seguir
    ],

    'altura' => [
        'filter' => FILTER_SANITIZE_NUMBER_FLOAT,
        'flags' => FILTER_FLAG_ALLOW_FRACTION,
    ],

    'dias' => [
        'filter' => FILTER_SANITIZE_SPECIAL_CHARS,   //Valida ou Limpa
        'flags'  => FILTER_REQUIRE_ARRAY, //Avisa ao PHP quee o valor recebido o HTML é um array
    ],

    'lesoes' => [
        'filter'  => FILTER_SANITIZE_SPECIAL_CHARS,
        'flags'  => FILTER_REQUIRE_ARRAY,
    ]
];

$dadosRecebidos = filter_input_array(INPUT_POST, $filtrosRecebidos);

if ($dadosRecebidos === null) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'dados_invalidos');
        die();
    }


    // Pega os valores e trata possíveis nulos/espaços
    $peso              = isset($dadosRecebidos['peso']) ? str_replace(',', '.', trim($dadosRecebidos['peso'])) : '';
    $altura            = isset($dadosRecebidos['altura']) ? trim($dadosRecebidos['altura']) : '';
    $objetivo          = isset($dadosRecebidos['objetivo']) ? trim($dadosRecebidos['objetivo']) : '';
    $nivel             = isset($dadosRecebidos['nivel']) ? trim($dadosRecebidos['nivel']) : '';
    $tmpTreino         = isset($dadosRecebidos['tmp_treino']) ? trim($dadosRecebidos['tmp_treino']) : '';
    $dias              = is_array($dadosRecebidos['dias'] ?? null) ? $dadosRecebidos['dias'] : [];
    $lesoesSelecionadas = is_array($dadosRecebidos['lesoes'] ?? null) ? $dadosRecebidos['lesoes'] : [];

    // Salva os dados na sessão para preencher o formulário novamente em caso de erro
    $_SESSION['old_ficha'] = [
        'peso'       => $peso,
        'altura'     => $altura,
        'objetivo'   => $objetivo,
        'nivel'      => $nivel,
        'tmp_treino' => $tmpTreino,
        'dias'       => $dias,
        'lesoes'     => $lesoesSelecionadas
    ];

    // 1. Validação de campos obrigatórios vazios
    if (empty($peso) || empty($altura) || empty($objetivo) || empty($nivel) || empty($tmpTreino) || empty($dias)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'campos_vazios');
        die();
    }

    // 2. Validação do Peso (numérico e faixa aceitável entre 20 e 300 kg)
    if (!is_numeric($peso) || $peso < 20 || $peso > 300) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'peso_invalido');
        die();
    }

    // 3. Validação da Altura (número inteiro e faixa aceitável entre 100 e 220 cm)
    if (!filter_var($altura, FILTER_VALIDATE_INT) || $altura < 100 || $altura > 220) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'altura_invalida');
        die();
    }

    // 4. Validação do Objetivo 
    $objetivosValidos = ['Hipertrofria',  'Força', 'Resistência', 'Emagrecimento'];
    if (!in_array($objetivo, $objetivosValidos, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'objetivo_invalido');
        die();
    }

    // 5. Validação do Nível de Experiência 
    $niveisValidos = [ 'Iniciante', 'Intermediario', 'Avançado'];
    if (!in_array($nivel, $niveisValidos, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'nivel_invalido');
        die();
    }

    // 6. Validação dos Dias da Semana 
    $diasValidos = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
    foreach ($dias as $dia) {
        if (!in_array($dia, $diasValidos, true)) {
            redirecionarComErro('/aluno/fichaTecnica.php', 'dias_invalidos');
            die();
        }
    }

    // 7. Validação da Duração do Treino (Whitelist)
    $temposValidos = ['30', '45', '60', '90', '120', '150+'];
    if (!in_array($tmpTreino, $temposValidos, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'tempo_invalido');
        die();
    }

    // 8. Validação das Lesões (Garante que são números inteiros válidos)
    foreach ($lesoesSelecionadas as $idLesao) {
        if (!filter_var($idLesao, FILTER_VALIDATE_INT)) {
            redirecionarComErro('/aluno/fichaTecnica.php', 'lesao_invalida');
            die();
        }
    }

    //Conversao  do array de dias para string com virgula
    //Ajuda a ficar  organizado nno banco

    $diasFormat = implode(',' , $dias);
    $statusFicha = 'Aprovada';

    // Limpa os dados salvos da sessão em caso de sucesso
    unset($_SESSION['old_ficha']);



    try{

    $queryFicha = $conn->prepare("INSERT INTO tblFicha(idAluno, ficPeso, ficAltura, ficNivel, ficObjetivo, ficDia, ficTmpTreino, ficStatus ) VALUES (?,?,?,?,?,?,?,?) ");

    $queryFicha  -> execute([$idAluno,  $peso, $altura, $nivel, $objetivo, $diasFormat, $tmpTreino, $statusFicha]);
 

    } catch(PDOException $e) {
        error_log("Erro no cadastro da ficha: " . $e->getMessage());
        redirecionarComErro('/aluno/fichaTecnica.php', 'erro_banco');
        die();
    }

    //Gravando a ficha

    $_SESSION['ficha'] = [
        'alunoID' => $idAluno,
        'peso'  => $peso,
        'altura' => $altura,
        'nivel' => $nivel,
        'objetivo' => $objetivo,
        'diasdeTreino' => $diasFormat,
        'TempodeTreino' => $tmpTreino,
        'Status' => $statusFicha,
    ];
    

    // Redireciona com sucesso
    redirecionarComSucesso('aluno/dashboard.php', 'ficha_cadastrada');
    die();

} else {
    // Caso alguém acesse o arquivo diretamente sem ser por POST
    redirecionarComErro('index.php','login_naoidentificado');
    die();
}

?>