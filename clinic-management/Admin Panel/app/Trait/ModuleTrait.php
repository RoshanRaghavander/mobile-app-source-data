<?php

namespace App\Trait;

trait ModuleTrait
{
    protected string $moduleLangKey = '';
    protected string $moduleName = '';
    protected string $moduleIcon = '';

    protected function initializeModuleTrait(string $moduleLangKey, string $moduleName, string $moduleIcon = ''): void
    {
        $this->moduleLangKey = $moduleLangKey;
        $this->moduleName = $moduleName;
        $this->moduleIcon = $moduleIcon;
    }
}
