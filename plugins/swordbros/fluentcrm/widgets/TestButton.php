<?php namespace Swordbros\FluentCrm\Widgets;

use Backend\Classes\WidgetBase;
use Flash;

class TestButton extends WidgetBase
{
    public function render()
    {
        return $this->makePartial('testbutton');
    }

    public function onDoTestAccount()
    {
        // Burada istediğin işlemi yapabilirsin.
        Flash::success('Test işlemi başarıyla tamamlandı!');
        return ['#testbutton-result' => '<p class="text-success">İşlem tamamlandı.</p>'];
    }
}
