<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use App\Services\Group as GroupService;
use App\Repositories\AccountRepository;
use App\Models\Account as AccountModel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if(env('APP_DEBUG')){
            DB::listen(function($sql) {
                foreach ($sql->bindings as $i => $binding) {
                    if ($binding instanceof \DateTime) {
                        $sql->bindings[$i] = $binding->format('\'Y-m-d H:i:s\'');
                    } else {
                        if (is_string($binding)) {
                            $sql->bindings[$i] = "'$binding'";
                        }
                    }
                }
                $query = str_replace(array('%', '?'), array('%%', '%s'), $sql->sql);
                $query = vsprintf($query, $sql->bindings);
                Log::info($query);
            });
        }

        if(config('app.env') === 'production') {
            $this->app['request']->server->set('HTTPS','on');
            \URL::forceScheme('https');
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerGroupService();
    }

    /**
     * 注册随访组单例.
     * @return GroupService
     */
    protected function registerGroupService()
    {
        $this->app->singleton('group_service', function () {
            return new GroupService();
        });
    }

}
