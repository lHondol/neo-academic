<?php

namespace App\Providers;

use App\Helpers\ResponseHelper;
use App\Services\AcademicTaskService;
use App\Services\AuthService;
use App\Services\CourseComponentService;
use App\Services\CourseDepartmentEmployeeService;
use App\Services\CourseDepartmentService;
use App\Services\CourseEquivalencyService;
use App\Services\CourseGroupService;
use App\Services\CourseOutlineService;
use App\Services\CourseProficiencyService;
use App\Services\CourseService;
use App\Services\CourseSoftwareService;
use App\Services\GenerationService;
use App\Services\MessierService;
use App\Services\SemesterService;
use App\Services\UserService;
use App\Utils\ArrayWrapperUtil;
use App\Utils\AssistantUtil;
use App\Utils\PasswordUtil;
use App\Utils\SemesterUtil;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MessierService::class);

        $this->app->bind(AssistantUtil::class);
        $this->app->bind(PasswordUtil::class);
        $this->app->bind(SemesterUtil::class);
        $this->app->bind(ArrayWrapperUtil::class);
        $this->app->bind(ResponseHelper::class);

        $this->app->bind(AcademicTaskService::class);
        $this->app->bind(CourseComponentService::class);
        $this->app->bind(CourseDepartmentEmployeeService::class);
        $this->app->bind(abstract: CourseDepartmentService::class);
        $this->app->bind(CourseEquivalencyService::class);
        $this->app->bind(CourseGroupService::class);
        $this->app->bind(CourseOutlineService::class);
        $this->app->bind(CourseProficiencyService::class);
        $this->app->bind(CourseSoftwareService::class);
        $this->app->bind(CourseService::class);
        $this->app->bind(GenerationService::class);
        $this->app->bind(UserService::class, function ($app) {
            return new UserService(
                $app->make(MessierService::class),
                $app->make(GenerationService::class),
            );
        });
        $this->app->bind(SemesterService::class, function ($app) {
            return new SemesterService($app->make(MessierService::class));
        });
        $this->app->bind(AuthService::class, function ($app) {
            return new AuthService(
                $app->make(MessierService::class),
                $app->make(UserService::class),
                $app->make(GenerationService::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
