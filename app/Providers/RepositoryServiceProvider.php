<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Repositories
use App\Repositories\SectionRepository;
use App\Repositories\UserRepository;
use App\Repositories\LogActivityRepository;
use App\Repositories\EmailAddressRepository;
use App\Repositories\RobotResponseRepository;
use App\Repositories\DialogRepository;
use App\Repositories\UserInputRepository;
use App\Repositories\TagRepository;
use App\Repositories\PatternRepository;
use App\Repositories\ResponseRepository;
use App\Repositories\UserInputEmailSendRepository;
use App\Repositories\EmployeeUserRepository;
use App\Repositories\RatingRepository;
use App\Repositories\EmployeeAuthorityModuleCategoryRepository;
use App\Repositories\EmployeeMasterlistRepository;
use App\Repositories\EmployeeSysAuthorityModuleRepository;
use App\Repositories\EmployeeSectionRepository;
use App\Repositories\EmployerSectionEmailAddressRepository;

// Repository Contracts
use App\Repositories\Contracts\SectionContract;
use App\Repositories\Contracts\UserContract;
use App\Repositories\Contracts\LogActivityContract;
use App\Repositories\Contracts\EmailAddressContract;
use App\Repositories\Contracts\RobotResponseContract;
use App\Repositories\Contracts\DialogContract;
use App\Repositories\Contracts\UserInputContract;
use App\Repositories\Contracts\TagContract;
use App\Repositories\Contracts\PatternContract;
use App\Repositories\Contracts\ResponseContract;
use App\Repositories\Contracts\UserInputEmailSendContract;
use App\Repositories\Contracts\EmployeeUserContract;
use App\Repositories\Contracts\RatingContract;
use App\Repositories\Contracts\EmployeeAuthorityModuleCategoryContract;
use App\Repositories\Contracts\EmployeeMasterlistContract;
use App\Repositories\Contracts\EmployeeSysAuthorityModuleContract;
use App\Repositories\Contracts\EmployeeSectionContract;
use App\Repositories\Contracts\EmployerSectionEmailAddressContract;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            SectionContract::class,
            SectionRepository::class
        );
        $this->app->bind(
            UserContract::class,
            UserRepository::class
        );
        $this->app->bind(
            LogActivityContract::class,
            LogActivityRepository::class
        );
        $this->app->bind(
            LogActivityContract::class,
            LogActivityRepository::class
        );
        $this->app->bind(
            EmailAddressContract::class,
            EmailAddressRepository::class
        );
        $this->app->bind(
            RobotResponseContract::class,
            RobotResponseRepository::class
        );
        $this->app->bind(
            DialogContract::class,
            DialogRepository::class
        );
        $this->app->bind(
            UserInputContract::class,
            UserInputRepository::class
        );
        $this->app->bind(
            TagContract::class,
            TagRepository::class
        );
        $this->app->bind(
            PatternContract::class,
            PatternRepository::class
        );
        $this->app->bind(
            ResponseContract::class,
            ResponseRepository::class
        );
        $this->app->bind(
            UserInputEmailSendContract::class,
            UserInputEmailSendRepository::class
        );
        $this->app->bind(
            EmployeeUserContract::class,
            EmployeeUserRepository::class
        );
        $this->app->bind(
            RatingContract::class,
            RatingRepository::class
        );
        $this->app->bind(
            EmployeeAuthorityModuleCategoryContract::class,
            EmployeeAuthorityModuleCategoryRepository::class
        );
        $this->app->bind(
            EmployeeMasterlistContract::class,
            EmployeeMasterlistRepository::class
        );
        $this->app->bind(
            EmployeeSysAuthorityModuleContract::class,
            EmployeeSysAuthorityModuleRepository::class
        );
        $this->app->bind(
            EmployeeSectionContract::class,
            EmployeeSectionRepository::class
        );
        $this->app->bind(
            EmployerSectionEmailAddressContract::class,
            EmployerSectionEmailAddressRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
