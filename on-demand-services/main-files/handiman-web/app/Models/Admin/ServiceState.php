<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceState extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'name',
        'slug',
        'status',
    ];

    protected $casts = [
        'id'       => 'integer',
        'admin_id' => 'integer',
        'name'     => 'string',
        'slug'     => 'string',
        'status'   => 'integer',

    ];



    protected $guarded = ['id'];

    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'   => $this->id,
            'name' => $this->name,
        ];

        return json_encode($data);
    }


    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    public function state() {
        return $this->belongsToMany(ServiceState::class);
    }

    public function city() {
        return $this->hasOne(City::class,'state_id');
    }


}
