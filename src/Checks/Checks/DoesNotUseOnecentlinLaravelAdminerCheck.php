<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

/**
 * limenet/laravel-adminer is the maintained fork: closed until the project
 * decides who gets in, and kept on the current Adminer release. Whether the
 * installed package is set up correctly is usesLaravelAdminer's concern.
 */
class DoesNotUseOnecentlinLaravelAdminerCheck extends AbstractCheck
{
    private const OLD_PACKAGE = 'onecentlin/laravel-adminer';

    private const NEW_PACKAGE = 'limenet/laravel-adminer';

    private const NEW_PACKAGE_MIN_PHP = '8.5';

    public function check(): CheckResult
    {
        if (!$this->project->hasComposerPackage(self::OLD_PACKAGE)) {
            return CheckResult::PASS;
        }

        if ($this->composerPackageAllowsBelow('php', self::NEW_PACKAGE_MIN_PHP)) {
            $this->addComment('Replace '.self::OLD_PACKAGE.' with '.self::NEW_PACKAGE.' once composer.json requires PHP "^'.self::NEW_PACKAGE_MIN_PHP.'", which the new package needs');

            return CheckResult::WARN;
        }

        $this->addComment('Replace '.self::OLD_PACKAGE.' with the maintained fork '.self::NEW_PACKAGE.': run `ddev composer remove --no-update '.self::OLD_PACKAGE.'`, then `ddev composer require '.self::NEW_PACKAGE.'`');
        $this->addComment('An existing config/adminer.php keeps its own middleware, which may let in every logged-in user: define the use-adminer gate and add "can:use-adminer" to the "adminer" middleware group in app/Http/Kernel.php, unless the group already checks a role or permission');
        $this->addComment('When switching, rename any Onecentlin\Adminer reference in the code and any '.self::OLD_PACKAGE.' entry under dont-discover in composer.json, and update the plugins in resources/adminer/plugins to Adminer 6 — see https://github.com/limenet/laravel-adminer#switching-from-onecentlinlaravel-adminer');

        return CheckResult::FAIL;
    }
}
