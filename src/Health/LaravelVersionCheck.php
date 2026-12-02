<?php

namespace Limenet\LaravelBaseline\Health;

use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

class LaravelVersionCheck extends Check
{
    public function run(): Result
    {
        $major = (int) str(app()->version())->before('.')->toString();

        if ($major >= 13) {
            return Result::make()->ok(sprintf('Laravel %s is supported', app()->version()));
        }

        if ($major === 12) {
            return Result::make()->warning(sprintf('Laravel %s is supported but 13+ is recommended', app()->version()));
        }

        return Result::make()->failed(sprintf('Laravel %s is not supported, upgrade to 12+', app()->version()));
    }
}
