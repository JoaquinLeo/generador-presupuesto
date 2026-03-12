import control_frente from "./frente/frente.js";
import calcularMetrosCuadrados from "./mesada/calcularmetroscuadrados.js";
import control_mesada from "./mesada/mesada.js";
import totalpreciopresupuesto from "./presupuesto/totalpreciopresupuesto.js";
import validarformulariopresupuesto from "./validarformulariopresupuesto.js";
import calcularMetrosLinealesZocalo from "./zocalo/calcularmetroslinealeszocalo.js";
import calcularMetrosLinealesFrente from "./frente/calcularmetroslinealesfrente.js";
import control_zocalo from "./zocalo/zocalo.js";

const d = document;

d.addEventListener("DOMContentLoaded", (e) =>{

    validarformulariopresupuesto();

    //funciones para la mesada
    control_mesada();
    calcularMetrosCuadrados();

    //funciones para el zocalo
    control_zocalo();
    calcularMetrosLinealesZocalo();

    //funciones para el frente
    control_frente();
    calcularMetrosLinealesFrente();



    totalpreciopresupuesto();

})

