$(document).ready(function () {
    $("#searchbtn").on('keyup', function () {

        let searchtext = $(this).val();
// alert(searchtext);
        $.ajax({
            url: "search_student.php",
            method: "POST",
            data: { search: searchtext },

            success: function (response) {
                $(".table tr:gt(0)").remove();
                $("#search_result").html(response);
            }
        });
    });
});  
