<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Site-wide settings; there is only ever one row. */
class Setting extends Model
{
    protected $guarded = ['id'];

    public static function current(): self
    {
        return self::query()->first() ?? new self(['site_name' => config('app.name')]);
    }
}
