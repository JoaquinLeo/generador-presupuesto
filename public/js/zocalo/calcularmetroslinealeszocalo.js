import totalmlzocalo from "./totalmlzocalo.js";

const d = document;

export default function calcularMetrosLinealesZocalo(){

    d.addEventListener("keyup", (e) =>{

        if(e.target.matches(".form-presupuesto .tabla-zocalo [required]")){

            let select = document.getElementById("material_id");
            let materialSeleccionado = select.options[select.selectedIndex];
            //materialSeleccionado.value guarda el id del material seleccionado en el select
            totalmlzocalo(materialSeleccionado.value);

            
           
        }
    })
     

}