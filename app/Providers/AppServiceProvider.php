<?php

namespace App\Providers;

use App\Models\Aula;
use App\Models\User;
use Carbon\Carbon;
use Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('ver', function (User $user) {
            $fecha = Carbon::parse($user->fecha_nacimiento);
            return $fecha->dayOfWeek() > 0 && $fecha->dayOfWeek() < 6;
        });

        Gate::define('editar', function (User $user, Aula $aula) {
            return $user->aulas()->where('id', $aula->id)->exists();
        });

        Gate::define('borrar', function (User $user, Aula $aula) {
            $fecha = Carbon::parse($aula->fecha_fin);
            return now()->diffInDays($fecha) < 7;
        });

        Gate::define('acceder', function (User $user, Aula $aula) {
            $fecha = Carbon::parse($aula->fecha_inicio);
            return $fecha->greaterThan(now());
        });

        Gate::define('crear', function (User $user) {
            $fecha = Carbon::parse($user->fecha_nacimiento);
            $dia = $fecha->day;
            $mes = $fecha->month;
            $cumple = new Carbon(now()->year . "-" . $mes . "-" . $dia);
            return $cumple->week == now()->week;
        });

        Gate::define('updatear', function (User $user, Aula $aula) {
            $fecha = Carbon::parse($aula->fecha_inicio);
            $lunes = $fecha->copy()->startOfWeek();
            $martes = $lunes->copy()->addDays(1);
            $jueves = $lunes->copy()->addDays(3);

            return $lunes->week == now()->week && (now()->isSameDay($martes) || now()->isSameDay($jueves));
        });

        Gate::define('admin', function(User $user) {
            return $user->name == 'admin';
        });
    }
}