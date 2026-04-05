<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PcBuild extends Model
{
    protected $guarded = [];

    public function components()
    {
        return $this->hasMany(PcBuildComponent::class);
    }
}
