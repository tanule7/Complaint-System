<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Complaint extends Model
{
    protected $table = 'complaints';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'attachment',
        'status',
        'response',
    ];



    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function subadmins():BelongsToMany
    {
        return $this->belongsToMany(User::class, 'complaint_sub', 'complaint_id', 'user_id');
    }

}
