<?php

namespace Tests;

use App\Models\Module;
use App\Models\UserModuleAssignmentDetail;
use App\Models\UserModuleAssignmentHeader;
use App\Repositories\UserModulRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

class UserModulRepositoryTest extends TestCase
{
    function test_find_all() {
        /** @var UserModulRepository */
        $userModulRepo = app(UserModulRepository::class);

        $this->assertTrue(true);

        $modelModule = new Module();
        $modelHeader = new UserModuleAssignmentHeader();
        $modelDetail = new UserModuleAssignmentDetail();

        $master = $userModulRepo->findAll($modelModule);
        $this->assertEquals($modelModule->getTable(), $userModulRepo->getTableName());

        $header = $userModulRepo->findAll($modelHeader);
        $this->assertEquals($modelHeader->getTable(), $userModulRepo->getTableName());

        $detail = $userModulRepo->findAll($modelDetail);
        $this->assertEquals($modelDetail->getTable(), $userModulRepo->getTableName());

        $this->assertInstanceOf(LengthAwarePaginator::class, $master);
        $this->assertInstanceOf(LengthAwarePaginator::class, $header);
        $this->assertInstanceOf(LengthAwarePaginator::class, $detail);
    }

    function test_reference() {
        $i = 10;

        $this->reference_var($i);

        $this->assertEquals(15, $i);
    }

    function reference_var(&$i): void {
        $i = 15;
    }
}
