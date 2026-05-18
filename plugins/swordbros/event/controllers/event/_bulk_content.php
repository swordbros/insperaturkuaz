<?php if(request()->get('bulk')){ ?>
<table id="table-bulkdate" class="table table-bordered" style="display: inline-block;">
    <tr>
        <td>#</td>
        <td>Başlama</td>
        <td>Bitiş</td>
        <td></td>
    </tr>
    <tr>
        <td>&#10095;</td>
        <td><input class="bulk-date-start" name="bulkdate[0][start][date]" type="date"><input class="bulk-time-start" name="bulkdate[0][start][time]" type="time"></td>
        <td><input class="bulk-date-end" name="bulkdate[0][end][date]" type="date"><input class="bulk-time-end" name="bulkdate[0][end][time]" type="time"></td>
        <td><button type="button" tabindex="0" class="backend-toolbar-button icon-only btn-delete-bulkdate"><i class="icon-delete"></i></button></td>
    </tr>
</table>
    <button id="btn-copy-bulkdate" type="button" tabindex="0"  class="backend-toolbar-button icon-only" ><i class="icon-plus"></i></button>
<?php } ?>
