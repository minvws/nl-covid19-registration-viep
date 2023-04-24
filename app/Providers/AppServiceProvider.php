<?php

declare(strict_types=1);

namespace App\Providers;

use App\Role;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('commonlist', 'App\Validators\CommonList@check');
        Validator::extend('not_numeric', 'App\Validators\NotNumeric@check');
        Validator::extend('similarity', 'App\Validators\Similarity@check');
        Validator::extend('supporting_roles', 'App\Validators\SupportingRoles@check');

        Paginator::defaultView('pagination::rijkshuisstijl');
        Paginator::defaultSimpleView('pagination::rijkshuisstijl');

        $this->addBladeFunctions();
        $this->addCollectionMacros();
    }


    private function addBladeFunctions(): void
    {
        Blade::if('role', function ($roles) {
            $user = Auth::user();
            if (is_null($user)) {
                return false;
            }

            if (!is_array($roles)) {
                $roles = [$roles];
            }
            foreach ($roles as $role) {
                if ($user->hasRole($role) || $user->hasRole(Role::ADMIN)) {
                    return true;
                }
            }

            return false;
        });

        Blade::if('writeaccess', function () {
            $user = Auth::user();
            if (is_null($user)) {
                return true;
            }

            return !$user->hasRole(Role::READONLY);
        });
    }

    private function addCollectionMacros(): void
    {
        /**
         * Paginate a standard Laravel Collection.
         *
         * @param int    $perPage
         * @param int    $total
         * @param int    $page
         * @param string $pageName
         *
         * @return array
         */
        Collection::macro('paginate', function ($perPage, $total = null, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

            /** @var Collection $this */
            return new LengthAwarePaginator(
                $this->forPage($page, $perPage),
                $total ?: $this->count(),
                $perPage,
                $page,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });
    }
}
