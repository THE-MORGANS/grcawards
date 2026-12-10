window.onload = function () {
    //Reference the DropDownList.
    var programYear = document.getElementById("award_year");

    //Determine the Current Year.
    var currentYear = (new Date()).getFullYear();

    var endYear = currentYear + 10;

    //Loop and add the Year values to DropDownList.
    for (var i = currentYear; i <= endYear; i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        programYear.appendChild(option);
    }
};


$(document).ready(function($){
    $("body").on('click', 'a[data-action=create]',function(e){

        let hrefo = $('a[data-action=create]').attr('href');
        $('#form-award').attr('action', hrefo);
        $("#form-award input[name=_method]").remove();
        $('#award_name, #award_location, #award_year').val('');
        $('#modal-title').html('Create Awards Program');
        $('#btn-save').html('Create');
        
    });


    $("a[data-action=status]").on('click', function () {
        let verb = $(this).attr('data-verb');
        $('#form-status').attr('action', $(this).attr('data-url'));
        $('#status-title').text(verb + ' ' + $(this).attr('data-name'));
        $('#status-submit').text(verb);
        $('#status-reason').val('');
    });

    $("a[data-action=edit]").on('click',function(e){
        let hrefo = $(this).attr('href');
        let year = $(this).attr('data-year');
        $('#form-award').attr('action', hrefo);
        $("#form-award input[name=_method]").remove();
        $('#form-award').prepend('<input type="hidden" name="_method" value="PUT">');
        $('#modal-title').html('Edit Awards Program');
        $('#award_name').val($(this).attr('data-name'));
        // Past editions aren't in the list, which starts at this year.
        if (!$('#award_year option[value="' + year + '"]').length) $('#award_year').append($('<option>').val(year).text(year));
        $('#award_year').val(year);
        $('#award_location').val($(this).attr('data-loc'));
        $('#btn-save').html('Update');
        
    });

});