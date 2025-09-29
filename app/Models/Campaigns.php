<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Policies\CampaignPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(CampaignPolicy::class)]
class Campaigns extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];


     public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }


    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function donations()
    {
        return $this->hasMany(Donations::class, 'campaign_id');
    }

    public function articles()
    {
        return $this->hasMany(ArticleCampaigns::class, 'campaign_id');
    }
}
