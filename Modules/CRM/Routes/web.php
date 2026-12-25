<?php

use Illuminate\Support\Facades\Route;
use App\Training\Routes as ExampleRoutes;

// Đây là điểm vào thực hành, không tuyên bố module nghiệp vụ đã hoàn thành.
// Scanner lõi đã bọc web + module.active:CRM; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/crm', '/modules/crm/examples')
    ->middleware(['auth', 'can:access CRM'])->name('modules.crm.index');
ExampleRoutes::register('CRM', 'crm');
Route::middleware(['auth', 'can:access CRM'])
    ->prefix('modules/crm')
    ->name('crm.')
    ->group(function () {

        Route::view('/workspace', 'crm::workspace')
            ->name('workspace');

        require __DIR__ . '/leads.php';

        require __DIR__ . '/opportunities.php';

        require __DIR__ . '/activities.php';

    });