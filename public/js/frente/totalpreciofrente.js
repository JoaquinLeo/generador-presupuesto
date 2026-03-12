import totalpreciopresupuesto from "../presupuesto/totalpreciopresupuesto.js";

export default function totalpreciofrente(materialSeleccionado, totalMetrosLineales){

    //obtengo la variable enviada en el div del select. Esta variable contiene el precio y el tipo de moneda de cada material
    let precio = document.querySelector('#selectMateriales').dataset.precio;
    precio = JSON.parse(precio);

    let dolar = document.querySelector('#selectMateriales').dataset.dolar;
    dolar = JSON.parse(dolar);

    let totalPrecioPesosFrente = 0;
    let totalPrecioDolarFrente = 0;
    if (materialSeleccionado == "") {
        document.getElementById('totalPesosFrente').innerHTML = "$";
        document.getElementById('totalDolarFrente').innerHTML = "US$";
    }
    else{
        precio.forEach(material => {
            if (material.id == materialSeleccionado) {
                if (material.tipo_moneda == "DOLAR") {
                    totalPrecioPesosFrente = material.precio * totalMetrosLineales * dolar[0].precio * 0.1;
                    totalPrecioDolarFrente = material.precio * totalMetrosLineales * 0.1;
                }
                else{
                    totalPrecioPesosFrente = material.precio * totalMetrosLineales * 0.1;
                    totalPrecioDolarFrente = material.precio * totalMetrosLineales / dolar[0].precio * 0.1;
                }
            } 
        });

        let precioMetroLinealManoObra = document.getElementById('preciomlmanoobra').value || 0;
        let manoObra = document.getElementById('manoobra');
        let precioManoObraPesos = precioMetroLinealManoObra * totalMetrosLineales;
        let precioManoObraDolar = precioManoObraPesos / dolar[0].precio;

        totalPrecioPesosFrente += parseFloat(precioManoObraPesos);
        totalPrecioDolarFrente += parseFloat(precioManoObraDolar);
        
        manoObra.innerHTML = Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "ARS"
        }).format((precioManoObraPesos).toFixed(2));

        // Renella el total en la Tabla frente para pesos y dolares
        document.getElementById('totalPesosFrente').innerHTML =  Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "ARS"
        }).format((totalPrecioPesosFrente).toFixed(2));

        document.getElementById('totalDolarFrente').innerHTML = Intl.NumberFormat("es-AR" ,{
            style : "currency",
            currency : "USD",
        }).format(totalPrecioDolarFrente.toFixed(2));
        // ---------------------------------------------

        // Renella el total en los inputs frente para pesos y dolares
        document.getElementById('totalPesosFrenteInput').value = totalPrecioPesosFrente;

        document.getElementById('totalDolarFrenteInput').value = totalPrecioDolarFrente;
        // ---------------------------------------------

    

        // Renella el total en el input frente para tabla presupuesto
        let partesNumero = totalPrecioPesosFrente.toFixed(2).split(".");
        partesNumero[0] = partesNumero[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        
        document.getElementById('totalPesosFrentePresupuesto').value = partesNumero.join(",");
        // ---------------------------------------------

        totalpreciopresupuesto();

    }
}