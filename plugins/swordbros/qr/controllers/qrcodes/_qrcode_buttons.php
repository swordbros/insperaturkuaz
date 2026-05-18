<?php if($model->qrcode_url){ ?>
    <style>
        .qrcode-box img{
            max-width: 100%!important;
        }
    </style>

    <div class="layout-row">
        <div class="qrcode-box" id="qrcode-<?=$model->id?>" href="<?=url('qr/'.$model->qrcode_url)?>" data-qrcode_url="<?=$model->qrcode_url?>" data-width="1024" data-height="1024" style="width: 64px; height: 86px; overflow: hidden; display: block">
            <a href="javascript:void()" class="qrcode-download-pdf" data-target="#qrcode-<?=$model->id?>" >PDF</a> |
            <a href="javascript:void()" class="qrcode-download-image" data-target="#qrcode-<?=$model->id?>">PNG</a>
        </div>
        <span style="font-size: 18px;"><a href="<?=url('qr/'.$model->qrcode_url)?>" target="_blank"><?=url('qr/'.$model->qrcode_url)?></a> </span><span class="form-text">Adresine Ayarlı.</span>
        <p class="form-text text-danger">Eğer sayfa urlsini değiştirirseniz Qr Kod almadan önce sayfayı yenilemeniz gerekir...</p>
    </div>
<?php } else { ?>
    <div class="layout-row">
        <div class="qrcode-box" >
            <a href="javascript:void()" class="" data-target="#qrcode-<?=$model->id?>" >PDF</a> |
            <a href="javascript:void()" class="" data-target="#qrcode-<?=$model->id?>">PNG</a>
            <p>
                Öncelikle QR kodu oluşturmalı ve bir Url belilemelisiniz.
            </p>
        </div>
    </div>
<?php } ?>




