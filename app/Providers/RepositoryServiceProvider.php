<?php

namespace App\Providers;

use App\Repositories\DaerahIndonesiaRepository;
use App\Repositories\FinanceReportRepository;
use App\Repositories\GantttRepository;
use App\Repositories\Implementations\FinanceReportRepositoryImpl;
use App\Repositories\Implementations\GantttRepositoryImpl;
use App\Repositories\Implementations\PermissionRepositoryImpl;
use App\Repositories\Implementations\PICProjectRepositoryImpl;
use App\Repositories\Implementations\RoleRepositoryImpl;
use App\Repositories\Implementations\TeamMasterRepositoryImpl;
use App\Repositories\PermissionRepository;
use App\Repositories\PICProjectRepository;
use App\Repositories\RoleRepository;
use App\Repositories\TeamMasterRepository;
// use DaerahIndonesiaRepositoryImpl;
use Illuminate\Support\ServiceProvider;

/* Repository */
use App\Repositories\ScheduleRepository;
use App\Repositories\RegisterProjectRepository;
use App\Repositories\UserRepository;
use App\Repositories\ChatRoomRepository;
use App\Repositories\ChatRepository;
use App\Repositories\ClientRepository;
use App\Repositories\PlanRepository;
use App\Repositories\LabelRepository;
use App\Repositories\RequestTypeRepository;
use App\Repositories\TaskRepository;
use App\Repositories\ExecutorRepository;
use App\Repositories\PlanCategoryRepository;
use App\Repositories\ExecutionRepository;
use App\Repositories\ExecutionCategoryRepository;
use App\Repositories\SubExecutionCategoryRepository;
use App\Repositories\MaterialRepository;
use App\Repositories\RABRepository;
use App\Repositories\LogRepository;
use App\Repositories\AccountingRepository;
use App\Repositories\IncomeRepository;
use App\Repositories\OutcomeRepository;
use App\Repositories\TeamRepository;
use App\Repositories\PresenceRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\SummaryRepository;
use App\Repositories\InvoiceRepository;

/* Implementation */
use App\Repositories\Implementations\ScheduleRepositoryImpl;
use App\Repositories\Implementations\RegisterProjectRepositoryImpl;
use App\Repositories\Implementations\UserRepositoryImpl;
use App\Repositories\Implementations\ChatRoomRepositoryImpl;
use App\Repositories\Implementations\ChatRepositoryImpl;
use App\Repositories\Implementations\ClientRepositoryImpl;
use App\Repositories\Implementations\PlanRepositoryImpl;
use App\Repositories\Implementations\LabelRepositoryImpl;
use App\Repositories\Implementations\RequestTypeRepositoryImpl;
use App\Repositories\Implementations\TaskRepositoryImpl;
use App\Repositories\Implementations\ExecutorRepositoryImpl;
use App\Repositories\Implementations\ExecutionRepositoryImpl;
use App\Repositories\Implementations\PlanCategoryRepositoryImpl;
use App\Repositories\Implementations\ExecutionCategoryRepositoryImpl;
use App\Repositories\Implementations\SubExecutionCategoryRepositoryImpl;
use App\Repositories\Implementations\MaterialRepositoryImpl;
use App\Repositories\Implementations\RABRepositoryImpl;
use App\Repositories\Implementations\LogRepositoryImpl;
use App\Repositories\Implementations\AccountingRepositoryImpl;
use App\Repositories\Implementations\IncomeRepositoryImpl;
use App\Repositories\Implementations\OutcomeRepositoryImpl;
use App\Repositories\Implementations\TeamRepositoryImpl;
use App\Repositories\Implementations\PresenceRepositoryImpl;
use App\Repositories\Implementations\NotificationRepositoryImpl;
use App\Repositories\Implementations\SummaryRepositoryImpl;
use App\Repositories\Implementations\InvoiceRepositoryImpl;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(RoleRepository::class, RoleRepositoryImpl::class);
        $this->app->bind(PermissionRepository::class, PermissionRepositoryImpl::class);
    }
}
