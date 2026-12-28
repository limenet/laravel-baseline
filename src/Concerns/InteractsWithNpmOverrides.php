<?php

namespace Limenet\LaravelBaseline\Concerns;

use Limenet\LaravelBaseline\Checks\AbstractCheck;
use Limenet\LaravelBaseline\Support\NpmOverrides;

/**
 * @phpstan-require-extends AbstractCheck
 */
trait InteractsWithNpmOverrides
{
    /**
     * The project's "overrides", empty without a package.json. Unlike a
     * composer "conflict", they never reach a package's consumers: npm reads
     * them from the root project only.
     */
    protected function npmOverrides(): NpmOverrides
    {
        // getPackageJson() reports a missing file, which is not a finding here.
        $packageJson = is_file($this->path('package.json')) ? $this->getPackageJson() : null;
        $lockFile = $this->path('package-lock.json');
        $lock = is_file($lockFile) ? json_decode((string) file_get_contents($lockFile), true) : null;

        return new NpmOverrides($packageJson ?? [], is_array($lock) ? $lock : null);
    }
}
