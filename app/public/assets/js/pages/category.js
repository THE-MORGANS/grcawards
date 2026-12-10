$(document).ready(function($){
    $("a[data-action=edit]").on('click', function () {
        $('#edit-sector-form').attr('action', $(this).attr('data-url'));
        $('#edit_sector_name').val($(this).attr('data-name'));
        $('#edit_category').val($(this).attr('data-category'));
    });

    $("a[data-action=delete]").on('click', function(e){
         let hrefo = $(this).attr('href')+"/"+ $(this).attr('data-id')+"/delete";
        $("#delete-sector-form").attr('action', hrefo);
    });

    $("button[data-close]").on('click', function(e){
        $("#delete-sector-form").attr('action', "");
    });
    $("button[data-submit]").on('click', function(e){
        e.preventDefault();
        $("#delete-sector-form").submit();
    });   
   

});
