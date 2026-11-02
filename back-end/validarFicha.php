<?php

require_once __DIR__ .'/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require __DIR__ .'/../_inc/base.php';

//VERIFICAÇÃO DE AUTENTICAÇÃO

//Meus ids vem daa chave usuario que foi gravada o lloginn nela no aarquvio validarLogin
if (!isset($_SESSION['usuario']['id']) || !isset($_SESSION['usuario']['alunoID'])) {
    // Redireciona para o login caso a sessão tenha expirado ou não exista
    redirecionarComErro('login.php', 'sessao_expirada');
}

$idUsuario = $_SESSION['usuario']['id'];
$idAluno   = $_SESSION['usuario']['alunoID'];


//Recebimento dos dados
if($_SERVER['REQUEST_METHOD'] === 'POST') {

//Filtragem doss dados
$filtrosRecebidos = [
    'objetivo'  => FILTER_SANITIZE_SPECIAL_CHARS, // Texto 'emagrecimento', 'hipertrofia'
    'nivel'     => FILTER_SANITIZE_SPECIAL_CHARS, // Texto  'iniciante', 'avancado'
    'duracao' => FILTER_SANITIZE_SPECIAL_CHARS, // Texto ou número do tempo de treino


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

    'divisao' => [
         'flags' => FILTER_REQUIRE_ARRAY,
         'filter' => FILTER_SANITIZE_SPECIAL_CHARS,
    ],

    'lesoes' => [
        'filter'  => FILTER_SANITIZE_SPECIAL_CHARS,
        'flags'  => FILTER_REQUIRE_ARRAY,
    ]
];

$dadosRecebidos = filter_input_array( INPUT_POST, $filtrosRecebidos);

if ($dadosRecebidos === null) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'dados_invalidos');
        die();
    }


    // Pega os valores e trata possíveis nulos/espaços
    $peso              = isset($dadosRecebidos['peso']) ? str_replace(',', '.', trim($dadosRecebidos['peso'])) : '';
    $altura            = isset($dadosRecebidos['altura']) ? trim($dadosRecebidos['altura']) : '';
    $objetivo          = isset($dadosRecebidos['objetivo']) ? trim($dadosRecebidos['objetivo']) : '';
    $nivel             = isset($dadosRecebidos['nivel']) ? trim($dadosRecebidos['nivel']) : '';
    $tmpTreino         = isset($dadosRecebidos['duracao']) ? trim($dadosRecebidos['duracao']) : '';
    $dias              = is_array($dadosRecebidos['dias'] ?? null) ? $dadosRecebidos['dias'] : [];
    $divisao = is_array($dadosRecebidos['divisao'] ?? null) ? $dadosRecebidos['divisao']:  [];
    $lesoesSelecionadas = is_array($dadosRecebidos['lesoes'] ?? null) ? $dadosRecebidos['lesoes'] : [];

    // Salva os dados na sessão para preencher o formulário novamente em caso de erro
    $_SESSION['old_ficha'] = [
        'peso'       => $peso,
        'altura'     => $altura,
        'objetivo'   => $objetivo,
        'nivel'      => $nivel,
        'duracao'    =>  $tmpTreino,
        'dias'       => $dias,
        'divisao' => $divisao,
        'lesoes'     => $lesoesSelecionadas
    ];

    // 1. Validação de campos obrigatórios que estão vazios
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
    $objetivosValidos = ['Hipertrofia',  'Força', 'Resistência', 'Emagrecimento'];
    if (!in_array($objetivo, $objetivosValidos, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'objetivo_invalido');
        die();
    }

    // 5. Validação do Nível de Experiência 
    $niveisValidos = [ 'Iniciante', 'Intermediário', 'Avançado'];
    if (!in_array($nivel, $niveisValidos, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'nivel_invalido');
        die();
    }

//Procura os dias cadastrados no banco para fazer a validação
    $DiasSQL = $conn->prepare("SELECT idDias FROM tblDias ORDER BY idDias DESC");
    $DiasSQL ->execute();

    $diasValidos = $DiasSQL->fetchAll(PDO::FETCH_COLUMN); //Associou no array [1,2,3,4,5 etc]
   
    // 6. Validação dos Dias da Semana 
    foreach ($dias as $dia) {
        if (!in_array((int) $dia, $diasValidos, true)) {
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


  //8. Validação de divisões de treinos

$sqlDivisao = $conn->prepare("SELECT idDivisao from tblDivisao ORDER BY idDivisao DESC");
$sqlDivisao ->execute();

$divisoesValidas = $sqlDivisao->fetchAll(PDO::FETCH_COLUMN);

     if(!in_array((int)$divisao, $divisoesValidas, true)) {
        redirecionarComErro('/aluno/fichaTecnica.php', 'divisoes_invalidas');
        die();
     }

    // 9. Validação das Lesões (Garante que são números inteiros válidos)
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

    $conn -> beginTransaction(); //Evita inserção de dados inconsistentes no banco de dados
    
    $queryFicha = $conn-> prepare("INSERT INTO tblFicha(idAluno, ficPeso, ficAltura, ficNivel, ficObjetivo,  ficTmpTreino, ficStatus ) VALUES (?,?,?,?,?,?,?) ");

    $queryFicha -> execute([$idAluno, $peso, $altura, $nivel, $objetivo, $tmpTreino, $statusFicha]);

    $idFicha = $conn -> lastInsertId(); //Captura o id da ficha que acabou de ser criada

    //Salvando a ficha na sessão
     $_SESSION['ficha'] = $idFicha;

     //Enviando os dados para a tabela de relacionamento 

     $queryDias = $conn-> prepare ("INSERT INTO tblficha_dias (idFicha, idDias) VALUES (?, ?) ");
           //Foreach para poder percorrer o array de dias e inseri-lo exatamente como o aluno escolheu no formulário
          foreach($dias as $idDia) {
              $queryDias -> execute([$idFicha, $idDia]);
          }

     //Envio de dados para a 2° tabela de relacionamento
     
     $queryDivisao = $conn->prepare("INSERT INTO tblAluno_Divisao (idAluno, idDivisao) VALUES (?,?)");
            //Foreach seguindo a mesma lógica do anterior
          foreach($divisao as $idDivisao) {
              $queryDivisao->execute([$idAluno, $idDivisao]);
          }        
     
    $idAlunoDivisao = $conn->lastInsertId();    

    //Chamada da stored procedure para aderir a divisão escolhida pelo aluno ao dia exato escolhido pelo mesmo
    //Ex: Divisão ABC - 3 Dias de treino, dias escolhido: Seg, Qua, Sex, -> A = Seg, B = Qua, C = Sex
      $storedProcedure = $conn->prepare("CALL gerarLetraDivisao(?,?)");
      $storedProcedure ->execute([$idAlunoDivisao, $idFicha]);



      $conn -> commit(); //Confima td que foi feito desde "begintransaction" salvando realmente no banco de dados

     } catch(PDOException $e) {
        $conn-> rollBack(); //Desfaz tudo que foi feito em caso de erro 
        redirecionarComErro('/aluno/fichaTecnica.php', 'erro_banco');
        die();
      }

    // Redireciona com sucesso
    redirecionarComSucesso('aluno/dashboard.php', 'ficha_cadastrada');
    die();

} else {
    // Caso alguém acesse o arquivo diretamente sem ser por POST
    redirecionarComErro('index.php','login_naoidentificado');
    die();
}

?>      