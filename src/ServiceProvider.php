<?php

namespace Digisoul\PrivateCaptcha;

use Digisoul\PrivateCaptcha\Tags\Captcha;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'privateCaptcha';

    protected $tags = [
        Captcha::class
    ];

    protected $listen = [
        \Statamic\Events\FormSubmitted::class => [Listeners\HandleCaptcha::class],
    ];

    public function bootAddon()
    {
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path("views/vendor/{$this->viewNamespace}"),
        ], 'private-captcha-views');
    }
}
