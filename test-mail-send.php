<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Illuminate\Support\Facades\Facade::setFacadeApplication($app);

Illuminate\Support\Facades\Mail::raw('SMTP test from Lavisha Loom', function ($message) {
    $message->to('support@lavishaloom.com')
            ->subject('SMTP test from Lavisha Loom');
});

echo "MAIL SEND ATTEMPTED\n";
