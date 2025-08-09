const inputContainer = document.getElementById('chk')
const mudarElement = document.documentElement;

window.onload = getTemaStorage

const temaLight = {
    
     '--fundo': '#F2F2F2',    
     '--preta' : '#000000',
     '--fundo-modal': '#fff',
     '--hover-menu': '#ebebeb',

     '--fund-tabela': '#dadada',
     '--sub-tabela': '#F1F1F1',
     '--input-border-light': '#fc9393c5',
     '--input-bg-light': '#fcd8d846',
     '--cards-branco': '#fff',
     '--cards-font-color': '#000000',
     '--first-card-font-color': '#fff',
     '--h2-config-php-ttl-color': '#000',
     '--texto-preto':'#000',
     '--modal-txts-color': '#000',
     '--placeholder-input-modal':' #000',
}

const temaDark = {

     '--fundo': '#202020',
     '--preta' : '#fff',
     '--branco' : '#fff',
     '--fundo-modal': '#181818',
     '--hover-menu': '#ff4343d7',

     '--fund-tabela': '#2d2c2c',
     '--sub-tabela': '#565656',

     '--texto-branco': '#fff',
     '--sombra': '#ffffff68',
     '--input-bg-light': '#fc939380',
     '--cards-branco': '#232424',
     '--cards-font-color': '#fff',
     '--first-card-font-color': '#fff',
     '--h2-config-php-ttl-color': '#fff',
     '--texto-preto':'#fff',
     '--modal-txts-color': '#eee',
     '--placeholder-input-modal':' #fff',
}

inputContainer.addEventListener('change', ()=> {

    const ischecado = inputContainer.checked;
    ischecado ? carregarTema(temaDark) : carregarTema(temaLight)

})

function carregarTema(tema){                               
  
    for(let prop in tema) {
          propriedadeColor(prop, tema[prop])
    }

    salavarLocal(tema)
}

function propriedadeColor(propriedade , value) {
         mudarElement.style.setProperty(propriedade, value)
}

function salavarLocal(tema){
    localStorage.setItem('tema', JSON.stringify(tema))
}

function getTemaStorage(){
    const tema = JSON.parse( localStorage.getItem('tema'));
    if(verifTema(tema, temaDark)) inputContainer.checked = true
    carregarTema(tema)
}

function verifTema(primeTema, segundoTema){
    for(let prop in primeTema) {
        if(primeTema[prop] != segundoTema[prop]) return false
    }
    return true
}

// instruções hora e minutos 
setInterval(() => {
        // Data
const data = new Date();

//hora 
const hora = data.getHours()

//minutos 
const minutos = data.getMinutes()

document.getElementById('horaDia').innerHTML = hora
document.getElementById('minDia').innerHTML = minutos
}, 1);


