import totalmlfrente from "./frente/totalmlfrente.js";
import totalmcmesada from "./mesada/totalmcmesada.js";
import totalpreciopresupuesto from "./presupuesto/totalpreciopresupuesto.js";
import totalmlzocalo from "./zocalo/totalmlzocalo.js";

const d = document;

export default function validarformulariopresupuesto() {

    let select = document.getElementById("material_id");

    select.addEventListener("change", function(){

        let materialSeleccionado = this.options[this.selectedIndex];
        
        // materialSeleccionado.value guarda el id del material seleccionado

        if (materialSeleccionado.value !== "") {
            select.classList.remove("border-danger");
            select.classList.add("border-success");
        }else{
            select.classList.remove("border-success");
            select.classList.add("border-danger");
        }

        let precio = document.querySelector('#selectMateriales').dataset.precio;
        precio = JSON.parse(precio);

        let dolar = document.querySelector('#selectMateriales').dataset.dolar;
        dolar = JSON.parse(dolar);

        if (materialSeleccionado.value != "") {
            
            precio.forEach(material => {
                if (material.id == materialSeleccionado.value) {
                    if (material.tipo_moneda == "DOLAR") {
                        document.getElementById('precioMaterial').innerHTML = "Precio: " + Intl.NumberFormat("es-AR" ,{
                            style : "currency",
                            currency : "USD",
                        }).format(material.precio);
                        document.getElementById('precioMaterialInput').value = (material.precio * dolar[0].precio).toFixed(2);  
                    }
                    else{
                        document.getElementById('precioMaterial').innerHTML = "Precio: "+ Intl.NumberFormat("es-AR" ,{
                            style : "currency",
                            currency : "ARS",
                        }).format(material.precio);
                        document.getElementById('precioMaterialInput').value = material.precio.toFixed(2); 
                    }
                } 
            });
        }
        else{
            document.getElementById('precioMaterial').innerHTML = "Precio: Debe elegir un material" ;
            document.getElementById('totalPesosMesadaPresupuesto').value =  null;
            document.getElementById('totalPesosZocaloPresupuesto').value =  null;
            document.getElementById('totalPesosFrentePresupuesto').value =  null;
            document.getElementById('totalPesosMesadaInput').value =  null;
            document.getElementById('totalPesosZocaloInput').value =  null;
            document.getElementById('totalPesosFrenteInput').value =  null;
            totalpreciopresupuesto();
        }
        totalmcmesada(materialSeleccionado.value);
        totalmlzocalo(materialSeleccionado.value);
        totalmlfrente(materialSeleccionado.value);
    
        
    });

    d.addEventListener("change", (e) =>{

        if(e.target.matches(".form-presupuesto [required]")){

            let elementos = document.getElementsByClassName(e.target.classList[0]);
            //console.log(e.target.classList[0]);
            let cantidad = elementos[0];
            let $input = e.target;
            
            if($input == cantidad){
                if($input.value !== "" && $input.value > 0 && Number.isInteger(Number($input.value)) != false){
                    $input.classList.remove("border-danger");
                    $input.classList.add("border-success");
                }
                else{
                    $input.classList.remove("border-success");
                    $input.classList.add("border-danger");
                }  
            }
            else if($input.value !== "" && $input.value > 0){
                $input.classList.remove("border-danger");
                $input.classList.add("border-success");
            }
            else{
                $input.classList.remove("border-success");
                $input.classList.add("border-danger");
            }
        }
    });

    d.addEventListener("keyup", (e) =>{

        if(e.target.matches(".form-presupuesto .tabla-presupuesto input")){
            totalpreciopresupuesto();
        }
    });
}
