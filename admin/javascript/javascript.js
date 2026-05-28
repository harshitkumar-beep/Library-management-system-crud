$(document).ready(function(){
function loadstudents(page){
    $.ajax({
        url:"fetch_studentdata.php",
        type:"POST",
        data :{page_no:page},

        success:function(data){
            $("#student-data").html(data);
        }
    });
}




$("#load-students").on("click",function(){
    loadstudents(1);

});



$(document).on("click",".page-link", function(e){

        e.preventDefault();

        let page = $(this).attr("id");

        loadstudents(page);

    });

});