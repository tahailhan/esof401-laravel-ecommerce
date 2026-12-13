<?php

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\LogRecord;

class StudentContextTap
{
    /**
     * Attach student and service metadata to every Monolog record.
     */
    public function __invoke(Logger $logger): void
    {
        foreach ($logger->getHandlers() as $handler) {
            $handler->pushProcessor(function (LogRecord $record): LogRecord {
                return $record->with(extra: array_merge($record->extra, [
                    'service' => config('app.name', 'laravel-ecommerce'),
                    'student' => 'Taha İLHAN',
                    'student_id' => '20222022391',
                ]));
            });
        }
    }
}
