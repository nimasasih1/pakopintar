// $('.selectpicker').selectpicker();

$(document).ready(function () {
    var counter = 0;

    $("#addrow").on("click", function () {
        var newRow = $("<tr>");
        var cols = "";

        cols += '<td><select class="form-control selectpicker" data-live-search="true" required name="txt_deffect[]"><?php foreach ($list_deffect as $data) { ?><option value="<?php echo $data['id_deffect'] ?>"><?php echo $data['deffect'] ?></option><?php } ?></select> </td>';
        cols += '<td><input type="text" class="form-control" name="txt_qty_deffect[]"/></td>';

        cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danger "  value="&times;"></td>';
        newRow.append(cols);
        $("table.order-list").append(newRow);
        counter++;
    });

    $("table.order-list").on("click", ".ibtnDel", function (event) {
        $(this).closest("tr").remove();       
        counter -= 1
    });
});  
