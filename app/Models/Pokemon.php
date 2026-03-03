<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pokemon extends Model
{
    use HasFactory, SoftDeletes;

    const TABLE_NAME = 'pokemon';
    const ID = 'id';
    const NAME = 'name';
    const URL = 'url';
    const HEIGHT = 'height';
    const WEIGHT = 'weight';
    const TYPE = 'type';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    const DELETED_AT = 'deleted_at';

    protected $fillable = [
        'name',
        'url',
        'height',
        'weight',
        'type',
    ];
}
