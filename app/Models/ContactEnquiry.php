<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactEnquiry extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'company',
        'project_type', 'service', 'location', 'message',
        'ip_address', 'user_agent', 'emailed_at',
    ];

    protected $casts = [
        'emailed_at' => 'datetime',
    ];

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
