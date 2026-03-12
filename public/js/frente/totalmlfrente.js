import totalpreciofrente from "./totalpreciofrente.js";

export default function totalmlfrente(materialSeleccionado){
    //materialSeleccionado guarda el id del material seleccionado
    let tabla = document.getElementById('tablaFrente');
    let metrosLineales = tabla.querySelectorAll('td.metrosLineales > input');
    let totalMetrosLineales= 0;
    
    for(let i = 0; i < metrosLineales.length; i++){
        totalMetrosLineales += parseFloat(metrosLineales[i].value) || 0;
    }

    if (document.getElementById('totalmlfrente') != null) {
        document.getElementById('totalmlfrente').innerHTML = (totalMetrosLineales).toFixed(2);
        totalpreciofrente(materialSeleccionado, totalMetrosLineales);
    }
    
}