const d = document;

d.addEventListener("DOMContentLoaded", (e) =>{

    initDataTable();

})

let dataTable;
let dataTableIsInitialized=false;

const initDataTable =  () => {
    
    const dataTableOptions = {
        lengthMenu: [5,10,15,20,25,30,40,50],
        pageLength:5,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json',
        },
        columnDefs:[
            { orderable: false, targets:[6,7]},
            /* { width: "10%" , targets: 1}, */
        ],
    };

    dataTable = $('#tablaPresupuetos').DataTable(dataTableOptions)

}