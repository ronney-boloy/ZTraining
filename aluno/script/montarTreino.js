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

//Função para enviar os músculos selecionado ao PHP para realizar a consulta sql e devolver o JSON

 async function enviarMusculos (musculos) {
      const musculos = window.document.getElementsByName('musculo-') 

      const response = await fetch()
 }