<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Stay consistent. Great systems are built one clean commit at a time.');
})->purpose('Display an inspiring quote');
