<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpdDirectory extends Model
{
    protected $table = 'opd_directories';

    protected $fillable = [
        'name', 'acronym', 'category', 'head_name', 'phone', 'email',
        'address', 'integration_status', 'api_endpoint',
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
