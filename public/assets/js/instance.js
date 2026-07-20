var instanceTable = null;


$(function () {

    loadInstances();

   
    setInterval(loadInstances, 5000);
});


function showToast(title, message, type = "success") {

    let bg = "bg-success";

    if (type === "error")
        bg = "bg-danger";

    if (type === "warning")
        bg = "bg-warning";

    let id = "toast_" + Date.now();

    let html = `
<div id="${id}" class="toast" role="alert" data-delay="3000">

<div class="toast-header ${bg} text-white">

<strong class="mr-auto">${title}</strong>

<small>Now</small>

<button type="button"
class="ml-2 mb-1 close"
data-dismiss="toast">

<span>&times;</span>

</button>

</div>

<div class="toast-body">

${message}

</div>

</div>
`;

    $("#toastContainer").append(html);

    $("#" + id).toast("show");

    $("#" + id).on("hidden.bs.toast", function () {

        $(this).remove();

    });

}

document.addEventListener("DOMContentLoaded", function () {

    document.getElementById("btnSaveInstance").addEventListener("click", function () {

        showToast("Save Clicked", "Instance save clicked");

    });

});
function loadInstances() {

    $.get(API.list, function (res) {

        if (!res.success) return;

        let html = "";

        res.instances.forEach(function (r) {

            let badge = "";
            let startDisabled = "";
            let stopDisabled = "";
            let qrDisabled = "";

            if (r.connected) {

                badge = '<span class="badge bg-success">🟢 Connected</span>';

                startDisabled = "disabled";
                qrDisabled = "disabled";

            }
            else if (r.qr_available) {

                badge = '<span class="badge bg-warning text-dark">🟡 QR Ready</span>';

                startDisabled = "disabled";
                stopDisabled = "disabled";

            }
            else {

                badge = '<span class="badge bg-danger">🔴 Offline</span>';

                stopDisabled = "disabled";
                qrDisabled = "disabled";

            }

            let phone = r.phone_number ? r.phone_number : "--";

            let lastSeen = "";

            if (r.last_seen) {

                const d = new Date(r.last_seen);

                lastSeen = d.toLocaleString();

            } else {

                lastSeen = "--";

            }

            html += `
<tr>

<td>${r.id}</td>

<td><b>${r.instance_name}</b></td>

<td>${phone}</td>

<td>${badge}</td>

<td>${lastSeen}</td>

<td>

<button class="btn btn-success btn-sm"
onclick="startInstance(${r.id})"
${startDisabled}>
<i class="fas fa-play"></i>
</button>

<button class="btn btn-warning btn-sm"
onclick="stopInstance(${r.id})"
${stopDisabled}>
<i class="fas fa-stop"></i>
</button>

<button class="btn btn-info btn-sm"
onclick="restartInstance(${r.id})">
<i class="fas fa-sync"></i>
</button>

<button class="btn btn-primary btn-sm"
onclick="showQR(${r.id})"
${qrDisabled}>
<i class="fas fa-qrcode"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteInstance(${r.id})">
<i class="fas fa-trash"></i>
</button>

</td>

</tr>
`;

        });
//---------------------------
    if (instanceTable == null) {

        $("#tblInstance tbody").html(html);

        instanceTable = $("#tblInstance").DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, "asc"]],
            stateSave: true,
            language: {
                search: "Search Instance :"
            }
        });

    } else {

        instanceTable.clear();

        $("#tblInstance tbody").html(html);

        instanceTable.rows.add($("#tblInstance tbody tr"));

        instanceTable.draw(false);

    }
//------------------------


    }, "json");

}


$(document).on("click", "#btnSaveInstance", function () {
    
    showToast("Info", "Creating instance...");
    let name = $("#instance_name").val().trim();

    if (name === "") {

        showToast("Validation", "Please enter Instance Name", "warning");

        return;

    }

    $.ajax({

        url: API.create,

        type: "POST",

        dataType: "json",

        data: {

            instance_name: name

        },

        success: function (res) {

            if (res.success) {

                $("#instance_name").val("");

                $("#addInstanceModal").modal("hide");

                loadInstances();

                showToast("Success", "Instance Created Successfully");

            } else {

                showToast("Error", res.message, "error");

            }

        },

        error: function (xhr) {

            showToast("Error", xhr.responseText, "error");

        }

    });

});


function startInstance(id){

    $.post(API.start+"/"+id,function(res){

        showToast("Success", res.message);

        loadInstances();

    },"json");

}

function stopInstance(id){

    $.post(API.stop+"/"+id,function(res){

        showToast("Success", res.message);

        loadInstances();

    },"json");

}


function restartInstance(id){

    $.post(API.restart+"/"+id,function(res){

        showToast("Success", res.message);

        loadInstances();

    },"json");

}


function deleteInstance(id){

    if (!window.confirm("Are you sure you want to delete this WhatsApp instance?\n\nThis will permanently remove the instance and its authentication data.")) {
        return;
    }

    $.ajax({
        url: API.delete + "/" + id,
        type: "DELETE",
        dataType: "json",

        success: function(res){

            if(res.success){
                showToast("Success", res.message);
                loadInstances();
            }else{
                showToast("Error", res.message, "error");
            }

        },

        error: function(xhr){

            showToast("Error", "Failed to delete instance.", "error");

        }

    });

}


function showQR(id){

    $.get(API.qr+"/"+id,function(res){

        if(!res.success){

            showToast("Success", res.message);

            return;

        }

        if(res.connected){

            $("#qrImage").hide();

            $("#qrStatus").html("<span class='text-success'><b>Already Connected</b></span>");

        }else{

            $("#qrImage").show();

            $("#qrImage").attr("src",res.qr);

            $("#qrStatus").html("<span class='text-warning'><b>Scan QR using WhatsApp</b></span>");

        }

        var qrModal=new bootstrap.Modal(document.getElementById("qrModal"));

        qrModal.show();

    },"json");

}