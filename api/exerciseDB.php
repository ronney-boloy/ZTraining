<?php

require_once __DIR__.'/../_conn/conect.php';
require '../vendor/autoload.php';  //Carrega o autoloader do composer contendo todas as bibliotecas
/** @var PDO $conn */

use GuzzleHttp\Client;  //importando a classe cliente do guzzle, que realiza as requisições HTTP

ini_set('memory_limit','512M'); //Aumento da memória PHP pois o arquivo JSON contem 16MB 

set_time_limit(180); //3 Minutos para o script rodar antes do PHP interrempor por timeout. Isso é necessario pois a API contém 1324 registros de exercicios

//Conexão do Banco e a API

$client = new Client(); //Criando o objeto cliente utilizado para fazer as requisições para puxar os dados dos exercicios

echo "Realizando o download do dataset completo...\n";

$response = $client->request('GET', 'https://raw.githubusercontent.com/hasaneyldrm/exercises-dataset/main/data/exercises.json');  //Faz chamada HTTPe baixa o arquivo da API

$exercicios = json_decode($response->getBody()->getContents(),true); //Extrai o conteudo inteiro em JSON da resposta da minha variavel '$response'
//o meu 2°Parametro transforma a resposta em um array PHP, o true garante que ele seja um array e nao um objeto

   if($exercicios === null) { //Verificação caso o json venha corrompido
    die("Erro ao decodificar o JSON: " . json_last_error_msg() . "\n" );
   }

   echo "Total de exercicios no dataset: " . count($exercicios) . "\n";


 $cacheGrupos = [];  
 $cacheEquipamentos = [];
 //Muitos exercicios repetem o ggrupo muscular e o equipamento utilizado
 //Cria essa memoria temporaria durante o script ai nnao precisa toda hora consultar o banco para saber 
 // Se o equipamentto ou o exercicio ja existe , o resultado da primeira requisição fica guardada nnesses arrays
 

 //Função utilizada para converter o nome texto em ID
 //No banco a tabela há tabela de equipamento e tabela de grupo muscular
 // Para garanttir que o id nao seja duplicado pois equipamento e grupo muscular se repetem nos exercicios
 //Ent essa função converte para id o nome texto e nnão deixa que há 

   function getOrCreateId (PDO $conn, string $tabela, string $colunaID, string $colunaNome, string $nome, array &$cache): ?int{
       if($nome === '' || $nome === null) {
        return null;
       }

       if(isset($cache[$nome])) {
         return $cache[$nome];
       }

       $stmt = $conn -> prepare("SELECT {$colunaID} FROM {$tabela} WHERE {$colunaNome} =:nome LIMIT 1");
       $stmt -> execute([':nome' => $nome]);
       $id = $stmt ->fetchColumn();

        if($id === false) {
             $insert = $conn -> prepare("INSERT INTO {$tabela} ({$colunaNome}) VALUES (:nome)");
             $insert -> execute([':nome' => $nome]);
             $id = $conn->lastInsertId();
        }
        $cache[$nome] = (int) $id;
        return(int) $id;
     }

     //Preparação das Queries para inserção no banco

     $sqlExercicio = "INSERT INTO tblExercicio (idAPI, exe_Nome, exe_Musculo, exe_MusculoSecundario, exe_Instrucao, exe_Imagem, exe_Gif) 
     VALUES (:idAPI, :exe_Nome, :exe_Musculo, :exe_MusculoSecundario, :exe_Instrucao, :exe_Imagem, :exe_Gif)
     ON DUPLICATE KEY UPDATE exe_nome = VALUES(exe_nome)";
     $stmt = $conn->prepare($sqlExercicio);

   

     $totalExercicios = 0;


     //Loop para repitição dos 1324 exerciccios do array $exercicios
     //$ex representa um exerciccio por vez para a inserção com os seus devidos campos

     foreach($exercicios as $ex) {
        //1 Insere/atualiza o exercicio principal

        $stmt->execute([
            ':idAPI'      => $ex['id'] ?? null,
            ':exe_Nome'         => $ex['name'] ?? null,
            ':exe_Musculo'      => $ex['target'] ?? null,
            ':exe_MusculoSecundario'  => json_encode($ex['secondary_muscles'] ?? '[]'),
            ':exe_Instrucao'    => $ex['instructions']['en'] ?? null,
            ':exe_Imagem'       => $ex['image'] ?? null,
            ':exe_Gif'          => $ex['gif_url'] ?? null,
        ]);
        $totalExercicios++;
     
       
        //2 Garante que o grupo muscular desse exercicio existe na taabelaa DivisaoMusculo
        getOrCreateId($conn, 'tblDivisaoMusculo' , 'idDivisaoMusculo', 'divNome', $ex['muscle_group'] ?? '', $cacheGrupos);

        //3. Garante que o equipamento desse exercicio existe na taabelaa Equipamento
        getOrCreateId($conn, 'tblEquipamento' , 'idEquipamento', 'equi_nome', $ex['equipment'] ?? '', $cacheEquipamentos);
      }

      echo "Total de exercicios inseridos : {$totalExercicios}\n";
     echo "Total de grupo musculares distintos: " . count($cacheGrupos) . "\n";
     echo "Total de equipamentos distintos: " . count($cacheEquipamentos) . "\n";
?>