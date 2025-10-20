<?php

namespace App\Providers;

use App\Factories\AcfFieldGroupFactory;
use App\AcfFieldGroups\ServiceDetailsFieldGroup;
use App\AcfFieldGroups\SectionDisplayFieldGroup;
use App\AcfFieldGroups\ServicesPageFieldGroup;
use App\AcfFieldGroups\PortfolioProjectFieldGroup;
use App\AcfFieldGroups\FeaturedProjectFieldGroup;
use App\AcfFieldGroups\LocationServiceFieldGroup;
use Illuminate\Support\ServiceProvider;

class AcfServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Register ACF field group templates
        $this->app->singleton(AcfFieldGroupFactory::class, function () {
            $factory = new AcfFieldGroupFactory();

            $factory->addTemplate(new ServiceDetailsFieldGroup)
                    ->addTemplate(new SectionDisplayFieldGroup)
                    ->addTemplate(new ServicesPageFieldGroup)
                    ->addTemplate(new PortfolioProjectFieldGroup)
                    ->addTemplate(new FeaturedProjectFieldGroup)
                    ->addTemplate(new LocationServiceFieldGroup);

            return $factory;
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Register ACF field groups using the factory
        add_action('acf/init', function () {
            app(AcfFieldGroupFactory::class)->register();
        });
    }
}
