<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractSortsJsonKeysCheck;

class SortsPackageJsonCheck extends AbstractSortsJsonKeysCheck
{
    protected function file(): string
    {
        return 'package.json';
    }

    protected function policyKey(): string
    {
        return 'manifestKeyOrder.packageJson';
    }
}
