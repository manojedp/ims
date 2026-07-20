let recipients = [];
let currentPage = 1;

let totalPages = 1;

let rowsPerPage = 25;

let searchText = "";

let statusFilter = "";

$(function () {

    loadInstances();

    loadBroadcastHistory(1);

    loadDashboardSummary();

    setInterval(function(){
    loadDashboardSummary();    
    loadBroadcastHistory(currentPage);

    },10000);
    // ==========================
    // Read Excel
    // ==========================

    $("#excelFile").change(function (e) {

        const file = e.target.files[0];

        if (!file)
            return;

        const reader = new FileReader();

        reader.onload = function (evt) {

            const workbook = XLSX.read(evt.target.result, {
                type: "binary"
            });

            const sheet =
                workbook.Sheets[
                    workbook.SheetNames[0]
                ];

            const rows = XLSX.utils.sheet_to_json(sheet, {
                header: 1,
                defval: ""
            });

            recipients = [];

            let startRow = 0;

            if (rows.length > 0) {

                const first =
                    String(rows[0][0])
                    .trim()
                    .toLowerCase();

                if (
                    first == "phone" ||
                    first == "mobile" ||
                    first == "mobile no" ||
                    first == "mobile number" ||
                    first == "contact" ||
                    first == "number"
                ) {

                    startRow = 1;

                }

            }

            let valid = 0;
            let invalid = 0;

            for (let i = startRow; i < rows.length; i++) {

                let phone =
                    String(rows[i][0] || "")
                    .replace(/\D/g, "");

                if (phone == "")
                    continue;

                recipients.push({
                    phone: phone
                });

                if (
                    phone.length == 10 ||
                    phone.length == 12
                ) {

                    valid++;

                }
                else {

                    invalid++;

                }

            }

            showToast(
                "Excel Loaded",
                "Valid : " +
                valid +
                " | Invalid : " +
                invalid,
                "success"
            );

            

        };

        reader.readAsBinaryString(file);

    });

    // ==========================
    // Start Button
    // ==========================

    $("#btnBroadcast").click(function () {

        if (recipients.length == 0) {

            showToast(
                "Warning",
                "Please select Excel file",
                "warning"
            );

            return;

        }

        let campaign =
            $("#campaign_name").val().trim();

        if (campaign == "") {

            showToast(
                "Warning",
                "Campaign Name Required",
                "warning"
            );

            return;

        }

        let message =
            $("#message").val().trim();

        if (message == "") {

            showToast(
                "Warning",
                "Message Required",
                "warning"
            );

            return;

        }

        $("#mCampaign").text(campaign);

        $("#mInstance").text(
            $("#instance_id option:selected").text()
        );

        $("#mRecipients").text(
            recipients.length
        );

        $("#mLength").text(
            message.length + " Characters"
        );

        $("#confirmBroadcastModal").modal("show");

    });

    // ==========================
    // Confirm Broadcast
    // ==========================

    $("#btnConfirmBroadcast").click(function () {

        $("#confirmBroadcastModal").modal("hide");

        $.ajax({

            url: API_BROADCAST.create,
            //url: BASE_URL + "/broadcast/create",

            method: "POST",

            contentType: "application/json",

            data: JSON.stringify({

                campaign_name:
                    $("#campaign_name").val(),

                instance_id:
                    $("#instance_id").val(),

                message:
                    $("#message").val(),

                recipients:
                    recipients

            }),

            success: function (res) {

                if (!res.success) {

                    showToast(
                        "Error",
                        res.message,
                        "error"
                    );

                    return;

                }

                showToast(

                    "Broadcast Created",

                    "Broadcast ID : " +
                    res.broadcast_id +
                    "\nRecipients : " +
                    res.total,

                    "success"

                );

                loadBroadcastHistory();

                $("#campaign_name").val("");

                $("#message").val("");

                $("#excelFile").val("");

                recipients = [];

            },

            error: function () {

                showToast(
                    "Error",
                    "Server Error",
                    "error"
                );

            }

        });

    });

});


