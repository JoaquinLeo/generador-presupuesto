import totalpreciopresupuesto from "../presupuesto/totalpreciopresupuesto.js";

export default function totalpreciozocalo(materialSeleccionado, totalMetrosLineales){

    //obtengo la variable enviada en el div del select. Esta variable contiene el precio y el tipo de moneda de cada material
    let precio = document.querySelector('#selectMateriales').dataset.precio;
    precio = JSON.parse(precio);

    let dolar = document.querySelector('#selectMateriales').dataset.dolar;
    dolar = JSON.parse(dolar);

    let totalPrecioPesosZocalo = 0;
    let totalPrecioDolarZocalo = 0;
    if (materialSeleccionado == "") {
        document.getElementById('totalPesosZocalo').innerHTML = "$";
        document.getElementById('totalDolarZocalo').innerHTML = "US$";
    }
    else{
        precio.forEach(material => {
            if (material.id == materialSeleccionado) {
                if (material.tipo_moneda == "DOLAR") {
                    totalPrecioPesosZocalo = material.precio * totalMetrosLineales * dolar[0].precio * 0.1;
                    totalPrecioDolarZocalo = material.precio * totalMetrosLineales * 0.1;
                }
                else{
                    totalPrecioPesosZocalo = material.precio * totalMetrosLineales * 0.1;
                    totalPrecioDolarZocalo = material.precio * totalMetrosLineales / dolar[0].precio * 0.1;
                }
            } 
        });


        // Renella el total en la Tabla zocalo para pesos y dolares
        document.getElementById('totalPesosZocalo').innerHTML =  Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "ARS"
        }).format(totalPrecioPesosZocalo.toFixed(2));

        document.getElementById('totalDolarZocalo').innerHTML = Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "USD",
        }).format(totalPrecioDolarZocalo.toFixed(2));
        // ---------------------------------------------

        // Renella el total en los inputs zocalo para pesos y dolares
        document.getElementById('totalPesosZocaloInput').value = totalPrecioPesosZocalo;

        document.getElementById('totalDolarZocaloInput').value = totalPrecioDolarZocalo;
        // ---------------------------------------------

    

        // Renella el total en el input zocalo para tabla presupuesto
        let partesNumero = totalPrecioPesosZocalo.toFixed(2).split(".");
        partesNumero[0] = partesNumero[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        
        document.getElementById('totalPesosZocaloPresupuesto').value = partesNumero.join(",");
        // ---------------------------------------------

        totalpreciopresupuesto();

    }
}