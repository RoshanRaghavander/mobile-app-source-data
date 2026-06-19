<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = [
        'editData',
    ];


    protected $casts = [
        'id'               => 'integer',
        'admin_id'               => 'integer',
        'state_id'               => 'integer',
        'name'          => 'string',
        'slug'          => 'string',
        'status'          => 'integer',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'       => $this->id,
            'state_id' => $this->state_id,
            'name'     => $this->name,
        ];

        return json_encode($data);
    }


    public function state() {
        return $this->belongsTo(ServiceState::class);
    }

    public function admin() {
        return $this->belongsTo(Admin::class);
    }


}
