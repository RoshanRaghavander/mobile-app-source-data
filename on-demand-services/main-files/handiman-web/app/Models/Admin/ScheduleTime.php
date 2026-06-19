<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleTime extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function admin() {
        return $this->belongsTo(Admin::class);
    }


    protected $appends = [
        'editData',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'   => $this->id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ];

        return json_encode($data);
    }


    protected $casts = [
        'id'       => 'integer',
        'admin_id' => 'integer',
        'status'   => 'integer',
    ];


}
