<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * @property array $ids
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $parent_id
 */
class Module extends Model
{
    protected $table = 'modules';

    protected $guarded = ['id'];
}
