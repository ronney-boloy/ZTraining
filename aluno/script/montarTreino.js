document.addEventListener('DOMContentLoaded', function () {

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
         enviarMusculos(dados.idDia, dados.idsMusculo, botao) //Chamada da função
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
                  areaResultado.textContent  = "Selecione pelo menos um músculo!"
                  areaResultado.style.backgroundColor(ff3333) 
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
                        areaResultado.textContent = "Erro de conexão com o servidor: " + response.status
                        return
                    }  else if(response.status === 404) {
                         areaResultado.textContent = "Url não encontrada: " + response.status
                        return
                    }

                 //Resposta do PHP

                  const result = await response.json()

                   if (!response.ok || !result.ok) {
                      throw new Error(result.erro || "Não foi possível buscar os exercícios.");
                   }
                      console.log("Exercícios recebidos:", result.exercicios);

                 // Simula 4 segundos de busca
                  await new Promise(tempo => setTimeout(tempo, 3000));

                // Envia os exercícios para a função responsável pela exibição
                  exibirExercicios(result.exercicios, idDia);

             } catch(e) {
                console.error("Erro na comunicação:", e);

                areaResultado.textContent = "Não foi possível carregar os exercícios. Tente novamente.";

            } finally {

         // Reabilita o botão independentemente do resultado
              botao.disabled = false;
              botao.textContent = "Buscar Exercícios";
    }          
}   
  

//Funnção para exibir os exerccicios  dinnamicameente nno HTML
function exibirExercicios(exercicios, idDia) {

    const container = document.getElementById(`exercicios-dia-${idDia}`);

    if (!container) return;

    container.replaceChildren(); //Limpa o que foi usado anteriormente

    if (!exercicios || exercicios.length === 0) {
        container.textContent = "Nenhum exercício encontrado.";
        return;
    }

    exercicios.forEach(exercicio => {

        const card = document.createElement("article");
        card.classList.add("exercicio-card");

        const nome = document.createElement("h5");
        nome.textContent = exercicio.exe_Nome;

        const imagem = document.createElement("img")

        imagem.src = BASE_URL_IMAGENS + exercicio.exe_Imagem; //puxa a imagem do banco vindo pela variave
        imagem.alt = exercicio.exe_Nome; 
        imagem.classList.add("exercicio-img");

        card.append(nome, imagem); //Add no elemento card

        // Abre o modal ao clicar no card
        card.addEventListener("click", () => {
            abrirModalExercicio(exercicio, idDia);  //Chamada da função de abrir
        });

        container.appendChild(card);
    });
}



const modal = document.getElementById("modalExercicio");

// Guarda o exercício atualmente aberto no modal começando com vazio
let exercicioSelecionado = null;
let diaSelecionadoModal = null;

// Guarda os exercícios escolhidos, separados por dia
const exerciciosEscolhidos = new Map();// Guarda o exercício atualmente aberto no modal


function abrirModalExercicio(exercicio, idDia) {

    exercicioSelecionado = exercicio
    diaSelecionadoModal = idDia

    document.getElementById("modalNome").textContent =
        exercicio.exe_Nome;

    document.getElementById("modalInstrucao").textContent =
        exercicio.exe_Instrucao;

    document.getElementById("modalObjetivo").textContent =
        (exercicio.objetivos || []).join(", ");

    document.getElementById("modalNivel").textContent =
        exercicio.niv_Nome;

    document.getElementById("modalEquipamento").textContent =
        (exercicio.equipamentos || []).join(", ");

    const imagem = document.getElementById("modalImagem");

    imagem.src = BASE_URL_IMAGENS + exercicio.exe_Gif;
    imagem.alt = exercicio.exe_Nome;

    modal.classList.add("ativo");
}

function fecharModal() {
    modal.classList.remove("ativo");
    exercicioSelecionado = null;
    diaSelecionadoModal =  null;
}


//Funções de abrir e fechar modal    

document.getElementById("fecharModal").addEventListener("click", fecharModal); //Chamada da função de fechar

document.getElementById("btnCancelarModal").addEventListener("click", fecharModal);



// SALVAR EXERCÍCIO ESCOLHIDO
document.getElementById("btnSalvarExercicio").addEventListener("click", () => {

    if (!exercicioSelecionado || !diaSelecionadoModal) {
        return;
    }

    const idDia = diaSelecionadoModal;

    // Recupera os exercícios já escolhidos para esse dia
    if (!exerciciosEscolhidos.has(idDia)) {
        exerciciosEscolhidos.set(idDia, []); //Passa em forma de array
    }

    const lista = exerciciosEscolhidos.get(idDia);

    // Evita adicionar o mesmo exercício duas vezes
    const jaSelecionado = lista.some(
        exercicio => exercicio.exe_Nome === exercicioSelecionado.exe_Nome
    );

    if (jaSelecionado) {

        alert("Esse exercício já foi selecionado!");

        fecharModal();
        return;
    }

    // Adiciona o exercício à lista daquele dia
    lista.push(exercicioSelecionado);  //Utilliza push paara colocar pois é um array

    // Atualiza a lista visual  e chama a functionn
    exibirSelecionados(idDia);

    // Fecha o modal
    fecharModal();
});


