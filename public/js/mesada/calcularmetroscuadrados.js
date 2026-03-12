import totalmcmesada from "./totalmcmesada.js";

const d = document;

export default function calcularMetrosCuadrados(){

    d.addEventListener("keyup", (e) =>{
        //El mas grande afuera , aca es un input requerido que esta dentro de la tabla mesada que esta adentro del formulario
        if(e.target.matches(".form-presupuesto .tabla-mesada [required]")){
            let elementos = document.getElementsByClassName(e.target.classList[0]);

            let cantidad = elementos[0].value || 0,
            largo = elementos[1].value || 0,
            ancho = elementos[2].value || 0;

            if(ancho != 0 && largo != 0 && cantidad != 0 && Number.isInteger(Number(cantidad)) != false){
                
                elementos[3].value = (ancho * largo * cantidad).toFixed(2); 
                elementos[3].classList.remove("border-danger");  
                elementos[3].classList.add("border-success");
            }
            else{
                elementos[3].value = (ancho * largo * cantidad).toFixed(2); 
                elementos[3].classList.remove("border-success");  
                elementos[3].classList.add("border-danger"); 
            }
            


            let select = document.getElementById("material_id");
            let materialSeleccionado = select.options[select.selectedIndex];
            //materialSeleccionado.value guarda el id del material seleccionado en el select
            totalmcmesada(materialSeleccionado.value);

            
           
        }
    })
     

}