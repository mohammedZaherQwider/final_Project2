<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function project()
{
    return $this->belongsTo(Project::class);
}

public function supervisor()
{
    return $this->belongsTo(User::class, 'supervisor_id');
}


}
