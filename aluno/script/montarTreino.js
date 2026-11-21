document.addEventListener('DOMContentLoaded', function () {
    var toast = document.getElementById('toastSalvo');
    var forms = document.querySelectorAll('.form-treino-dia');
 
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
 
            // TODO: quando tiver o backend pronto, envie os dados aqui antes de redirecionar, ex:
            // fetch('salvarTreino.php', { method: 'POST', body: new FormData(form) });
 
            toast.classList.add('toast-salvo-visivel');
 
            setTimeout(function () {
                window.location.href = 'dashboard.php';
            }, 1800);
        });
    });

    //Código para a mudaança do painel

    var dias = document.querySelectorAll('.dia-radio-input')

           dias.forEach (function(radioDias) { //Percorre a classe a atribuii a função

                radioDias.addEventListener('change', function() {
                    //Escondendo os outros paineis
                      document.querySelectorAll('.dia-painel').forEach(function(painel) {
                        painel.classList.remove('ativo')
                      })

                    //Mostrando o painel escolhido correspondente  
                    var painelEscolhido = window.document.getElementById('painel-dia-' + this.value)
                       if(painelEscolhido) {
                            painelEscolhido.classList.add('ativo')
                       }
                })
         })
});


//Detecta mudanças no dia

   document.querySelectorAll('input[name="dia"]').forEach(dia => {

   dia.addEventListener("change" , () =>  {
       capturarSelecoes();
   })
})

// Detecta mudanças nos músculos

   document.querySelectorAll('.musculo-checkbox-input').forEach(musculo => {
    

   musculo.addEventListener("change" , () =>  {
       capturarSelecoes();
   })
})

   //Envio de músculos ao PHP pela fetch API
 
   document.querySelectorAll('.btnMusculo').forEach(botao => {
         botao.addEventListener('click', () => {
         const dados = capturarSelecoes();
              if (!dados) {
                 alert("Selecione um dia");
                 return;
                }
         enviarMusculos(dados.idDia, dados.idsMusculo, botao)
       });
    });

  //Função para  capturar os dias e musculos marcados
  function capturarSelecoes() {

    const diaSelecionado = document.querySelector('input[name="dia"]:checked');

    if (!diaSelecionado) return null;

    const idDia = Number(diaSelecionado.value) //Armazena o ID do dia


    const musculosSelecionados = document.querySelectorAll(
        `input[name="musculo-${idDia}"]:checked` //Variavel do idDia associa pois o nname do musculo nno html é montaddo dinamicaamente com 'musculo-15' OBS: (15 reepresentaa o idAlunoDivisaoDia)
    );


    const idsMusculo =  Array.from(musculosSelecionados).map(musculo  => Number(musculo.value))  //Transformaa  eem array para armazenar vários muscullos e extrai o valor(ID) com map convertendo o array de string para array de números(INT) 

    return {idDia, idsMusculo}
}

     async function enviarMusculos(idDia, idsMusculo, botao) {

     const areaResultado = document.getElementById(`exercicios-dia-${idDia}`)

              if( !idsMusculo || idsMusculo.length ===  0) {  //Verifica se selecionou pelo menos um musculo, como é um array se utiliza a propriedade .legth
                    alert("Selecione pelo menos um músculo")
                    return;
                } 
          
         const dadosJSON = JSON.stringify({ 
                    idDia: idDia,
                    idMusculo: idsMusculo
                 });  //Obj para string JSON




             try {  
                  const response = await fetch(`${BASE_URL}/back-end/aluno/buscarExercicios.php`, {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json",
                        "accept": "application/json"
                       },
                    body: dadosJSON   
                })

                //Validações de status HTTP
                  if (response.status === 200) {
                        // Feedback enquanto busca os exercícios
                           botao.disabled = true;
                           botao.textContent = "Buscando exercícios...";
                           areaResultado.textContent = "Carregando exercícios...";
                    }  else if (response.status >= 500) {
                        alert('Erro de conexão com o servidor: ' + response.status)
                        return
                    }  else if(response.status === 404) {
                        alert('Url não encontrada: ' + response.status)
                        return
                    }

                 //Resposta do PHP

                  const result = await response.json()

                   if (!response.ok || !result.ok) {
                      throw new Error(result.erro || "Não foi possível buscar os exercícios.");
                   }
                      console.log("Exercícios recebidos:", result.exercicios);

                 // Simula 4 segundos de busca
                  await new Promise(tempo => setTimeout(tempo, 4000));

                // Envia os exercícios para a função responsável pela exibição
                  exibirExercicios(result.exercicios, result.idDia);

             } catch(e) {
                console.error("Erro na comunicação:", erro);

                areaResultado.textContent = "Não foi possível carregar os exercícios. Tente novamente.";

            } finally {

         // Reabilita o botão independentemente do resultado
              botao.disabled = false;
              botao.textContent = "Buscar Exercícios";
    }          
}   
  

//Funnção para exibir os exerccicios  dinnamicameente nno HTML
function exibirExercicios(exercicios, idDia) {

    const areaResultado = document.getElementById(`exercicios-dia-${idDia}`);

    // Limpa os resultados anteriores
    areaResultado.replaceChildren();

    // Verifica se o PHP encontrou exercícios
    if (exercicios.length === 0) {

        const mensagem = document.createElement('p');

        mensagem.textContent = "Nenhum exercício encontrado para os filtros selecionados.";

        areaResultado.appendChild(mensagem);

        return;
    }

    // Percorre cada exercício recebido do PHP
    exercicios.forEach(exercicio => {

        // Cria o card
        const card = document.createElement('article');
        card.classList.add('exercicio-card');

        // Nome do exercício
        const nome = document.createElement('h5');
        nome.textContent = exercicio.exe_Nome || "Exercício sem nome";

        // Instruções
        const instrucao = document.createElement('p');
        instrucao.textContent = exercicio.exe_Instrucao || "Instruções não disponíveis.";

        // Nível
        const nivel = document.createElement('p');
        nivel.textContent = `Nível: ${exercicio.niv_Nome || "Não informado"}`;

        // Músculos
        const musculos = document.createElement('p');
        musculos.textContent = `Músculos: ${(exercicio.musculos || []).join(', ')}`;

        // Objetivos
        const objetivos = document.createElement('p');
        objetivos.textContent = `Objetivos: ${(exercicio.objetivos || []).join(', ')}`;

        // Equipamentos
        const equipamentos = document.createElement('p');
        equipamentos.textContent = `Equipamentos: ${(exercicio.equipamentos || []).join(', ')}`;

        const imagem = document.createElement("img");

          imagem.src = BASE_URL_IMAGENS + exercicio.exe_Imagem;
          imagem.alt = exercicio.exe_Nome;
          imagem.classList.add("exercicio-img");

          card.appendChild(imagem);

        // Adiciona todas as informações ao card
        card.append(
            nome,
            instrucao,
            nivel,
            musculos,
            objetivos,
            equipamentos
        );

        // Adiciona o card à área de resultados
        areaResultado.appendChild(card);

    });

}
 


