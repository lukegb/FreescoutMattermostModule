<?php

namespace Modules\Mattermost\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;
use Modules\Mattermost\Entities\MattermostSettings;
use App\Misc;

class MattermostModuleServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->registerFactories();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        \Eventy::addAction('mailboxes.settings.menu', function($mailbox) {
            if (auth()->user()->isAdmin()) {
                echo \View::make('mattermost::partials/settings_menu', ['mailbox' => $mailbox])->render();
            }
        }, 80);
        \Eventy::addAction('conversation.created_by_customer', function($conversation, $thread, $customer) {
            MattermostSettings::findOrFail($conversation->mailbox_id)->sendNewConversationEvent($conversation, $thread, $customer);
        }, 20, 3);

        \Eventy::addAction('conversation.customer_replied', function($conversation, $thread, $customer) {
            MattermostSettings::findOrFail($conversation->mailbox_id)->sendNewReplyEvent($conversation, $thread, $customer);
        }, 20, 3);
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            __DIR__.'/../Config/config.php' => config_path('mattermost.php'),
        ], 'config');
        $this->mergeConfigFrom(
            __DIR__.'/../Config/config.php', 'mattermost'
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/mattermost');

        $sourcePath = __DIR__.'/../Resources/views';

        $this->publishes([
            $sourcePath => $viewPath
        ],'views');

        $this->loadViewsFrom(array_merge(array_map(function ($path) {
            return $path . '/modules/mattermost';
        }, \Config::get('view.paths')), [$sourcePath]), 'mattermost');
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/mattermost');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, 'mattermost');
        } else {
            $this->loadTranslationsFrom(__DIR__ .'/../Resources/lang', 'mattermost');
        }
    }

    /**
     * Register an additional directory of factories.
     * @source https://github.com/sebastiaanluca/laravel-resource-flow/blob/develop/src/Modules/ModuleServiceProvider.php#L66
     */
    public function registerFactories()
    {
        if (! app()->environment('production')) {
            app(Factory::class)->load(__DIR__ . '/../Database/factories');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
