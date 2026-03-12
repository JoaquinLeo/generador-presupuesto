import totalmlfrente from "./totalmlfrente.js";

export default function control_frente(){

    let frentes = document.querySelector('#agregarFrente').dataset.frentes;    
    frentes = JSON.parse(frentes);
    let i = frentes.length;
    let filas = frentes.length;

    for (let j = 0; j < i; j++) {
        $('#filaFrente').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="frentes[`+j+`][cantidad]" class="frente`+j+` form-control border-2 border-success" value=`+frentes[j].cantidad+` placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark metrosLineales">
                        <input type="number" min="0" step="any" name="frentes[`+j+`][largo]" id="largoFrente`+j+`" class="frente`+j+` form-control border-2" value=`+frentes[j].largo+` placeholder="largo" required />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-frente-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(j == 0){
            $('#tablaFrente').append(
                `
                    <tfoot id="frentefoot" class="thead-dark">
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Metros lineales
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmlfrente">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Precio Metro lineal
                            </th>
                            <th colspan=2 class="border border-dark">
                                <input type="number" min="0" step="any" name="preciomlmanoobra" id="preciomlmanoobra" class="form-control" placeholder="precio metro lineal" value=`+frentes[j].metro_lineal+` required/>
                            </th>
                        </tr>
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Mano de obra
                            </th>
                            <th colspan=2 class= "border border-dark" id="manoobra">
                            </th>
                        </tr> 
                        <tr>
                            <th colspan=3 class= "border border-dark">
                                Frente Total
                            </th>
                        </tr> 
                        <tr> 
                            <th colspan=1 class="border border-dark" id="totalDolarFrente">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosFrente">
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
            totalmlfrente(materialSeleccionado.value); 
        }
    }  

    $('#agregarFrente').click(function(){
        $('#filaFrente').append(
            `
                <tr>
                    <td class= "border border-dark">
                        <input type="number" min="1" step="1" name="frentes[`+i+`][cantidad]" class="frente`+i+` form-control border-2 border-success" value=1 placeholder="cantidad" required />
                    </td>
                    <td class= "border border-dark metrosLineales">
                        <input type="number" min="0" step="any" name="frentes[`+i+`][largo]" id="largoFrente`+i+`" class="frente`+i+` form-control border-2" placeholder="largo" required />
                    </td>
                    <td class="text-center">
                        <button type="button" class="eliminar-frente-fila" >
                            <img src="../../svg/eliminar.svg" width="20" height="20" alt="Ver" title="Eliminar">
                        </button>
                    </td>
                </tr>
            `
        )
        if(filas == 0){
            $('#tablaFrente').append(
                `
                    <tfoot id="frentefoot" class="thead-dark">
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Metros lineales
                            </th>
                            <th colspan=2 class="border border-dark" id="totalmlfrente">
                            
                            </th>
                        </tr>
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Precio Metro lineal
                            </th>
                            <th colspan=2 class="border border-dark">
                                <input type="number" min="0" step="any" name="preciomlmanoobra" id="preciomlmanoobra" class="form-control" placeholder="precio metro lineal" required/>
                            </th>
                        </tr>
                        <tr>
                            <th colspan=1 class= "border border-dark">
                                Mano de obra
                            </th>
                            <th colspan=2 class= "border border-dark" id="manoobra">
                            </th>
                        </tr> 
                            <th colspan=3 class= "border border-dark">
                                Frente Total
                            </th>
                        </tr> 
                        <tr> 
                            <th colspan=1 class="border border-dark" id="totalDolarFrente">
                                US$
                            </th>
                            <th colspan=2 class= "border border-dark" id="totalPesosFrente">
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

    $(document).on('click','.eliminar-frente-fila',function(){
        $(this).parents('tr').remove();
        let select = document.getElementById("material_id");
        let materialSeleccionado = select.options[select.selectedIndex];
        totalmlfrente(materialSeleccionado.value);
        filas--;
        if(filas == 0){
            $($('#frentefoot')).remove();
        }
    })

}