
export default function totalpreciopresupuesto(){


    let dolar = document.querySelector('#selectMateriales').dataset.dolar;
    dolar = JSON.parse(dolar);

    let tabla = document.getElementById('tablaPresupuesto');
    let pesosPresupuesto = tabla.querySelectorAll('td > input');
    let totalPesosPresupuesto= 0;

    for(let i = 0; i < pesosPresupuesto.length; i++){
        if (pesosPresupuesto[i].value != "") {
            if((pesosPresupuesto[i]).classList[0] == "formateado"){
                totalPesosPresupuesto += parseFloat((pesosPresupuesto[i].value).replaceAll(".","")) || 0;
            }
            else{
                totalPesosPresupuesto += parseFloat(pesosPresupuesto[i].value);
            }
            
        }
    }

    // Renella el total en la Tabla presupuesto para pesos y dolares
    document.getElementById('totalPesosPresupuesto').innerHTML = Intl.NumberFormat("es-AR" ,{
        style : "currency",
        currency : "ARS"
    }).format(totalPesosPresupuesto.toFixed(2));

    document.getElementById('totalDolarPresupuesto').innerHTML = Intl.NumberFormat("es-AR" ,{
        style : "currency",
        currency : "USD",
    }).format((totalPesosPresupuesto / dolar[0].precio).toFixed(2));
    // ---------------------------------------------


    // Renella el total een los inputs de la tabla presupuestos para pesos y dolares
    document.getElementById('totalPesosPresupuestoInput').value = totalPesosPresupuesto;

    document.getElementById('totalDolarPresupuestoInput').value = (totalPesosPresupuesto / dolar[0].precio);
    // ---------------------------------------------

}