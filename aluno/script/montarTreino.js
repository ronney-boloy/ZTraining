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

   document.querySelectorAll('.musculo-radio-input').forEach(musculo => {
    

   musculo.addEventListener("change" , () =>  {
       console.log("Evento do músculo disparado")
       capturarSelecoes();
           //Local para chamar a função do fetch de enviarMusculos ao back-end
   })
})
 

  //Função para  capturar os dias e musculos marcados
  function capturarSelecoes() {

    const diaSelecionado = document.querySelector('input[name="dia"]:checked');

    if (!diaSelecionado) return;

    const idDia = diaSelecionado.value; //Armazena o ID

    console.log("ID do dia:", idDia);

    const musculoSelecionado = document.querySelector(
        `input[name="musculo-${idDia}"]:checked` //Variavel do idDia associa pois o nname do musculo nno html é montaddo dinamicaamente com 'musculo-15' OBS: (15 reepresentaa o idAlunoDivisaoDia)
    );

    if (!musculoSelecionado) return;

    const idMusculo = musculoSelecionado.value;

    console.log("ID do músculo:", idMusculo);
}
 


