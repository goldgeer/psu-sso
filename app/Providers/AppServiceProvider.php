<?php

namespace App\Providers;

use App\Core\v5\Lib\Database\SqlServerConnectionPolyfill;
use App\Http\Controllers\TelescopeHomeController;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Telescope\Http\Controllers\HomeController;

class AppServiceProvider extends ServiceProvider
{
    public $bindings = [

    ];
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Connection::resolverFor('sqlsrv', function ($connection, $database, $prefix, $config) {
            return new SqlServerConnectionPolyfill($connection, $database, $prefix, $config);
        });

        $this->app->bind(
            HomeController::class,
            TelescopeHomeController::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Str::macro('safe', fn($text) => iconv('UTF-8', 'ASCII//TRANSLIT', $text));

        Builder::macro('whereSmartIn', function ($column, array $values) {
            $normalValues = [];
            $likeValues = [];

            foreach ($values as $value) {
                if (in_array(strtoupper($value), ['NULL', 'NOT_NULL', 'EMPTY', 'NOT_EMPTY'], true)) {
                    continue;
                } elseif (strpos($value, '%') !== false) {
                    $likeValues[] = $value;
                } else {
                    $normalValues[] = $value;
                }
            }

            /** @var \Illuminate\Database\Eloquent\Builder $this */
            return $this->where(function ($query) use ($column, $normalValues, $likeValues, $values) {
                if (!empty($normalValues)) {
                    $query->whereIn($column, $normalValues);
                }

                foreach ($likeValues as $like) {
                    $query->orWhere($column, 'LIKE', $like);
                }

                if (in_array('NULL', $values, true)) {
                    $query->orWhereNull($column);
                }
                if (in_array('NOT_NULL', $values, true)) {
                    $query->orWhereNotNull($column);
                }
                if (in_array('EMPTY', $values, true)) {
                    $query->orWhere($column, '=', '');
                }
                if (in_array('NOT_EMPTY', $values, true)) {
                    $query->orWhere($column, '<>', '');
                }
            });
        });

        Builder::macro('id',function($id){
             /** @var \Illuminate\Database\Eloquent\Builder $this */
            return $this->findOrFail($id);
        });

    }
}
