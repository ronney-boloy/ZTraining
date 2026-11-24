//Script responsável pela finalização de treinos 

document.addEventListener("DOMContentLoaded", function() {  //Evento que prepara o DOM só depois que o HTML ja foi todo analisado, ai sim ele carrega o DOM

      // Remove os parâmetros da URL exibida
       window.history.replaceState(
           null,
            "",
          window.location.pathname
        )


    /// Obtém ou cria as instâncias dos dois modais do Bootstrap API cria ou recupera os objetos JavaScript responsáveis por controlar esses modais.
    //Bootstrap  disponibiliza métodos como hide, show e toogle(alternar) para controle desses modais
    const modalObservacao = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalObservacao'))

    const modalConfirmacao = bootstrap.Modal.getOrCreateInstance( 
        document.getElementById('modalConfirmacao')
    );

     //Pegando os elementos do modal de obs e de confirmar
    const btnContinuar = document.getElementById('btnContinuar');
    const btnVoltar = document.getElementById('btnVoltar');
    const btnConfirmar = document.getElementById('btnConfirmarFinalizacao');

     //Guardando o que foi digitado na obs
    const observacao = document.getElementById('observacao'); 


     // O ID vem do treino carregado pelo PHP.
    const idTreino = document.getElementById('idTreinoAtual').value;

      btnContinuar.addEventListener('click', function () {
        modalObservacao.hide();  //Exibe o de confirmação e esconde o de observação
        modalConfirmacao.show();
    });

     btnVoltar.addEventListener('click', function () {
        modalConfirmacao.hide();  //Inverte a lógica
        modalObservacao.show();
    });


      btnConfirmar.addEventListener("click", async function finalizarTreino() {

        btnConfirmar.disabled = true

        //Obj dados
        const dados = { 
            idTreino: Number(idTreino),
            observacao: observacao.value.trim() //Como é string, extraio o valor e removo os espaços em branco
        }
    
        //Obj -> JSON
        const dadosJSON = JSON.stringify(dados)

       try {    const response = await fetch(`${BASE_URL}/back-end/aluno/finalizarTreino.php`, {
                method: "POST",
                headers: {
                    'Content-Type': "application/json",
                    'accept': "application/json",
                },
                body: dadosJSON
            }) 

            //Validando o HTTP status enviado

                  if (response.status >= 500) {
                         alert("Erro de conexão com o servidor: " + response.status)
                        return
                    }  else if(response.status === 404) {
                        alert("Url não encontrada: " + response.status)
                        return
                    }

            //Resposta da requisição(request)


           const result = await response.json()

        

             if(!response.ok || !result.sucesso) {
               throw new Error(result.mensagem ||  'Erro ao finalizar.');
             }

             window.location.href = `${BASE_URL}/aluno/dashboard.php` 
             //Colocar msg de redirecionamento

         

        } catch(e)  {
            console.error("Erro: " + e)
            alert(e.message);
            btnConfirmar.disabled = false;   
        }   

        //O finally é um bloco que executa independentemente de a operação ter dado certo ou errado, permitindo reabilitar o botão caso o usuário precise tentar novamente.
        finally {
                btnConfirmar.disabled = false;
          }
    })
})