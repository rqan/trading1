<?php

namespace App\Providers;

use Illuminate\Database\Connectors\PostgresConnector;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', function (): PostgresConnector {
            return new class extends PostgresConnector
            {
                protected function getDsn(array $config): string
                {
                    $dsn = parent::getDsn($config);

                    if (
                        isset($config['host'])
                        && str_ends_with($config['host'], '.neon.tech')
                        && ! str_contains($dsn, 'options=')
                    ) {
                        $endpoint = explode('.', $config['host'])[0];
                        $dsn .= ";options='endpoint={$endpoint}'";
                    }

                    return $dsn;
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');
    }
}
