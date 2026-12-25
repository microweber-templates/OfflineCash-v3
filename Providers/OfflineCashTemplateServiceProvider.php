<?php

namespace Templates\OfflineCash\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class OfflineCashTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'OfflineCash';

    protected string $moduleNameLower = 'offlinecash';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
