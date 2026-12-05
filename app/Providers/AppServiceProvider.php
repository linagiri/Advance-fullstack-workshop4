<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // The one place the course rule is defined:
        //   Admin -> can manage any course
        //   User  -> can manage only their own courses
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->isAdmin()
                || $user->id === $course->user_id;
        });
    }
}
