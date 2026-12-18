<?php

require $argv[1];

use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Overtrue\LaravelSocialite\ServiceProvider;
use Overtrue\LaravelSocialite\Socialite;
use Overtrue\Socialite\SocialiteManager;

$app = new Application(dirname(__DIR__));
$app->instance('config', new Repository([
    'socialite' => [
        'github' => [
            'client_id' => 'test-client',
            'client_secret' => 'test-secret',
            'redirect' => 'https://example.test/callback',
        ],
    ],
]));

$provider = new ServiceProvider($app);
$provider->register();
Socialite::setFacadeApplication($app);
Socialite::clearResolvedInstances();

$manager = $app->make(SocialiteManager::class);
if (! $manager instanceof SocialiteManager || $manager !== $app->make(SocialiteManager::class)) {
    throw new RuntimeException('Socialite manager must be registered as a singleton.');
}
if (Socialite::getFacadeRoot() !== $manager) {
    throw new RuntimeException('Facade must resolve the registered manager.');
}
if (Socialite::create('github') !== $manager->create('github')) {
    throw new RuntimeException('Facade must resolve the configured GitHub provider.');
}

echo "Consumer integration smoke test passed.\n";
