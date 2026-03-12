import totalmcmesada from "./totalmcmesada.js";

export default function control_mesada(){

    let mesadas = document.querySelector('#agregarMesada').dataset.mesadas;    
    mesadas = JSON.parse(mesadas);
    let i = mesadas.length;
    let filas = mesadas.length;

    for (let j = 0; j < i; j++) {
        $('#filaMesada').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="mesadas[`+j+`][cantidad]" class="mesada`+j+` form-control border-2 border-success" value=`+mesadas[j].cantidad+` placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark">
                        <input type="number" min="0" step="any" name="mesadas[`+j+`][largo]" id="largoMesada`+j+`" class="mesada`+j+` form-control border-2" value=`+mesadas[j].largo+` placeholder="largo" required />
                    </td>
                    <td class= "border border-dark">
                        <input type="number" min="0" step="any" name="mesadas[`+j+`][ancho]" id="anchoMesada`+j+`" class="mesada`+j+` form-control border-2" value=`+mesadas[j].ancho+` placeholder="ancho" required />
                    </td>
                    <td class= "border border-dark metrosCuadrados">
                        <input type="number" name="mesadas[`+j+`][mc]" id="metrosCuadrados`+j+`" class="mesada`+j+` form-control border-2" value=`+mesadas[j].mc+` placeholder="metros²" required readonly />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-mesada-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(j == 0){
            $('#tablaMesada').append(
                `
                    <tfoot id="mesadafoot" class="thead-dark">
                        <tr>
                            <th colspan=3 class= "border border-dark">
                                Metros cuadrados
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmcmesada">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=2 class= "border border-dark">
                                Mesada Total
                            </th>
                            <th colspan=1 class="border border-dark" id="totalDolarMesada">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosMesada">
                                $
                            </th>
                        </tr> 
                    </tfoot>
                `
            )  
        }
        if (j == i-1) {

            let select = document.getElementById("material_id");
            let materialSeleccionado = select.options[select.selectedIndex];
            totalmcmesada(materialSeleccionado.value); 
        }
    }

    $('#agregarMesada').click(function(){
        $('#filaMesada').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="mesadas[`+i+`][cantidad]" class="mesada`+i+` form-control border-2 border-success" value=1 placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark">
                        <input type="number" min="0" step="any" name="mesadas[`+i+`][largo]" id="largoMesada`+i+`" class="mesada`+i+` form-control border-2" placeholder="largo" required />
                    </td>
                    <td class= "border border-dark">
                        <input type="number" min="0" step="any" name="mesadas[`+i+`][ancho]" id="anchoMesada`+i+`" class="mesada`+i+` form-control border-2" placeholder="ancho" required />
                    </td>
                    <td class= "border border-dark metrosCuadrados">
                        <input type="number" name="mesadas[`+i+`][mc]" id="metrosCuadrados`+i+`" class="mesada`+i+` form-control border-2" placeholder="metros²" required readonly />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-mesada-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(filas == 0){
            $('#tablaMesada').append(
                `
                    <tfoot id="mesadafoot" class="thead-dark">
                        <tr>
                            <th colspan=3 class= "border border-dark">
                                Metros cuadrados
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmcmesada">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=2 class= "border border-dark">
                                Mesada Total
                            </th>
                            <th colspan=1 class="border border-dark" id="totalDolarMesada">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosMesada">
                                $
                            </th>
                        </tr> 
                    </tfoot>
                `
            )  
        }
        i++;
        filas++;
        
    })

    $(document).on('click','.eliminar-mesada-fila',function(){
        $(this).parents('tr').remove();
        let select = document.getElementById("material_id");
        let materialSeleccionado = select.options[select.selectedIndex];
        totalmcmesada(materialSeleccionado.value);
        filas--;
        if(filas == 0){
            $($('#mesadafoot')).remove();
        }
    })

}