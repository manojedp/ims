
var currentPhone = "";
var currentInstance = 1;
$(function(){

    loadConversations();

    const evt = new EventSource(
        "http://api.whatsapp.sailbsl.in:3000/api/events"
    );

    evt.onmessage = function(e){

        const data = JSON.parse(e.data);

        //console.log("LIVE EVENT", data);

        loadConversations();

        if(currentPhone!=""){

            openConversation(
                currentPhone,
                currentInstance
            );

        }

    };

});
//-----------------------------------------
function loadConversations(){

    console.log("Conversation API URL =", API_CONVERSATION.list);
    
    $.get(API_CONVERSATION.list, function(res){

        
        if(!res.success){

            return;

        }

        
        let html = "";

        res.conversations.forEach(function(c){

            let preview = "";

            if(c.message && c.message.trim() !== ""){

                preview = c.message.length > 35
                    ? c.message.substring(0,35) + "..."
                    : c.message;

            }
            else{

                switch(c.message_type){

                    case "imageMessage":
                        preview = "🖼 Image";
                        break;

                    case "videoMessage":
                        preview = "🎥 Video";
                        break;

                    case "documentMessage":
                        preview = "📄 Document";
                        break;

                    case "contactMessage":
                        preview = "👤 Contact";
                        break;

                    case "reactionMessage":
                        preview = "😀 Reaction";
                        break;

                    case "conversation":
                    case "extendedTextMessage":
                    case "TEXT":
                        preview = "💬 Text";
                        break;

                    default:
                        preview = "📎 " + (c.message_type || "Attachment");

                }

            }

            const name = c.push_name && c.push_name.trim() !== ""
                ? c.push_name
                : c.phone;

            const dt = new Date(c.last_message);

            const today = new Date();

            let timeText = "";

            if(dt.toDateString() === today.toDateString()){

                timeText = dt.toLocaleTimeString([],{
                    hour:"2-digit",
                    minute:"2-digit"
                });

            }
            else{

                timeText = dt.toLocaleDateString();

            }

            console.log({
            phone: c.phone,
            instance: c.instance_id,
            name: name,
            type: c.message_type
        });
        
            html += `
<li class="list-group-item list-group-item-action"

    style="cursor:pointer"

    onclick="openConversation('${c.phone}', ${c.instance_id})">

    <div class="d-flex justify-content-between">

        <b>${name}</b>

        <small class="text-muted">

            ${timeText}

        </small>

    </div>

    <div class="text-muted">

        ${c.phone}

    </div>

    <div class="small text-secondary">

        ${preview}

    </div>

    <span class="badge badge-primary float-right">

        ${c.total_messages}

    </span>

</li>
`;

        });

        $("#conversationList").html(html);

    }, "json");

}
//------------------------


function escapeHtml(text){

    return $("<div>").text(text || "").html();

}