// EXIBIR EXERCÍCIOS ESCOLHIDOS NA PÁGINA HTML
function exibirSelecionados(idDia) {

    const container = document.getElementById(`selecionados-dia-${idDia}`);

    if (!container) return;

    container.replaceChildren();

    const areaSelecionados = document.getElementById(
        `area-selecionados-dia-${idDia}`
    );

    const lista = exerciciosEscolhidos.get(idDia) || [];

      // Verifica se existe algum exercício selecionado
    if (lista.length === 0) {
        areaSelecionados.hidden = true;
        return;
    }

        // Mostra a área quando existir pelo menos um exercício
      areaSelecionados.hidden = false;
   
    lista.forEach((exercicio, index) => {

        const card = document.createElement("article");
        card.classList.add("exercicio-selecionado-card");

        const nome = document.createElement("h5");
        nome.textContent = exercicio.exe_Nome;

        const imagem = document.createElement("img");

        imagem.src = BASE_URL_IMAGENS + exercicio.exe_Imagem;
        imagem.alt = exercicio.exe_Nome;
        imagem.classList.add("exercicio-img");

        // Botão para remover um exercício escolhido
        const btnRemover = document.createElement("button");

        btnRemover.type = "button";
        btnRemover.textContent = "Remover";

        btnRemover.addEventListener("click", () => {

            lista.splice(index, 1); //Remove do array com o método splice

            exibirSelecionados(idDia);

        });

        card.append(nome, imagem, btnRemover);

        container.appendChild(card);
    
    });
}


// ===== SALVAR TREINO =====
const modalNomeTreino = document.getElementById("modalNomeTreino");
const inputNomeTreino = document.getElementById("inputNomeTreino");
const erroNomeTreino = document.getElementById("erroNomeTreino");
const btnConfirmarTreino = document.getElementById("btnConfirmarTreino");

function fecharModalNomeTreino() {
    modalNomeTreino.classList.remove("ativo");
    erroNomeTreino.textContent = "";
}

// Abre o modal só se houver pelo menos um exercício escolhido
document.getElementById("btnSalvarTreino").addEventListener("click", () => {
    let total = 0;
    exerciciosEscolhidos.forEach(lista => total += lista.length);

    if (total === 0) {
        alert("Selecione pelo menos um exercício antes de salvar o treino.");
        return;
    }

    modalNomeTreino.classList.add("ativo");
    inputNomeTreino.focus();
});

document.getElementById("btnCancelarNomeTreino").addEventListener("click", fecharModalNomeTreino);

btnConfirmarTreino.addEventListener("click", salvarTreino);
inputNomeTreino.addEventListener("keydown", e => {
    if (e.key === "Enter") salvarTreino();
});


async function salvarTreino() {
    const nome = inputNomeTreino.value.trim(); //Limpa os espaços em brancos e extrai o valor

    //Validação se o nome estiver vazio
    if (!nome) {
        erroNomeTreino.textContent = "Digite um nome para o treino.";
        inputNomeTreino.focus(); //Foca o mouse para a barra de escrever
        return;
    }

    // Monta: [{ idAlunoDivisaoDia: 15, exercicios: [3, 8, 21] }, ...]
    const dias = [];
    exerciciosEscolhidos.forEach((lista, idDia) => {
        if (lista.length === 0) return;
        //Colocaa no array oo idDia, e os exercicios vindo na lista
        dias.push({ 
            idAlunoDivisaoDia: idDia,  
            exercicios: lista.map(ex => Number(ex.idExercicio)) // <-- confira o nome deste campo
        });
    });

    btnConfirmarTreino.disabled = true;
    btnConfirmarTreino.textContent = "Salvando...";
    erroNomeTreino.textContent = "";

    //2° Fetch API
    try {
        const response = await fetch(`${BASE_URL}/back-end/aluno/salvarTreino.php`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "accept": "application/json"
            },
            body: JSON.stringify({ nome, dias })
        });

        const result = await response.json();

        if (!response.ok || !result.ok) {
            throw new Error(result.erro || "Não foi possível salvar o treino.");
        }

        fecharModalNomeTreino();
        document.getElementById("toastSalvo").classList.add("toast-salvo-visivel");

        // Mantém o botão desabilitado para evitar salvar duas vezes
        setTimeout(() => {
            window.location.href = "dashboard.php";
        }, 1800);

    } catch (e) {
        console.error("Erro ao salvar treino:", e);
        erroNomeTreino.textContent = e.message;
        btnConfirmarTreino.disabled = false;
        btnConfirmarTreino.textContent = "Salvar treino";
    }
}

 


