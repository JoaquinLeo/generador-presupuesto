import totalpreciopresupuesto from "../presupuesto/totalpreciopresupuesto.js";

export default function totalpreciomesada(materialSeleccionado, totalMetrosCuadrados){
    
    //obtengo la variable enviada en el div del select. Esta variable contiene el precio y el tipo de moneda de cada material
    let precio = document.querySelector('#selectMateriales').dataset.precio;
    precio = JSON.parse(precio);

    let dolar = document.querySelector('#selectMateriales').dataset.dolar;
    dolar = JSON.parse(dolar);

    let totalPrecioPesosMesada = 0;
    let totalPrecioDolarMesada = 0;

    if (materialSeleccionado == "") {
        document.getElementById('totalPesosMesada').innerHTML = "$";
        document.getElementById('totalDolarMesada').innerHTML = "US$";
    }
    else{
        precio.forEach(material => {
            if (material.id == materialSeleccionado) {
                if (material.tipo_moneda == "DOLAR") {
                    totalPrecioPesosMesada = material.precio * totalMetrosCuadrados * dolar[0].precio;
                    totalPrecioDolarMesada = material.precio * totalMetrosCuadrados;
                }
                else{
                    totalPrecioPesosMesada = material.precio * totalMetrosCuadrados;
                    totalPrecioDolarMesada = material.precio * totalMetrosCuadrados / dolar[0].precio;
                }
            } 
        });

        // Renella el total en la Tabla mesada para pesos y dolares
        document.getElementById('totalPesosMesada').innerHTML =  Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "ARS"
        }).format(totalPrecioPesosMesada.toFixed(2));

        document.getElementById('totalDolarMesada').innerHTML = Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "USD",
        }).format(totalPrecioDolarMesada.toFixed(2));
        // ---------------------------------------------

        // Renella el total en los inputs mesada para pesos y dolares
        document.getElementById('totalPesosMesadaInput').value = totalPrecioPesosMesada;

        document.getElementById('totalDolarMesadaInput').value = totalPrecioDolarMesada;
        // ---------------------------------------------
        
        // Renella el total en el input mesada para tabla presupuesto
        let partesNumero = totalPrecioPesosMesada.toFixed(2).split(".");
        partesNumero[0] = partesNumero[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    
        document.getElementById('totalPesosMesadaPresupuesto').value = partesNumero.join(",");
        // ---------------------------------------------    

        totalpreciopresupuesto();
    }
}