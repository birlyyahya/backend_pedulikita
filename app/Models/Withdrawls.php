<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawls extends Model
{
    protected $table = 'withdrawls';

    protected $guarded = [];


    public function campaign()
    {
        return $this->belongsTo(Campaigns::class);
    }
}
