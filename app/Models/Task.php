<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Task extends Model
{
    /**
     *  Summary of protected fillale array
     * 
     */

    protected $fillable = [
        'title',
        'completed',
    ];

    public function casts()
    {
        return [
            'completed' => 'boolean'
        ];
    }

    public function manager()
    {
        return $this->has(User::class);
    }
}
