<span class="list-switch <?= $value ? 'is-true' : 'is-false' ?>">
    <?php if ($value): ?>
        <i class="icon-check" data-bs-toggle="tooltip" title="<?= e(Lang::get( 'backend::lang.list.column_switch_true')) ?>"></i>
    <?php else: ?>
        <i class="icon-times" data-bs-toggle="tooltip" title="<?= e(Lang::get('backend::lang.list.column_switch_false')) ?>"></i>
    <?php endif ?>
</span>
<a class="pull-right me-2 text-danger" href="<?= Backend::url('swordbros/event/event/update')?>/<?=$record->id?>?bulk=yes" data-bs-toggle="tooltip" title="<?= e(trans('swordbros.event::lang.bulkcopy')) ?>"><i class="icon-calendar"></i></a>
<a class="pull-right me-2" href="<?= Backend::url('swordbros/event/event/create')?>?from=<?=$record->id?>" data-bs-toggle="tooltip" title="<?= e(trans('swordbros.event::lang.copy')) ?>"><i class="icon-copy"></i></a>