function openConversation(phone, instance) {

     //console.log("OPEN PHONE =", phone);

    $("#chatTitle").text(phone);

    currentPhone = phone;
    currentInstance = instance;

    $.get(API_CONVERSATION.details + "/" + phone, function (res) {

         //console.table(
         //   res.messages.map(m => ({
         //       type: m.message_type,
         //       direction: m.direction,
         //       mime: m.mime_type,
         //       media: m.media_path,
         //       created: m.created_at
         //   }))
       // );

        if (!res.success) {

            showToast("Error", res.message, "error");
            return;

        }

        let html = "";

        res.messages.forEach(function (m) {

            const direction = normalizeDirection(m.direction);
            let cls = direction === "OUT" ? "chat-out" : "chat-in";

            const t = new Date(m.created_at || m.timestamp || Date.now());

            const time = t.toLocaleTimeString([], {
                hour: "2-digit",
                minute: "2-digit"
            });

            const mediaUrl =
                BASE_URL +
                "/media?file=" +
                encodeURIComponent((m.media_path || "").replace(/\\/g, "/"));

            const msgText = m.message || m.text || m.content || m.body || m.caption || "";
            const messageType = String(m.message_type || m.type || "");

            let content = "";

            //console.log("MSG", {
            //    type: messageType,
            //    mime: m.mime_type,
            //    media: m.media_path,
            //    url: mediaUrl
            //});
            // TEXT-------------------------------------------------
            //==============================
            // Message Renderer
            //==============================

            if (
                messageType === "TEXT" ||
                messageType === "conversation" ||
                messageType === "extendedTextMessage" ||
                messageType === "textMessage"
            ) {

                content = escapeHtml(msgText || "");

            }
            else if (
                m.mime_type &&
                m.mime_type.startsWith("image/")
            ) {

                content = `
                    <a href="${mediaUrl}" target="_blank">

                        <img
                            src="${mediaUrl}"
                            class="img-fluid rounded mb-2"
                            style="max-width:260px;cursor:pointer;">

                    </a>

                    ${m.caption
                        ? "<br>" + escapeHtml(m.caption)
                        : ""}

                `;

            }
            else if (
                m.mime_type &&
                m.mime_type.startsWith("video/")
            ) {

                content = `
                    <video
                        controls
                        style="max-width:260px">

                        <source
                            src="${mediaUrl}"
                            type="${m.mime_type}">

                    </video>

                    ${m.caption
                        ? "<br>" + escapeHtml(m.caption)
                        : ""}

                `;

            }
            else if (
                m.mime_type &&
                m.mime_type.startsWith("audio/")
            ) {

                content = `
                    <audio controls>

                        <source
                            src="${mediaUrl}"
                            type="${m.mime_type}">

                    </audio>
                `;

            }
            else if (m.mime_type === "application/pdf") {

                content = `
                    <a href="${mediaUrl}" target="_blank">

                        <i class="fas fa-file-pdf fa-3x text-danger"></i>

                        <br>

                        ${escapeHtml(m.file_name)}

                    </a>

                    ${m.caption
                        ? "<br>" + escapeHtml(m.caption)
                        : ""}

                `;

            }
            else if (m.message_type === "contactMessage") {

                content = `
                    <i class="fas fa-address-card fa-2x text-primary"></i>

                    <br>

                    Contact
                `;

            }
            else if (m.message_type === "locationMessage") {

                content = `
                    <i class="fas fa-map-marker-alt fa-2x text-danger"></i>

                    <br>

                    Location
                `;

            }
            else {

                content = `
                    <a href="${mediaUrl}" target="_blank">

                        <i class="fas fa-paperclip fa-2x"></i>

                        <br>

                        ${escapeHtml(m.file_name || m.message_type)}

                    </a>
                `;

            }
            //------------------------------

            html += `
<div class="${cls}">

    <div>

        <b>${m.message_type}</b>

        <br>

        ${content}

    </div>

    <div class="chat-time">

        ${time}

        &nbsp;

        <span class="chat-status">

            ${getStatusIcon(m)}
        </span>

    </div>

</div>
`;

        });

        $("#chatArea").html(html);

        $("#chatArea").scrollTop($("#chatArea")[0].scrollHeight);

    }, "json");

}

$("#btnReply").click(sendReply);

$("#replyMessage").keypress(function(e){

    if(e.which==13){

        sendReply();

    }

});


function sendReply(){

    let msg=$("#replyMessage").val().trim();

    if(currentPhone==""){

        showToast("Warning","Select a conversation","warning");

        return;

    }

    if(msg==""){

        return;

    }

    $.post(API_CONVERSATION.reply,{

        instance_id:currentInstance,

        phone:currentPhone,

        message:msg

    },function(res){

        if(res.success){

            $("#replyMessage").val("");

            openConversation(currentPhone,currentInstance);

            showToast("Success","Message Queued");

        }
        else{

            showToast("Error",res.message,"error");

        }

    },"json");

}


function normalizeDirection(direction){

    const dir = String(direction || "").toUpperCase();

    if (dir === "OUT" || dir === "OUTGOING" || dir === "SENT") {
        return "OUT";
    }

    if (dir === "IN" || dir === "INCOMING" || dir === "RECEIVED") {
        return "IN";
    }

    return "IN";

}

function getStatusIcon(m){

    if(normalizeDirection(m.direction) === "IN"){

        return "📥 RECEIVED";

    }

    switch(m.display_status){

        case "PENDING":

            return "🕒 Pending";

        case "SENT":

            return "✓ Sent";

        case "DELIVERED":

            return "✓✓ Delivered";

        case "READ":

            return "✓✓ Read";

        case "PLAYED":

            return "▶ Played";

        case "FAILED":

            return "❌ Failed";

        default:

            return m.display_status;

    }

}