<?php

namespace App\Models\Admin;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\Vendor\Vendor;
use App\Constants\PaymentGatewayConst;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceOrderDetails extends Model
{
    use HasFactory;
    protected $guarded = ['id'];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function transaction() {
        return $this->belongsTo(Transaction::class);
    }

    public function vendor() {
        return $this->belongsTo(Vendor::class);
    }

    protected $casts = [
        'id'             => 'integer',
        'transaction_id' => 'integer',
        'trx_id'         => 'string',
        'user_id'        => 'integer',
        'category_id'    => 'integer',
        'service_id'     => 'integer',
        'service_name'   => 'string',
        'quantity'       => 'string',
        'item'           => 'string',
        'reject_reason'  => 'string',
        'details'        => 'string',
        'single_price'   => 'double',
        'percent_charge' => 'double',
        'fixed_charge'   => 'double',
        'discount'       => 'double',
        'status'         => 'integer',

    ];


    public function getStringStatusAttribute() {
        $status = $this->status;
        $data = [
            'class' => "",
            'value' => "",
        ];
        if($status == PaymentGatewayConst::STATUSSUCCESS) {
            $data = [
                'class'     => "badge badge--success",
                'value'     => "Completed",
            ];
        }else if($status == PaymentGatewayConst::STATUSPENDING) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => "Pending",
            ];
        }else if($status == PaymentGatewayConst::STATUSHOLD) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => "Hold",
            ];
        }else if($status == PaymentGatewayConst::STATUSREJECTED) {
            $data = [
                'class'     => "badge badge--danger",
                'value'     => "Rejected",
            ];
        }else if($status == PaymentGatewayConst::STATUSPROCESSING) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => "Processing",
            ];
        }

        return (object) $data;
    }



    public function scopeSearch($query,$data) {
        return $query->where("trx_id","like","%".$data."%")
                    ->orderBy('id',"DESC");

    }

    public function isAuthUser() {
        if($this->user_id === auth()->user()->id) return true;
        return false;
    }


}
