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
 
   const botao = document.getElementById('btnID')
         botao.addEventListener("click", () => {
              enviarMusculos()
          })

  //Função para  capturar os dias e musculos marcados
  function capturarSelecoes() {

    const diaSelecionado = document.querySelector('input[name="dia"]:checked');

    if (!diaSelecionado) return null;

    const idDia = diaSelecionado.value; //Armazena o ID do dia


    const musculosSelecionados = document.querySelectorAll(
        `input[name="musculo-${idDia}"]:checked` //Variavel do idDia associa pois o nname do musculo nno html é montaddo dinamicaamente com 'musculo-15' OBS: (15 reepresentaa o idAlunoDivisaoDia)
    );


    const idsMusculo =  Array.from(musculosSelecionados).map(musculo  => Number(musculo.value))  //Transformaa  eem array para armazenar vários muscullos e extrai o valor(ID) com map convertendo o array de string para array de números(INT)  

    

    console.log("ID do dia:", idDia);
    console.log("ID do músculo:", idsMusculo);

    return {idDia, idsMusculo}
}

  function enviarMusculos() {
         const dados = capturarSelecoes()

          if(!dados || dados.idsMusculo.length ===  0) {  //Verifica se selecionou pelo menos um musculo, como é um array se utiliza a propriedade .legth
             alert("Selecione pelo menos um músculo")
             return;
          } 

       console.log(dados.idDia)
       console.log(dados.idsMusculo)     
  }
 


