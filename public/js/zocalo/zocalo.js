import totalmlzocalo from "./totalmlzocalo.js";

export default function control_zocalo(){

    let zocalos = document.querySelector('#agregarZocalo').dataset.zocalos;    
    zocalos = JSON.parse(zocalos);
    let i = zocalos.length;
    let filas = zocalos.length;

    for (let j = 0; j < i; j++) {
        $('#filaZocalo').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="zocalos[`+j+`][cantidad]" class="zocalo`+j+` form-control border-2 border-success" value=`+zocalos[j].cantidad+` placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark metrosLineales">
                        <input type="number" min="0" step="any" name="zocalos[`+j+`][largo]" id="largoZocalo`+j+`" class="zocalo`+j+` form-control border-2" value=`+zocalos[j].largo+` placeholder="largo" required />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-zocalo-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(j == 0){
            $('#tablaZocalo').append(
                `
                    <tfoot id="zocalofoot" class="thead-dark">
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Metros lineales
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmlzocalo">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=3 class= "border border-dark">
                                Zocalo Total
                            </th>
                        </tr> 
                        <tr> 
                            <th colspan=1 class="border border-dark" id="totalDolarZocalo">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosZocalo">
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
            totalmlzocalo(materialSeleccionado.value); 
        }
    } 

    $('#agregarZocalo').click(function(){
        $('#filaZocalo').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="zocalos[`+i+`][cantidad]" class="zocalo`+i+` form-control border-2 border-success" value=1 placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark metrosLineales">
                        <input type="number" min="0" step="any" name="zocalos[`+i+`][largo]" id="largoZocalo`+i+`" class="zocalo`+i+` form-control border-2" placeholder="largo" required />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-zocalo-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(filas == 0){
            $('#tablaZocalo').append(
                `
                    <tfoot id="zocalofoot" class="thead-dark">
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Metros lineales
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmlzocalo">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=3 class= "border border-dark">
                                Zocalo Total
                            </th>
                        </tr> 
                        <tr> 
                            <th colspan=1 class="border border-dark" id="totalDolarZocalo">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosZocalo">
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

    $(document).on('click','.eliminar-zocalo-fila',function(){
        $(this).parents('tr').remove();
        let select = document.getElementById("material_id");
        let materialSeleccionado = select.options[select.selectedIndex];
        totalmlzocalo(materialSeleccionado.value);
        filas--;
        if(filas == 0){
            $($('#zocalofoot')).remove();
        }
    })

}