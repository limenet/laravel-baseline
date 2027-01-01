<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Adminer\AdminerConfigValidator;
use Limenet\LaravelBaseline\Checks\AbstractCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

class UsesLaravelAdminerCheck extends AbstractCheck
{
    /**
     * Package => its service provider. The setup is the same for both, so a
     * project is held to it before and after switching to the fork (see
     * doesNotUseOnecentlinLaravelAdminer).
     */
    private const PROVIDERS = [
        'limenet/laravel-adminer' => 'Limenet\LaravelAdminer\ServiceProvider',
        'onecentlin/laravel-adminer' => 'Onecentlin\Adminer\ServiceProvider',
    ];

    public function check(): CheckResult
    {
        $provider = $this->installedProvider();

        if ($provider === null) {
            return CheckResult::WARN;
        }

        // Check if TFA confirmation package is installed
        if (!$this->checkComposerPackages('wnx/laravel-tfa-confirmation')) {
            $this->addComment('Missing package: Install wnx/laravel-tfa-confirmation via "composer require wnx/laravel-tfa-confirmation"');

            return CheckResult::FAIL;
        }

        // Validate the adminer configuration
        $validator = new AdminerConfigValidator;
        $errors = $validator->validate(
            $this->path('config/adminer.php'),
            $this->path('app/Http/Kernel.php'),
            $provider,
        );

        foreach ($errors as $error) {
            $this->addComment($error);
        }

        return $errors === [] ? CheckResult::PASS : CheckResult::FAIL;
    }

    private function installedProvider(): ?string
    {
        foreach (self::PROVIDERS as $package => $provider) {
            if ($this->checkComposerPackages($package)) {
                return $provider;
            }
        }

        return null;
    }
}
