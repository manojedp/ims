var queueTable = null;
$.fn.dataTable.ext.errMode = 'none';

$(function () {

    queueTable = $("#tblQueue").DataTable({
        responsive: true,
        pageLength: 25,
        stateSave: true,
        order: [[5, "desc"]]
    });

    console.count("loadQueue");
    loadQueue();

    setInterval(loadQueue, 5000);

});

function loadQueue() {

    $.get(API_QUEUE.list, function (res) {

        if (!res.success)
            return;

        let html = "";

        res.queue.forEach(function (r) {

            let badge = "";

            switch (r.status) {

                case "SENT":
                    badge = '<span class="badge badge-success">SENT</span>';
                    break;

                case "FAILED":
                    badge = '<span class="badge badge-danger">FAILED</span>';
                    break;

                case "PENDING":
                    badge = '<span class="badge badge-warning">PENDING</span>';
                    break;

                default:
                    badge = '<span class="badge badge-secondary">' + r.status + '</span>';

            }

            html += `
<tr>

<td>${r.queue_id}</td>

<td>${r.phone}</td>

<td>${r.message_type}</td>

<td>${badge}</td>

<td>${r.retry_count}</td>

<td>${new Date(r.created_at).toLocaleString()}</td>

<td>

<button class="btn btn-info btn-sm"
onclick="viewQueue('${r.queue_id}')"
title="View">

<i class="fas fa-eye"></i>

</button>

<button class="btn btn-warning btn-sm"
onclick="retryQueue('${r.queue_id}')"
${r.status=="FAILED"?"":"disabled"}
title="Retry">

<i class="fas fa-redo"></i>

</button>

<button class="btn btn-danger btn-sm"
onclick="deleteQueue('${r.queue_id}')"
title="Delete">

<i class="fas fa-trash"></i>

</button>

</td>

</tr>
`;

        });

        queueTable.clear();

        $("#tblQueue tbody").html(html);

        $("#tblQueue tbody tr").each(function () {
            queueTable.row.add(this);
        });

        queueTable.draw(false);

    }, "json");

}