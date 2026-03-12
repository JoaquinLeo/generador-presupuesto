import totalpreciomesada from "./totalpreciomesada.js";

export default function totalmcmesada(materialSeleccionado){
    //materialSeleccionado guarda el id del material seleccionado
    let tabla = document.getElementById('tablaMesada');
    let metrosCuadrados = tabla.querySelectorAll('td.metrosCuadrados > input');
    let totalMetrosCuadrados= 0;

    for(let i = 0; i < metrosCuadrados.length; i++){
        totalMetrosCuadrados += parseFloat(metrosCuadrados[i].value) || 0;
    }


    if( document.getElementById('totalmcmesada') != null){
        document.getElementById('totalmcmesada').innerHTML = (totalMetrosCuadrados).toFixed(2);
        totalpreciomesada(materialSeleccionado, totalMetrosCuadrados);
    }
    
}