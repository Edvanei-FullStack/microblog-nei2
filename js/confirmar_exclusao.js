// Confirmar a exclusão
'use strict';


/*Selecionando todos os links de Excluir */
const links = document.querySelectorAll('.excluir');
console.log(links);

for(const link of links){
    link.addEventListener("click", function(event){
        event.preventDefault();

        let resposta = confirm("Deseja realmente excluir este registro?");
        //se a resposta for TRUE

        if(resposta){
            //Redirecionamos para o endereço (href) do link
            location.href = link.href;
        }
        
    
        
    });    
    
}

