<?php

namespace Database\Seeders;

use App\Models\Accounting;
use App\Models\Executor;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\RegisterProject;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\Chat;
use App\Models\ChatRoom;
use App\Models\Client;
use App\Models\ExecutionCategory;
use App\Models\Label;
use App\Models\PlanCategory;
use App\Models\RequestType;
use App\Models\SubExecutionCategory;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Sysadmin',
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'position' => 'admin'
        ]);

        User::create([
            'name' => 'Dudin Juliano',
            'username' => 'dudindudin123@gmail.com',
            'password' => Hash::make('dudinjuliano'),
            'role' => 'employee',
            'employee_id' => 1,
            'position' => 'engineering'
        ]);

        User::create([
            'name' => 'Tatang Dermawan',
            'username' => 'taratangtang@gmail.com',
            'password' => Hash::make('tatangdermawan'),
            'role' => 'employee',
            'employee_id' => 2,
            'position' => 'engineering'
        ]);

        User::create([
            'name' => 'Mulya Septianto',
            'username' => 'mulyaseptianto@gmail.com',
            'password' => Hash::make('mulyaseptianto'),
            'role' => 'employee',
            'employee_id' => 3,
            'position' => 'executor'
        ]);

        User::create([
            'name' => 'Sri Mulyani',
            'username' => 'srimulyani@gmail.com',
            'password' => Hash::make('srimulyani'),
            'role' => 'employee',
            'employee_id' => 4,
            'position' => 'finance'
        ]);

        Label::create([
            'name' => 'Listing',
            'color' => '#DF4759' #2986CC
        ]);

        Label::create([
            'name' => 'QC',
            'color' => '#2986CC'
        ]);

        Label::create([
            'name' => 'Done',
            'color' => '#8fce00'
        ]);

        RequestType::create([
            'name' => 'Construction'
        ]);

        RequestType::create([
            'name' => 'Renovation'
        ]);

        RequestType::create([
            'name' => 'Development'
        ]);

        RegisterProject::create([
            'project_name' => 'Pembangunan Sekolah Negeri',
            'submission_address' => 'Jl. Jalan No. 123',
            'submission_province_id' => 32,
            'submission_city_id' => 3273,
            'submission_district_id' => 3273010,
            'contact' => '081122334455',
            'request_type_id' => 3,
            'description_request' => 'Bangunan sekolah bertema old school',
            'space' => 360,
            'email' => 'testingdata@gmail.com',
            'client_name' => 'Guntur Priyatno',
            'budget' => '15000000000',
            'status' => 'Listing',
            'start_date' => '2023-12-01',
            'end_date' => '2024-10-08',
            'notes' => 'Secepatnya',
            'executor' => 2,
            'is_accepted' => true,
            'code' => 'ARS-BDG',
            'client_id' => 1,
            'user_id' => 1
        ]);


        RegisterProject::create([
            'project_name' => 'Renovasi Rumah Menteri',
            'submission_address' => 'Jl. Jalan No. 1',
            'submission_province_id' => 32,
            'submission_city_id' => 3273,
            'submission_district_id' => 3273010,
            'contact' => '081122334455',
            'request_type_id' => 2,
            'description_request' => 'Rumah american style',
            'space' => 260,
            'email' => 'dummytest@gmail.com',
            'client_name' => 'Bagus Subagja',
            'budget' => '100000000',
            'status' => 'Listing',
            'start_date' => '2023-12-01',
            'end_date' => '2024-10-08',
            'notes' => 'Secepatnya',
            'executor' => 2,
            'is_accepted' => true,
            'code' => 'ARS-JLN',
            'client_id' => 2,
            'user_id' => 1
        ]);

        RegisterProject::create([
            'project_name' => 'Renovasi Rumah Rumahan',
            'submission_address' => 'Jl. Jalan No. 1',
            'submission_province_id' => 32,
            'submission_city_id' => 3273,
            'submission_district_id' => 3273010,
            'contact' => '081122334455',
            'request_type_id' => 2,
            'description_request' => 'Rumah american style',
            'space' => 260,
            'email' => 'dummytest@gmail.com',
            'client_name' => 'Pedro Subagja',
            'budget' => '100000000',
            'status' => 'Listing',
            'start_date' => '2023-12-01',
            'end_date' => '2024-10-08',
            'notes' => 'Secepatnya',
            'executor' => 3,
            'is_accepted' => true,
            'code' => 'ARS-JLN',
            'client_id' => 2,
            'user_id' => 1
        ]);


        Task::create([
            'name' => 'Plan'
        ]);

        Task::create([
            'name' => '3D'
        ]);

        Task::create([
            'name' => 'ARS'
        ]);

        Task::create([
            'name' => 'STR'
        ]);

        Task::create([
            'name' => 'RAB'
        ]);

        Executor::create([
            'name' => 'Dudin Juliano', 
            'email' => 'dudindudin123@gmail.com',
            'birth' => '1990-12-05',
            'position' => 'engineering',
            'contact' => '081234567890',
            'join_date' => '2018-02-01',
            'status' => 'Aktif' 
        ]);

        Executor::create([
            'name' => 'Dermawan Tatang',
            'email' => 'taratangtang@gmail.com',
            'birth' => '1984-07-21',
            'position' => 'engineering',
            'contact' => '089876543210',
            'join_date' => '2013-12-11',
            'status' => 'Aktif' 
        ]);

        Executor::create([
            'name' => 'Mulya Septianto',
            'email' => 'sepmulya@gmail.com',
            'birth' => '1997-10-15',
            'position' => 'executor',
            'contact' => '081298765432',
            'join_date' => '2018-02-01',
            'status' => 'Aktif' 
        ]);

        PlanCategory::create([
            'name' => 'Denah s/d Atap',
            'task_id' => '1',
            'sequence' => '1'
        ]);

        PlanCategory::create([
            'name' => 'Potongan',
            'task_id' => '2',
            'sequence' => '2'
        ]);

        PlanCategory::create([
            'name' => 'Tampak',
            'task_id' => '3',
            'sequence' => '3'
        ]);

        PlanCategory::create([
            'name' => 'Kusen',
            'task_id' => '4',
            'sequence' => '4'
        ]);

        PlanCategory::create([
            'name' => 'Plafon',
            'task_id' => '5',
            'sequence' => '5'
        ]);

        ExecutionCategory::create([
            'name' => 'Pekerjaan Tanah'
        ]);

        ExecutionCategory::create([
            'name' => 'Pekerjaan Struktur'
        ]);

        SubExecutionCategory::create([
            'name' => 'Lantai Dasar'
        ]);
        SubExecutionCategory::create([
            'name' => 'Galian Tanah'
        ]);

        Client::create([
            'name' => 'Guntur Priyatno',
            'address' => 'Jl. Jalan aja No. 155',
            'province_id' => 32,
            'city_id' => 3273,
            'district_id' => 3273010,
            'phone' => '081234567890'
        ]);

        User::create([
            'name' => 'Guntur Priyatno',
            'username' => 'gunturpriyatnonono@gmail.com',
            'password' => Hash::make('gunturpriyatno'),
            'role' => 'client',
            'client_id' => 1
        ]);

        Client::create([
            'name' => 'Bagus Subagja',
            'address' => 'Jl. Jalan No. 1',
            'province_id' => 32,
            'city_id' => 3273,
            'district_id' => 3273010,
            'phone' => '0810987654321'
        ]);

        User::create([
            'name' => 'Bagus Subagja',
            'username' => 'bagussubagja@gmail.com',
            'password' => Hash::make('bagussubagja'),
            'role' => 'client',
            'client_id' => 2
        ]);
        
        Chat::create([
            'text' => 'Test 123 Test dari Dudin',
            'project_id' => 1,
            'from_user_id' => 2,
            'created_at' => '2023-07-29 18:05:00'
        ]);

        Chat::create([
            'text' => 'Test 123 dari Tatang',
            'project_id' => 1,
            'from_user_id' => 3,
            'created_at' => '2023-07-29 18:05:00'
        ]);

        Chat::create([
            'text' => 'Test 123 dari Tatang yang ke 2',
            'project_id' => 1,
            'from_user_id' => 3,
            'created_at' => '2023-07-29 18:06:00'
        ]);

        Chat::create([
            'text' => 'Test 123 Test dari Dudin yang ke 2',
            'project_id' => 1,
            'from_user_id' => 2,
            'created_at' => '2023-07-29 18:10:00'
        ]);

        Accounting::create([
            'account_code' => '1-2',
            'account_name' => 'Kasbon Pekerja',
            'category' => 'CREDIT'
        ]);

        Accounting::create([
            'account_code' => '2-1',
            'account_name' => 'Operasional Anggota',
            'category' => 'CREDIT'
        ]);

        Accounting::create([
            'account_code' => '6-1',
            'account_name' => 'Income Project',
            'category' => 'DEBIT'
        ]);

        Accounting::create([
            'account_code' => '3-2',
            'account_name' => 'Operasional Proyek',
            'category' => 'CREDIT'
        ]);
    }
}
