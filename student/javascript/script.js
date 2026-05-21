$(document).ready(function(){

    $("#loadbooks").click(function(){

        $.ajax({

            url: "fetch_books.php",
            type: "POST",
            dataType: "json",

            success: function(data){

                let rows = "";

                $.each(data, function(index, book){

                    rows += `
                        <tr>
                            <td>${book.book_id}</td>
                            <td>${book.book_name}</td>
                            <td>${book.quantity}</td>
                            <td>${book.available_books}</td>
                            
                        </tr>
                    `;
                });

                $("#tableBody").html(rows);

            }

        });

    });

});