function loadBroadcastHistory(page = 1) {

    $.get(API_BROADCAST.list,  {

        page:page,

        limit:rowsPerPage,
        
        search: searchText,

        status: statusFilter

    },
    function (res) {

        if (!res.success) {

            currentPage = res.page;

            totalPages = res.pages;

            showToast("Error", res.message, "error");

            return;

        }

        let html = "";

        res.broadcasts.forEach(function (b) {

            let badge = "";

            switch (b.status) {

                case "COMPLETED":

                    badge = '<span class="badge badge-success">COMPLETED</span>';

                    break;

                case "RUNNING":

                    badge = '<span class="badge badge-warning">RUNNING</span>';

                    break;

                case "FAILED":

                    badge = '<span class="badge badge-danger">FAILED</span>';

                    break;

                default:

                    badge = '<span class="badge badge-primary">' + b.status + '</span>';

            }

            html += `
            <tr>

                <td>${b.broadcast_id}</td>

                <td>${b.campaign_name}</td>

                <td>${b.instance_id}</td>

                <td>${b.total_recipients}</td>

                <td>${b.sent_count}</td>

                <td>${b.failed_count}</td>

                <td>${getStatusBadge(b.status)}</td>

                <td>${new Date(b.created_at).toLocaleString()}</td>

                <td>

                    <button
                        class="btn btn-sm btn-info"
                        onclick="viewBroadcast('${b.broadcast_id}')">

                        <i class="fas fa-eye"></i>

                        View

                    </button>

                </td>

            </tr>
            `;

        });

        if (html == "") {

            html = `
            <tr>
                <td colspan="8" class="text-center">
                    No Broadcast Found
                </td>
            </tr>
            `;

        }

        $("#tblBroadcast tbody").html(html);
        $("#pageInfo").html(

            "Page " +

            currentPage +

            " of " +

            totalPages +

            " | Total Records : " +

            res.total

        );

    }, "json");

}

function viewBroadcast(id){

    $.get(

        API_BROADCAST.details + "/" + id,

        function(res){

            if(!res.success){

                showToast(
                    "Error",
                    res.message,
                    "error"
                );

                return;

            }

            let html = "";

            res.recipients.forEach(function(r){

                let badge = "";

                switch(r.status){

                    case "SENT":

                        badge = '<span class="badge badge-success">SENT</span>';

                        break;

                    case "FAILED":

                        badge = '<span class="badge badge-danger">FAILED</span>';

                        break;

                    default:

                        badge = '<span class="badge badge-warning">'+r.status+'</span>';

                }

                html += `
                <tr>

                    <td>${r.phone}</td>

                    <td>${r.queue_id}</td>

                    <td>${badge}</td>

                </tr>
                `;

            });

            $("#broadcastDetailBody").html(html);

            $("#broadcastDetailModal").modal("show");

        },

        "json"

    );

}


function loadInstances() {

    $.get(API_MESSAGE.instances, function(res){

        console.log(res);

        if(!res.success)
            return;

        let html = "";

        res.instances.forEach(function(i){

            html += `
                <option value="${i.id}">
                    ${i.instance_name}
                </option>
            `;

        });

        $("#instance_id").html(html);

    },"json");

}

$(document).on("click","#btnPrev",function(){

    if(currentPage>1){

        loadBroadcastHistory(currentPage-1);

    }

});

$(document).on("click","#btnNext",function(){

    if(currentPage<totalPages){

        loadBroadcastHistory(currentPage+1);

    }

});


$("#rowsPerPage").change(function () {

    rowsPerPage = parseInt($(this).val());

    currentPage = 1;

    loadBroadcastHistory(1);

});

$("#txtSearch").on("keyup", function () {

    searchText = $(this).val().trim();

    currentPage = 1;

    loadBroadcastHistory(1);

});

$("#statusFilter").change(function(){

    statusFilter = $(this).val();

    currentPage = 1;

    loadBroadcastHistory(1);

});

function getStatusBadge(status){

    switch(status){

        case "COMPLETED":

            return `
            <span class="badge badge-success">
                Completed
            </span>
            `;

        case "RUNNING":

            return `
            <span class="badge badge-warning">
                Running
            </span>
            `;

        case "FAILED":

            return `
            <span class="badge badge-danger">
                Failed
            </span>
            `;

        case "PENDING":

            return `
            <span class="badge badge-secondary">
                Pending
            </span>
            `;

        default:

            return `
            <span class="badge badge-info">
                ${status}
            </span>
            `;
    }

}

function loadDashboardSummary() {

    $.get(
        BASE_URL + "/broadcast/dashboard",
        function(res){

            if(!res.success)
                return;

            $("#sumTotal").text(res.summary.total);

            $("#sumCompleted").text(res.summary.completed);

            $("#sumRunning").text(res.summary.running);

            $("#sumFailed").text(res.summary.failed);

        },
        "json"
    );

}