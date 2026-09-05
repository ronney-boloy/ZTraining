<?php


// Função auxiliar para redirecionar com erro, utilizado nas validações
function redirecionarComErro($pagina, $codigoErro) {
    header("Location: " . BASE_URL . "/$pagina?erro=$codigoErro");
    die();
}

// Função auxiliar para redirecionar com sucesso
function redirecionarComSucesso($pagina, $codigoSucesso) {
    header("Location: " . BASE_URL . "/$pagina?sucesso=$codigoSucesso");
    die();
}



//Leitura do arquivo .env


function carregarEnv($caminho) {

    if(!file_exists($caminho)) {
        die("Arquivo .env não encontrado.");
    }

    $linhas = file($caminho  , FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $config = [];

      foreach($linhas as $linha) {   //Percorre cada linha do arquivo .ennv que esta dentro do array removendo espaços em branco
        $linha = trim($linha);

        if(empty($linha) || strpos($linha, '#') === 0) { //Pula as linhas vazias e as que começam com # (comentários)
            continue;
        }
        if(strpos($linha, '=') === false) {  //Se a linha nnão ttiver nnenhum sinal de = (Aonde fica as credenciais do bannco) a linha pula tambem
            continue;
        }

        [$chave, $valor] = explode('=', $linha, 2); 

          $chave = trim($chave); //Remove espaços branco de DB Host
          $valor = trim($valor); 

           if(
               (str_starts_with($valor, '"') && str_ends_with($valor, '"')) ||
               (str_starts_with($valor, "'") && str_ends_with($valor, "'"))

               //Verifica se o valor está entre aspas simples ou duplas e remove as aspas do valor pegando o primeiro e o último caractere do valor
               // pela string substr() e removendo o primeiro e o último caractere do valor, que são as aspas
           ) { 
              $valor = substr($valor, 1, -1);
           }

           $config[$chave] = $valor;  //Guarda no array config os valores encontrados no arquivo .env
      }

          return $config;
}



//Utillizando a função para carregar as variáveis de ambiente do arquivo .env

$config = carregarEnv(__DIR__ .'/../.env');  
//Configurações do Banco de Dados

$host = $config['DB_HOST'];
$dbname = $config['DB_NAME'];
$pass = $config['DB_PASS'];
$user =  $config['DB_USER'];

//Conectando com o banco utilizando PDO

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    //Faz o PDO lançar exceções em caso de erro, definindo o modo que vai ser lançado
    $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    error_log("Erro de conexão PDO: ". $e -> getMessage());
    die("Erro de conexão.");
}

?>