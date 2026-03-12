import totalmlfrente from "./totalmlfrente.js";

const d = document;

export default function calcularMetrosLinealesFrente(){

    d.addEventListener("keyup", (e) =>{

        if(e.target.matches(".form-presupuesto .tabla-frente [required]")){

            let select = document.getElementById("material_id");
            let materialSeleccionado = select.options[select.selectedIndex];
            //materialSeleccionado.value guarda el id del material seleccionado en el select
            totalmlfrente(materialSeleccionado.value);  
           
        }
    })
     

}