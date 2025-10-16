<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $user_id
 * @property int $module_id
 * @property int $header_id
 * @property string $model_type
 */
class UserModuleAssignmentDetail extends Model
{
    protected $table = 'user_module_assignments';

    protected $fillable = [
        'user_id',
        'module_id',
        'model_type',
        'model_id',
    ];
}
