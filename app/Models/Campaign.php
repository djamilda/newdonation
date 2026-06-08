<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'title',
        'description',
        'target_amount',
        'deadline',
        'status',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function accounts()
    {
        return $this->hasMany(CampaignAccount::class);
    }
}
