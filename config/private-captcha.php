<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Private Captcha Service Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for the Private Captcha service.
    |
    */

    'key' => env('PRIVATECAPTCHA_KEY'),
    'sitekey' => env('PRIVATECAPTCHA_SITEKEY'),

    /*
    |--------------------------------------------------------------------------
    | Forms Without a Captcha
    |--------------------------------------------------------------------------
    |
    | Submissions of every Statamic form are rejected unless they carry a valid
    | captcha solution. List the handles of forms that do not use the captcha
    | tag here to accept them without one.
    |
    */

    'except' => [
        // 'newsletter',
    ],
];
