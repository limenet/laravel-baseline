<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractSortsJsonKeysCheck;

class SortsComposerJsonCheck extends AbstractSortsJsonKeysCheck
{
    protected function file(): string
    {
        return 'composer.json';
    }

    protected function policyKey(): string
    {
        return 'manifestKeyOrder.composerJson';
    }
}
