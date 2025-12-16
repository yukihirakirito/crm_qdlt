<?php
namespace App\TechAPI\Contracts;
interface BaseSmsInterface {
    public static function sendBrandNameOtp(array $messages, string $campus_code);
}
