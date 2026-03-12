import totalpreciozocalo from "./totalpreciozocalo.js";

export default function totalmlzocalo(materialSeleccionado){
    //materialSeleccionado guarda el id del material seleccionado
    let tabla = document.getElementById('tablaZocalo');
    let metrosLineales = tabla.querySelectorAll('td.metrosLineales > input');
    let totalMetrosLineales= 0;
    for(let i = 0; i < metrosLineales.length; i++){
        totalMetrosLineales += parseFloat(metrosLineales[i].value) || 0;
    }

    if (document.getElementById('totalmlzocalo') != null) {
        document.getElementById('totalmlzocalo').innerHTML = (totalMetrosLineales).toFixed(2);
        totalpreciozocalo(materialSeleccionado, totalMetrosLineales);    
    }
}