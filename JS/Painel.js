const menuLateral = document.querySelector("aside")
const btnMobile = document.getElementById("mobile")

btnMobile.addEventListener('click', () =>{
     menuLateral.classList.toggle("expandir") 
})

//evento adicinar lote
const btnAddLote = document.getElementById("btn-lote")

const modal_add = document.querySelector(".Adicionar")
     btnAddLote.addEventListener('click', () =>{
          modal_add.classList.add('visivel')

               modal_add.addEventListener('click', (e) =>{
               if(e.target.id == "fechar-add-lote"){
                    modal_add.classList.remove('visivel')
               }
          })
     })

// evento ver concorrentes 
const btnVerconcorrente = document.getElementById("btn-concorrente")

const modal_concorrente = document.querySelector(".Concorrentes")
btnVerconcorrente.addEventListener('click', () =>{
     modal_concorrente.classList.add('visivel')

     modal_concorrente.addEventListener('click', (e) =>{
          if(e.target.id == "fechar-concorrente"){
               modal_concorrente.classList.remove('visivel')
          }
     })
})

//evento Listar lote
const btnListarLote = document.getElementById("btn-listar")

const modal_Listar_lote = document.querySelector(".ListarLote")
btnListarLote.addEventListener('click', () =>{
     modal_Listar_lote.classList.toggle('visivel')
     
     modal_Listar_lote.addEventListener('click', (e) =>{
          if(e.target.id == "fechar-listar-lote"){
               modal_Listar_lote.classList.remove('visivel')
          }
     })
})

//evento Funcionario
const btnFuncionario = document.getElementById("btn-funcionario")

const modal_funcionario = document.querySelector(".Funcionario")
btnFuncionario.addEventListener('click', () =>{
     
     modal_funcionario.classList.toggle('visivel')
     
     modal_funcionario.addEventListener('click', (e) =>{
          if(e.target.id == "fechar-funcionario"){
               modal_funcionario.classList.remove('visivel')
          }
     })

})

//evento Listar Funcionario
const btnListarFuncionario = document.getElementById("btn-listFuncionario")

const modal_listar_funcionario = document.querySelector(".Listar-funcionario")
btnListarFuncionario.addEventListener('click', () =>{
     
     modal_listar_funcionario.classList.toggle('visivel')
     
     modal_listar_funcionario .addEventListener('click', (e) =>{
          if(e.target.id == "fechar-listFuncionario"){
               modal_listar_funcionario .classList.remove('visivel')
          }
     })

})

//evento adicionar concorrente
const btnAddConcorrente = document.getElementById("btn-add-Concor")

const modalAdd_Concorrente = document.querySelector(".add-concorrente")
btnAddConcorrente.addEventListener('click', () =>{
     
     modalAdd_Concorrente.classList.toggle('visivel')
     
     modalAdd_Concorrente.addEventListener('click', (e) =>{
          if(e.target.id == "fechar-add-concorrente"){
               modalAdd_Concorrente.classList.remove('visivel')
          }
     })

})

//evento adicionar terreno
const btnAddTerreno = document.getElementById("btn-terreno")

const modalAdd_terreno = document.querySelector(".terreno")
btnAddTerreno.addEventListener('click', () =>{
     
     modalAdd_terreno.classList.toggle('visivel')
     
     modalAdd_terreno.addEventListener('click', (e) =>{
          if(e.target.id == "fechar"){
               modalAdd_terreno.classList.remove('visivel')
          }
     })

})

//evento Listar terreno
const btnAListTerreno = document.getElementById("btn-ListTerreno")

const modalList_terreno = document.querySelector(".listar-terreno")
btnAListTerreno.addEventListener('click', () =>{
     
     modalList_terreno.classList.toggle('visivel')
     
     modalList_terreno.addEventListener('click', (e) =>{
          if(e.target.id == "fechar"){
               modalList_terreno.classList.remove('visivel')
          }
     })

})

//evento adicionar quarteirao
const btnAddQuart = document.getElementById("btn-quarteirao")

const modalAdd_quarteirao = document.querySelector(".quarteirao")
btnAddQuart.addEventListener('click', () =>{
     
     modalAdd_quarteirao.classList.toggle('visivel')
     
     modalAdd_quarteirao.addEventListener('click', (e) =>{
          if(e.target.id == "fechar"){
               modalAdd_quarteirao.classList.remove('visivel')
          }
     })

})

//evento listar quarteirao
const btnListQuart = document.getElementById("btnlistar-quarteirao")

const modalList_quarteirao = document.querySelector(".ListarQuarteirao")
btnListQuart.addEventListener('click', () =>{
     
     modalList_quarteirao.classList.toggle('visivel')
     
     modalList_quarteirao.addEventListener('click', (e) =>{
          if(e.target.id == "fechar"){
               modalList_quarteirao.classList.remove('visivel')
          }
     })

})


//evento Usuario
const btnUsuario = document.getElementById("btn-usuario")

const modalUsuario = document.querySelector(".usuarios")
btnUsuario.addEventListener('click', () =>{
     
     modalUsuario.classList.toggle('visivel')
     
     modalUsuario.addEventListener('click', (e) =>{
          if(e.target.id == "fechar"){
               modalUsuario.classList.remove('visivel')
          }
     })

})

