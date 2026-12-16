<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['nama', 'username', 'email', 'status'];

    public function aktif(): bool
    {
        return $this->status === 'aktif';
    }
}