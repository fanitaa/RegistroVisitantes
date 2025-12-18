$(init);

function init(){
    validateForm();

    $('#entrar').on("click", function(){
        $('#frm').submit();
    });
}

function validateForm(){
    $('#frm').validate({
        rules:{
            usr:{required:true, minlength:6, maxlength:120, email:true},
            contra:{required:true, minlength:4, maxlength:32}
        },
        messages:{
            usr:{
                required:'Campo requerido',
                minlength:'6 caracteres mínimo',
                maxlength:'120 caracteres máximo',
                email:'Correo inválido'
            },
            contra:{
                required:'Campo requerido',
                minlength:'4 caracteres mínimo',
                maxlength:'32 caracteres máximo'
            }
        },
        errorElement:"div",
        errorClass:"invalid",
        errorPlacement: function(error, element){
            error.insertAfter(element);
        },
        submitHandler: function(form){
            validarEntrada();
        }
    });
}

function validarEntrada(){
    var parametros = $("#frm").serialize();
    $.ajax({
        type: "POST",
        url: "validar_login.php",
        dataType: 'json',
        data: parametros,
        success: function(respuesta){
            if (respuesta.status == 1){
                window.location.href = "../Home";
            } else {
                M.toast({
                    html: respuesta.msg,
                    classes: 'rounded red lighten-2'
                });
            }
        }
    });
}
