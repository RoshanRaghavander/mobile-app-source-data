<?php

namespace App\Models\Admin;

use App\Models\Vendor\VendorService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = [
        'editData',
    ];

    protected $casts = [
        'id'       => 'integer',
        'admin_id' => 'integer',
        'name'     => 'string',
        'slug'     => 'string',
        'image'    => 'string',
        'home'     => 'integer',
        'status'   => 'integer',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'        => $this->id,
            'name'      => $this->name,
            'home'      => $this->home,
            'states'    => $this->states,
            'image'      => $this->image,
        ];
        return json_encode($data);
    }

    public function states(){
        return $this->belongsToMany(ServiceState::class, 'state_by_categories', 'category_id', 'state_id');
    }


    public function stateByCat() {
        return $this->hasOne(StateByCategory::class,'category_id');
    }

    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    public function fees() {
        return $this->hasOne(ServiceFeesCharge::class,'category_id');

    }

    public function service() {
        return $this->hasMany(VendorService::class,'category_id');

    }


}
