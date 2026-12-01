<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('scci:analizar-anomalias --notify')
    ->hourly()
    ->withoutOverlapping()
    ->onOneServer();

Schedule::command('scci:autocorregir-datos')
    ->dailyAt('03:30')
    ->withoutOverlapping()
    ->onOneServer();

Schedule::command('scci:notificar-vencimientos')
    ->dailyAt('07:00')
    ->onOneServer();

Schedule::command('scci:reporte-semanal')
    ->weeklyOn(1, '08:00')
    ->onOneServer();

Schedule::command('scci:doctor --fix')
    ->dailyAt('06:00')
    ->withoutOverlapping()
    ->onOneServer();

Schedule::call(function () { app(\App\Http\Controllers\PlataformaController::class)->biRefresh(); })
    ->name('bi-refresh')->dailyAt('04:30')->withoutOverlapping()->onOneServer();

Schedule::command('scci:digest-trabajo')->name('digest-trabajo')->dailyAt('08:30')->withoutOverlapping()->onOneServer();

Schedule::command('scci:ventaja')->name('ventaja')->hourly()->withoutOverlapping()->onOneServer();
Schedule::command('scci:ventaja --full')->name('ventaja-full')->dailyAt('06:45')->withoutOverlapping()->onOneServer();
Schedule::command('scci:waves-ai')->name('waves-ai')->everySixHours()->withoutOverlapping()->onOneServer();
Schedule::command('scci:waves --full')->name('waves-full')->dailyAt('06:15')->withoutOverlapping()->onOneServer();
Schedule::command('scci:waves')->name('waves')->hourly()->withoutOverlapping()->onOneServer();
Schedule::command('scci:observabilidad')->name('observabilidad')->everyFiveMinutes()->withoutOverlapping()->onOneServer();
Schedule::command('scci:retenciones')->name('retenciones')->dailyAt('01:30')->withoutOverlapping()->onOneServer();
Schedule::command('scci:dr-restore')->name('dr-restore')->weeklyOn(0, '03:30')->withoutOverlapping()->onOneServer();
Schedule::command('scci:i18n-process')->name('i18n-process')->everyTenMinutes()->withoutOverlapping()->onOneServer();

Schedule::call(function () { app(\App\Services\WorkflowService::class)->escalar(); })
    ->name('workflow-escalar')->hourly()->withoutOverlapping()->onOneServer();

Schedule::command('scci:push-notificaciones')->everyMinute()->withoutOverlapping()->onOneServer();

Schedule::command('scci:sync-notificaciones')->hourly()->withoutOverlapping()->onOneServer();
Schedule::command('scci:indexar-busqueda')->dailyAt('04:00')->withoutOverlapping()->onOneServer();
Schedule::command('scci:backup-verificado')->dailyAt('02:00')->withoutOverlapping()->onOneServer();
Schedule::command('scci:revisar-duplicados')->dailyAt('05:00')->withoutOverlapping()->onOneServer();

Schedule::command('scci:slo-check')->name('slo-check')->dailyAt('06:15')->withoutOverlapping()->onOneServer();
Schedule::command('scci:smoke-e2e')->name('smoke-e2e')->dailyAt('06:30')->withoutOverlapping()->onOneServer();
