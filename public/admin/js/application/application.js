$(document).ready(function () {

    $(".modal").on("hidden.bs.modal", function(){
        $("#application_form")[0].reset();
        $("#preview_application_image").hide(); // Hide the preview image after successful save
        $(".error").html('');
        $("#color_value").val('');
    });
    console.log("ready");

    var table = $('#applicationtable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.application_get_data, // ✅ changed
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    }); 

    $("#Saveapplication").on('click', function(){ // ✅ changed button ID
        if(valid_application() & valid_application_status() & validateAndPreviewImage()){
            var application_id = $("#application_id").val();

            if (application_id) {
                var url = window.APP_URLS.applicationUpdate.replace(':id', application_id);
            } else {
                var url = window.APP_URLS.applicationStore;
            }

            var formData = new FormData($("#application_form")[0]);
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#message-pop-up").removeClass('alert-success alert-warning');
                    if(response.result){
                        $('#application_modal').modal('hide');
                        $("#application_form")[0].reset();
                        $("#message-pop-up").attr('style' , 'display:block')
                            .addClass('alert-success');
                        $("#success-message").html(response.message);
                        $("#preview_application_image").hide(); // ✅ changed
                        $("#color_value").val('');
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none');
                        }, 3000);
                        table.draw();
                    } else {
                        $('#application_modal').modal('hide');
                        $("#application_form")[0].reset();
                        $("#message-pop-up").attr('style' , 'display:block')
                            .addClass('alert-warning');
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none');
                        }, 3000);
                    }
                },
                error: function (jqXHR) {
                    console.table(jqXHR);
                }
            });
        } else {
            return false;
        }
    });

    $(document).on('click', '.edit_application', function(){ // ✅ changed class
        var application_id = $(this).data('id');
        var url = window.APP_URLS.application_edit_data.replace(':id', application_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response) {
                if(response.result){
                    $("input[name='application_status']").prop('checked', false);
                    $('#application_modal').modal('show');
                    $("#application_id").val(response.data.id);
                    $("#application_name").val(response.data.name);
                    $("#alt").val(response.data.alt);
                    $("input[name='application_status'][value='" + response.data.status + "']").prop('checked', true);

                    if (response.data.application_image) { // ✅ changed
                        $("#preview_application_image").show()
                            .attr('src',window.APP_URLS.image_path + response.data.application_image);
                    } 
                } else {
                    $("#message-pop-up").attr('style' , 'display:block')
                        .addClass('alert-warning');
                    $("#success-message").html(response.message);
                    setTimeout(() => {
                        $("#message-pop-up").attr('style' , 'display:none');
                    }, 3000);
                }
            },
            error: function (jqXHR) {
                console.table(jqXHR);
            }
        });
    });

    $(document).on('click', '.delete_application', function(){ // ✅ changed class
        var application_id = $(this).data('id');
        var url = window.APP_URLS.application_delete_data.replace(':id', application_id);
        var confirm_delete = confirm("Are you sure you want to delete?");
        if(confirm_delete){
            $.ajax({
                type: "DELETE",
                url: url,
                headers: {
                    'X-CSRF-TOKEN': window.APP_URLS.csrfToken
                },
                success: function (response) {
                    if(response.result){
                        $("#message-pop-up").attr('style' , 'display:block')
                            .addClass('alert-success');
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none');
                        }, 3000);
                        table.draw();
                    } else {
                        $("#message-pop-up").attr('style' , 'display:block')
                            .addClass('alert-warning');
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none');
                        }, 3000);
                    }
                },
                error: function (jqXHR) {
                    console.table(jqXHR);
                }
            });
        }
    });

    function valid_application(){
        if($("#application_name").val() == ''){
            $("#span_application").text("Enter Application Name. This field is required.");
            return false;
        } else {
            $("#span_application").text("");
            return true;
        }
    }

    function valid_application_status() {
        if ($("input[name='application_status']:checked").length === 0) {
            $("#span_application_status").text("Please select an application status.");
            return false;
        } else {
            $("#span_application_status").text("");
            return true;
        } 
    }
});

function validateAndPreviewImage() {
    const input = document.getElementById("application_image"); // ✅ changed
    const file = input.files[0];
    const errorSpan = document.getElementById("span_application_image"); // ✅ changed
    const previewImg = document.getElementById("preview_application_image"); // ✅ changed
    const appId = document.getElementById("application_id")?.value;

    if (appId && !file) {
        errorSpan.innerText = "";
        return true;
    }
    if (!file) {
        errorSpan.innerText = "Application image is required.";
        previewImg.style.display = "none";
        return false;
    }

    if (!file.type.startsWith("image/")) {
        errorSpan.innerText = "Only image files are allowed.";
        input.value = "";
        previewImg.style.display = "none";
        return false;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.style.display = "block";
        errorSpan.innerText = "";
    }
    reader.readAsDataURL(file);
    return true;
}
