$(init);

var table = null;
var controlador = "Controlador.php";

function init(){

    table = $('#dtVisitantes').DataTable({
        "aLengthMenu": [[10,25,50],[10,25,50]],
        "iDisplayLength": 10
    });

    $('#modalVisitante').modal();
    validateForm();

    $('#add').on("click", function(){
        limpiar();
        $('#modalVisitante').modal('open');
        $('#nombre').focus();
    });

    $('#btnGuardar').on("click", function(){
        $('#frmVisitante').submit();
    });

    $(document).on("click", '.edit', function(){
        $('#id_visitante').val($(this).data("ide"));
        $('#nombre').val($(this).data("nombre"));
        $('#apellidos').val($(this).data("apellidos"));
        $('#email').val($(this).data("email"));
        $('#telefono').val($(this).data("telefono"));
        $('#fecha_nacimiento').val($(this).data("fecha"));
        $('#categoria').val($(this).data("categoria"));
        $('select').formSelect();
        M.updateTextFields();
        $('#modalVisitante').modal('open');
    });

    $(document).on("click", '.delete', function(){
        if (!confirm("¿Deseas eliminar este visitante?")) return;

        var ide = $(this).data("ide");

        $.ajax({
            type: "POST",
            url: controlador,
            dataType: "json",
            data: { id_visitante: ide, accion: "Eli" },
            success: function(respuesta){
                if (respuesta.status == 1){
                    table.rows().every(function(){
                        if($(this.node()).attr('id') == ide){
                            this.remove();
                        }
                    });
                    table.draw();
                    M.toast({html: 'Visitante eliminado', classes: 'rounded red lighten-2'});
                }
            }
        });
    });
}

function validateForm(){
    $('#frmVisitante').validate({
        rules:{
            nombre:{required:true},
            apellidos:{required:true},
            email:{required:true,email:true},
            telefono:{required:true},
            fecha_nacimiento:{required:true},
            categoria:{required:true}
        },
        submitHandler:function(){
            guardarRegistro();
        }
    });
}

function guardarRegistro(){
    var ide = $("#id_visitante").val();
    var parametros = $("#frmVisitante").serialize();
    parametros += (ide > 0) ? "&accion=Act" : "&accion=Ins";

    $.ajax({
        type:"POST",
        url:controlador,
        dataType:"json",
        data:parametros,
        success:function(respuesta){
            if (respuesta.status == 1){
                $('#modalVisitante').modal('close');

                // Si se edita un campo , se elimina la fila vijita 
                if (ide > 0){
                    table.rows().every(function(){
                        if($(this.node()).attr('id') == ide){
                            this.remove();
                        }
                    });
                    table.draw();
                }

                // Agrega una fila nueva
                var rowNode = table.row.add([
                    respuesta.data.id_visitante,
                    respuesta.data.nombre + " " + respuesta.data.apellidos,
                    respuesta.data.email,
                    respuesta.data.telefono,
                    respuesta.data.fecha_nacimiento,
                    respuesta.data.categoria,
                    '<i class="material-icons edit" data-ide="'+respuesta.data.id_visitante+'" data-nombre="'+respuesta.data.nombre+'" data-apellidos="'+respuesta.data.apellidos+'" data-email="'+respuesta.data.email+'" data-telefono="'+respuesta.data.telefono+'" data-fecha="'+respuesta.data.fecha_nacimiento+'" data-categoria="'+respuesta.data.categoria+'">create</i> ' +
                    '<i class="material-icons delete" data-ide="'+respuesta.data.id_visitante+'">delete_forever</i>'
                ]).draw().node();

                // Asignamos el ID 
                $(rowNode).attr('id', respuesta.data.id_visitante);

                M.toast({html:'Visitante guardado', classes:'rounded green lighten-2'});
                limpiar();
            }
        }
    });
}

function limpiar(){
    $('#id_visitante').val('');
    $('#nombre').val('');
    $('#apellidos').val('');
    $('#email').val('');
    $('#telefono').val('');
    $('#fecha_nacimiento').val('');
    $('#categoria').val('');
    $('select').formSelect();
    M.updateTextFields(); 
}