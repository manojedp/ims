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