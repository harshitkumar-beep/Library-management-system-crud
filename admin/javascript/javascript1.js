$(document).ready(function(){
function loadteacher(page){
    $.  ajax({
        url:"fetch_teacherdata.php",
        type:"POST",
        data :{page_no:page},

        success:function(data){
            $("#teacher-data").html(data);
        }
    });
}




$("#load-teacher").on("click",function(){
    loadteacher(1);

});



$(document).on("click",".page-link", function(e){

        e.preventDefault();

        let page = $(this).attr("id");

        loadteacher(page);

    });

});