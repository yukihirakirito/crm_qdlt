<?php

use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that gets used when writing
    | messages to the logs. The name specified in this option should match
    | one of the channels defined in the "channels" configuration array.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Out of
    | the box, Laravel uses the Monolog PHP logging library. This gives
    | you a variety of powerful log handlers / formatters to utilize.
    |
    | Available Drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog",
    |                    "custom", "stack"
    |
    */

    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['daily','single'],
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => 'debug',
        ],

        'command' => [
            'driver' => 'single',
            'path' => storage_path('logs/command.log'),
            'level' => 'debug',
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/daily/laravel.log'),
            'level' => 'debug',
            'days' => 14,
            'permission' => 0664,
        ],

        'fee' => [
            'driver' => 'single',
            'path' => storage_path('logs/fee.log'),
            'level' => 'debug'
        ],

        'fee-daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/fee/fee.log'),
            'days' => 90,
            'level' => 'debug'
        ],

        'fee-semester' => [
            'driver' => 'single',
            'path' => storage_path('logs/fee/fee-semester.log'),
            'level' => 'debug'
        ],

        'schedule' => [
            'driver' => 'daily',
            'path' => storage_path('logs/schedule/schedule.log'),
            'days' => 14,
            'permission' => 0664,
            'level' => 'debug'
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => 'Laravel Log',
            'emoji' => ':boom:',
            'level' => 'critical',
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => 'debug',
            'handler' => SyslogUdpHandler::class,
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
            ],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [
                'stream' => 'php://stderr',
            ],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => 'debug',
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => 'debug',
        ],

        'sms_base' => [
            'driver' => 'single',
            'path' => storage_path('logs/sms_base.log'),
            'level' => 'debug'
        ],

        'otp_sms' => [
            'driver' => 'single',
            'path' => storage_path('logs/otp_sms.log'),
            'level' => 'debug'
        ],

        'sms' => [
            'driver' => 'daily',
            'days' => 90,
            'path' => storage_path('logs/sms/sms.log'),
            'level' => 'debug'
        ],

        'mail' => [
            'driver' => 'daily',
            'days' => 90,
            'path' => storage_path('logs/mail/mail.log'),
            'level' => 'debug'
        ],

        'exam_schedule' => [
            'driver' => 'daily',
            'days' => 90,
            'path' => storage_path('logs/exam_schedule/exam_schedule.log'),
            'level' => 'debug'
        ],

        'add_zero_point' => [
            'driver' => 'daily',
            'days' => 30,
            'path' => storage_path('logs/add_zero_point/add_zero_point.log'),
            'level' => 'debug'
        ],

        'wallet' => [
            'driver' => 'daily',
            'path' => storage_path('logs/wallet/wallet.log'),
            'level' => 'debug',
            'days' => 90,
        ],

        'debt' => [
            'driver' => 'daily',
            'path' => storage_path('logs/debt/debt.log'),
            'level' => 'debug',
            'days' => 90,
        ],

        'transcript-sync' => [
            'driver' => 'daily',
            'path' => storage_path('logs/transcript/transcript_sync.log'),
            'level' => 'debug',
            'ignore_exceptions' => false,
        ],
    ],

];
