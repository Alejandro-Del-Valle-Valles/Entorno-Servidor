const VERBO_IN = document.getElementById('verbo');
const CONJUGACION_BTN = document.getElementById('conjugacion-btn');
const CONJUGAR_BTN = document.getElementById('conjugar-btn');
const RESULTADO_DIV = document.getElementById('resultado')

if(CONJUGACION_BTN) {
    CONJUGACION_BTN.addEventListener('click', () =>  {
        if(verboIsEmpty()) return;
        var verbo = VERBO_IN.value.trim();
        llamadaAjax('conjugacion', verbo);
    });
}

if(CONJUGAR_BTN) {
    CONJUGAR_BTN.addEventListener('click', () => {
        if(verboIsEmpty()) return;
        var verbo = VERBO_IN.value.trim();
        llamadaAjax('conjugar', verbo);
    });
}

const verboIsEmpty = () => VERBO_IN.value.trim() === '';

function llamadaAjax(accion, verbo) {
    var resultado = '';
    var xmlHttp = new XMLHttpRequest();
    xmlHttp.open('GET', `ejercicio03.php?accion=${accion}&verbo=${verbo}`, true);
    xmlHttp.send();
    xmlHttp.onreadystatechange = () => {
        if(xmlHttp.readyState == 4 && xmlHttp.status == 200) resultado = xmlHttp.responseText;
        else resultado = 'Error al llamar al realizar la accion';
        RESULTADO_DIV.innerHTML = resultado;
    }
}