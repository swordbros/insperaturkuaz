<p>
    <button type="button" id="testButton" class="btn btn-primary">Test Et</button>
    <a class="btn btn-secondary" href="<?=Backend::url('swordbros/fluentcrm/export/exportlists')?>" target="_blank">Listeleri Gönder</a>
    <a class="btn btn-secondary" href="<?=Backend::url('swordbros/fluentcrm/export/exporttags')?>" target="_blank">Etiketleri Gönder</a>
</p>
<p>
    Export Cronjob Linki: <a href="<?=route('fluentcrm.exportusers')?>" target="_blank">curl -L "<?=route('fluentcrm.exportusers')?>"</a>
    <br>
    Bu link Her çalıştığında 15 kullanıcıyı aktarır. Cronjob olarak ayarlayabilirsiniz.
</p>
<script>
    $('#testButton').on('click', function () {
        $.oc.flashMsg({text: 'Lütfen bekleyiniz', class: 'warning'});
        $.ajax({
            method: 'POST',
            url: '<?=Backend::url('swordbros/fluentcrm/export/testaccount')?>',
            data: {
                _token: '<?=csrf_token()?>'
            },
            success: function (response) {
                $.oc.flashMsg({text: response.message, class: response.class});
            },
            error: function (xhr) {
                //alert('Hata oluştu: ' + xhr.responseText);
                $.oc.flashMsg({text: 'Hata oluştu'  + xhr.responseText, class: 'success'});
            }
        });
    });
</script>
