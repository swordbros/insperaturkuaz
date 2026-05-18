<?php

use Swordbros\Qr\Models\Qrcodes;
use Swordbros\Qr\Models\Tracking;

\Route::get('/qr/{qrcode_url}', function () {

    try {
        $setting = Qrcodes::where('qrcode_url', request()->route('qrcode_url'))->first();
        if (!$setting || !$setting->redirect_url) {
            return $setting->error_description ?? 'Özür dileriz! Bir hata oluştu. Bu bizim hatamız. Lütfen daha sonra tekrar deneyiniz';
        }
        Tracking::create([
            'user_ip'       => request()->ip(),
            'redirect_url'  => $setting->redirect_url,
            'qrcode_url'  => $setting->qrcode_url,
        ]);
        if(!filter_var($setting->redirect_url, FILTER_VALIDATE_URL)) {
            return $setting->error_description ?? 'Geçersiz URL.';
        }
        return redirect($setting->redirect_url);
    } catch (\Exception $e) {
        return $setting->error_description ?? 'Özür dileriz! Bir sistem hatası oluştu. Bu bizim hatamız. Lütfen daha sonra tekrar deneyiniz';
    }
});

