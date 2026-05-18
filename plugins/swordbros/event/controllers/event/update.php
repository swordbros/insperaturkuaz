<?php

Block::put('breadcrumb') ?>
    <ul class="float-start">
        <?php if(isset($formModel)){?>
        <li><a href="<?=\Swordbros\Base\Controllers\Amele::event_url($formModel)?>" target="_blank"><i class=" icon-eye"></i></a></li>
        <?php } ?>
        <li><a href="<?= Backend::url('swordbros/event/event') ?>"><?= e(trans('event.plugin.events')) ?></a></li>
        <li><?= e($this->pageTitle) ?></li>
    </ul>


<?php Block::endPut() ?>

<?php if (!$this->fatalError): ?>

    <?= Form::open(['class' => 'layout']) ?>

        <div class="layout-row">
            <?= $this->formRender() ?>
        </div>

        <div class="form-buttons">
            <div class="loading-indicator-container">
                <?php if (!(\Input::get('bulk', false))): ?>
                    <button
                        type="submit"
                        data-request="onSave"
                        data-request-data="redirect:0"
                        data-hotkey="ctrl+s, cmd+s"
                        data-load-indicator="<?= e(trans('backend::lang.form.saving')) ?>"
                        class="btn btn-primary">
                        <?= e(trans('backend::lang.form.save')) ?>
                    </button>
                <?php endif; ?>
                <button
                    type="button"
                    data-request="onSave"
                    data-request-data="close:1"
                    data-hotkey="ctrl+enter, cmd+enter"
                    data-load-indicator="<?= e(trans('backend::lang.form.saving')) ?>"
                    class="btn btn-default">
                    <?= e(trans('backend::lang.form.save_and_close')) ?>
                </button>
                <button
                    type="button"
                    class="oc-icon-trash-o btn-icon danger pull-right"
                    data-request="onDelete"
                    data-load-indicator="<?= e(trans('backend::lang.form.deleting')) ?>"
                    data-request-confirm="<?= e(trans('backend::lang.form.confirm_delete')) ?>">
                </button>

                <span class="btn-text">
                    <?= e(trans('backend::lang.form.or')) ?> <a href="<?= Backend::url('swordbros/event/event') ?>"><?= e(trans('backend::lang.form.cancel')) ?></a>
                </span>
            </div>
        </div>
    <?= Form::close() ?>

<?php else: ?>
    <p class="flash-message static error"><?= e(trans($this->fatalError)) ?></p>
    <p><a href="<?= Backend::url('swordbros/event/event') ?>" class="btn btn-default"><?= e(trans('backend::lang.form.return_to_list')) ?></a></p>
<?php endif ?>
<script>
    $('#btn-copy-bulkdate').on('click', function () {
        var $table = $('#table-bulkdate');
        var $lastRow = $table.find('tr:last');
        var $clone = $lastRow.clone();

        // Benzersiz random sayı üret (örneğin timestamp + birkaç rastgele rakam)
        var newIndex = Date.now() + Math.floor(Math.random() * 1000);

        // clone içindeki tüm input name'lerini güncelle
        $clone.find('input').each(function () {
            var name = $(this).attr('name');
            if (name) {
                var newName = name.replace(/bulkdate\[\d+\]/, 'bulkdate[' + newIndex + ']');
                $(this).attr('name', newName);
            }

            // Değerleri temizle
            $(this).val('');
        });

        // Klonlanan satırı tabloya ekle
        $table.append($clone);
    });
    $(document).on('click', '.btn-delete-bulkdate', function () {
        var $table = $('#table-bulkdate');
        var rowCount = $table.find('tr').length;
        if (rowCount <= 2) {
            return;
        }
        $(this).closest('tr').remove();
    });
    $(document).on('change', 'input.bulk-date-start', function () {
        var $row = $(this).closest('tr'); // bulunduğu satır
        var $timeStart = $row.find('input.bulk-date-start');
        var $timeEnd = $row.find('input.bulk-date-end');
        if (!$timeEnd.val()) {
            $timeEnd.val($timeStart.val());
        }
    });
    $(document).on('change', 'input.bulk-time-start', function () {
        var $row = $(this).closest('tr'); // bulunduğu satır
        var $timeStart = $row.find('input.bulk-time-start');
        var $timeEnd = $row.find('input.bulk-time-end');
        if (!$timeEnd.val()) {
            $timeEnd.val($timeStart.val());
        }
    });
</script>
