<?php
// Eğer API route gerekiyorsa buraya yazılır
Route::get('swordbros/fluentcrm/export/exportusers', '\Swordbros\FluentCrm\Controllers\Export@exportUsers')->name('fluentcrm.exportusers');
