$(function () {

    loadDashboard();

    setInterval(loadDashboard, 10000);

});

function loadDashboard() {

    $.get(

        BASE_URL + "/dashboard/data",

        function (res) {

            if (!res.success) {
                return;
            }

            //====================================
            // Summary
            //====================================

            $("#dInstances").text(res.summary.instances);
            $("#dConnected").text(res.summary.connected);
            $("#dPending").text(res.summary.pendingQueue);
            $("#dBroadcast").text(res.summary.runningBroadcast);
            $("#dOutgoing").text(res.summary.outgoing);
            $("#dIncoming").text(res.summary.incoming);
            $("#dApi").text(res.summary.apiCalls);
            $("#dFailed").text(res.summary.failedQueue);

            //====================================
            // Instance Health
            //====================================

            let html = "";

            res.instances.forEach(function (i) {

                let badge = "";

                if (i.connected == 1) {

                    badge = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> CONNECTED</span>';

                }
                else if (i.status == "CONNECTING") {

                    badge = '<span class="badge badge-warning"><i class="fas fa-sync"></i> CONNECTING</span>';

                }
                else if (i.status == "QR_READY") {

                    badge = '<span class="badge badge-info"><i class="fas fa-qrcode"></i> QR READY</span>';

                }
                else {

                    badge = '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> ' + i.status + '</span>';

                }

                html += `
                <tr style="cursor:pointer;"
                    onclick="window.location=DASHBOARD_URLS.instances;">

                    <td>${i.instance_name}</td>

                    <td>${i.phone_number || "-"}</td>

                    <td>${badge}</td>

                </tr>
                `;

            });

            $("#tblInstances").html(html);

            //====================================
            // Broadcast
            //====================================

            html = "";

            res.broadcast.forEach(function (b) {

                const percent = b.total_recipients > 0
                    ? Math.round((b.sent_count * 100) / b.total_recipients)
                    : 0;

                html += `
                <tr>

                    <td>${b.campaign_name}</td>

                    <td>${getBroadcastBadge(b.status)}</td>

                    <td>

                        <div class="progress" style="height:18px;">

                            <div
                                class="progress-bar bg-success"
                                role="progressbar"
                                style="width:${percent}%">

                                ${b.sent_count}/${b.total_recipients}

                            </div>

                        </div>

                    </td>

                </tr>
                `;

            });

            $("#tblBroadcast").html(html);

            //====================================
            // Queue
            //====================================

            html = "";

            res.queue.forEach(function (q) {

                html += `
                <tr>

                    <td>

                        <small>

                            <span title="${q.queue_id}">

                                ${q.queue_id.slice(-8)}

                            </span>

                        </small>

                    </td>

                    <td>${q.phone}</td>

                    <td>${getQueueBadge(q.status)}</td>

                </tr>
                `;

            });

            $("#tblQueue").html(html);

            //====================================
            // Messages
            //====================================

            html = "";

            res.messages.forEach(function (m) {

                html += `
                <tr>

                    <td>

                        ${m.direction == "OUT"
                            ? '<span class="badge badge-success">OUT</span>'
                            : '<span class="badge badge-info">IN</span>'}

                    </td>

                    <td>${m.phone}</td>

                    <td>${getMessagePreview(m)}</td>

                </tr>
                `;

            });

            $("#tblMessages").html(html);

            //====================================
            // Last Refresh
            //====================================

            $("#lastRefresh").text(
                new Date().toLocaleTimeString()
            );

        },

        "json"

    );

}

function getQueueBadge(status) {

    switch (status) {

        case "SENT":
            return '<span class="badge badge-success">SENT</span>';

        case "PENDING":
            return '<span class="badge badge-warning">PENDING</span>';

        case "PROCESSING":
            return '<span class="badge badge-info">PROCESSING</span>';

        case "FAILED":
            return '<span class="badge badge-danger">FAILED</span>';

        default:
            return '<span class="badge badge-secondary">' + status + '</span>';

    }

}

function getBroadcastBadge(status) {

    switch (status) {

        case "COMPLETED":
            return '<span class="badge badge-success">COMPLETED</span>';

        case "RUNNING":
            return '<span class="badge badge-warning">RUNNING</span>';

        case "FAILED":
            return '<span class="badge badge-danger">FAILED</span>';

        default:
            return '<span class="badge badge-primary">' + status + '</span>';

    }

}

function getMessagePreview(m) {

    if (m.message && m.message.trim() !== "") {

        return m.message.length > 45
            ? m.message.substring(0, 45) + "..."
            : m.message;

    }

    switch (m.message_type) {

        case "TEXT":
        case "conversation":
        case "extendedTextMessage":
            return "💬 Text";

        case "imageMessage":
            return "🖼 Image" + (m.caption ? " : " + m.caption : "");

        case "videoMessage":
            return "🎥 Video" + (m.caption ? " : " + m.caption : "");

        case "documentMessage":
            return "📄 " + (m.file_name || "Document");

        case "contactMessage":
            return "👤 Contact";

        case "reactionMessage":
            return "😀 Reaction";

        case "AUTO":
            return "🤖 Auto Reply";

        case "secretEncryptedMessage":
            return "🔒 Encrypted";

        case "senderKeyDistributionMessage":
            return "🔑 Group Key";

        default:
            return "📎 " + (m.message_type || "Unknown");

    }

}