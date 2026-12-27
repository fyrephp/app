<?php
declare(strict_types=1);

use Fyre\Scheduling\Frequency;

$schedule->command('db:lock:purge', Frequency::dailyAt(2), 'UTC');
