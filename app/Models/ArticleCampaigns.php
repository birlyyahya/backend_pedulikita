<?php

namespace App\Models;

use App\Policies\ArticlePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(ArticlePolicy::class)]
class ArticleCampaigns extends Model
{
    protected $table = 'article_campaigns';

    protected $fillable = [
        'campaign_id',
        'title',
        'content',
        'thumbnail'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }
}
