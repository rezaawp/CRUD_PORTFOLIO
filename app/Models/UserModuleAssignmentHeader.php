<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property array $ids
 * @property int $user_id
 * @property int $module_id
 * @property int $all_data_access
 * @property array $module_ids_dependency
 */
class UserModuleAssignmentHeader extends Model
{
    protected $table = 'user_module_assignments_header';

    protected $guarded = ['id'];
}
