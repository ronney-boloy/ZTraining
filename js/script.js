AOS.init(); //Inicialização da biblioteca AOS

//Habilitar botão quando uma opção for escolhida
function enabledButton() {
   const seletor =  window.document.querySelectorAll('input[name="type"]')
   const button =   window.document.getElementById('btnAvancar')


   //ForEach para poder percorrer o array do input marcado
    seletor.forEach(mudanca => {
         mudanca.addEventListener('change', () => {
            button.disabled = false;
         })
    });

   return button; 
}

//Redirecionamento 

function redirecionar() {
      for(const opcao of redirecionamentos) {
            const value = window.document.getElementById(opcao.id) //Opcao é apenas o nome do ittem que eu criei para o for poder percorrer e acessar os valores como id e url no array de redirecionamentos
             if(value && value.checked) {
                window.location.href = opcao.url
                return
             }          
      }
    }   
 
        
     const redirecionamentos = [
          { id: 'aluno', url:'cadastro/cadastroAluno.php'},
          { id: 'personal', url:'cadastro/cadastroPersonal.php'}
      ]

    
 
