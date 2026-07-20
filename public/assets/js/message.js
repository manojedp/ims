$(function () {

    loadInstances();

    
    $("#btnSendText").click(sendText);
    $("#btnSendFile").click(sendFile);

});
function sendFile(){

    let fd = new FormData();

    fd.append("instance_id", $("#instance_id").val());
    fd.append("phone", $("#phone").val());
    fd.append("message", $("#message").val());

    if($("#file")[0].files.length===0){

        showToast("Validation","Select a file","warning");

        return;

    }

    fd.append("file",$("#file")[0].files[0]);

    $.ajax({

        url:API_MESSAGE.sendFile,

        type:"POST",

        data:fd,

        processData:false,

        contentType:false,

        dataType:"json",

        success:function(res){

            if(res.success){

                showToast(
                    "Success",
                    "File queued successfully<br>"+res.queue_id
                );

            }else{

                showToast("Error",res.message,"error");

            }

        },

        error:function(xhr){

            showToast("Error",xhr.responseText,"error");

        }

    });

}

function loadInstances(){

    $.get(API_MESSAGE.instances,function(res){

        if(!res.success)
            return;

        let html="";

        res.instances.forEach(function(r){

            if(r.connected){

                html += `<option value="${r.id}">
                            ${r.instance_name} (${r.phone_number})
                         </option>`;

            }

        });

        $("#instance_id").html(html);

    },"json");

}
function sendText(){

    let data = {

        instance_id : $("#instance_id").val(),

        phone : $("#phone").val().trim(),

        message : $("#message").val().trim()

    };
    console.log(data);
    if(data.phone==""){

        showToast("Validation","Phone Number Required","warning");

        return;

    }

    if(data.message==""){

        showToast("Validation","Message Required","warning");

        return;

    }

    $("#btnSend").prop("disabled",true);

    $.ajax({

        url:API_MESSAGE.sendText,

        type:"POST",

        data:data,

        dataType:"json",

        success:function(res){

            $("#btnSend").prop("disabled",false);

            if(res.success){

                showToast(
                    "Success",
                    "Queued Successfully<br>Queue ID : "+res.queue_id
                );

                $("#message").val("");

            }else{

                showToast("Error",res.message,"error");

            }

        },

        error:function(xhr){

            $("#btnSend").prop("disabled",false);

            showToast("Error",xhr.responseText,"error");

        }

    });

}