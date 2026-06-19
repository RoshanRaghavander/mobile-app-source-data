<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Constants\PaymentGatewayConst;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\PaymentGatewayCurrency;
use App\Models\Admin\ServiceOrderDetails;
use App\Models\Vendor\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $appends = ['stringStatus'];

    protected $casts = [
        'id'                          => 'integer',
        'admin_id'                    => 'integer',
        'admin_id'                    => 'integer',
        'user_id'                     => 'integer',
        'user_wallet_id'              => 'integer',
        'payment_gateway_currency_id' => 'integer',
        'type'                        => 'integer',
        'trx_id'                      => 'string',
        'total_charge'                => 'double',
        'fixed_charge'                => 'double',
        'request_amount'              => 'double',
        'percent_charge'              => 'double',
        'discount'                    => 'double',
        'payable'                     => 'double',
        'available_balance'           => 'double',
        'remark'                      => 'string',
        'details'                     => 'object',
        'reject_reason'               => 'string',
        'status'                      => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function gateway_currency() {
        return $this->belongsTo(PaymentGatewayCurrency::class,'payment_gateway_currency_id');
    }

    public function orderDetailsInfo()
    {
        return $this->hasMany(ServiceOrderDetails::class,'transaction_id',);
    }

    public function user_wallet()
    {
        return $this->belongsTo(UserWallet::class, 'user_wallet_id');
    }
    public function currency()
    {
        return $this->belongsTo(PaymentGatewayCurrency::class,'payment_gateway_currency_id');
    }
    public function creator() {
        if($this->user_id != null) {
            return $this->user();
        }
    }
    public function creator_wallet() {
        if($this->user_id != null) {
            return $this->user_wallet();
        }
    }

    public function scope_trx_pending($query)
    {
        return $query->where('status',PaymentGatewayConst::STATUSPENDING);
    }

    public function scopeAuth($query) {
        $query->where("user_id",auth()->user()->id);
    }


    public function getStringStatusAttribute() {
        $status = $this->status;
        $data = [
            'class' => "",
            'value' => "",
        ];
        if($status == PaymentGatewayConst::STATUSSUCCESS) {
            $data = [
                'class'     => "badge badge--success",
                'value'     => __("Completed"),
            ];
        }else if($status == PaymentGatewayConst::STATUSPROCESSING) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => __("Processing"),
            ];
        }else if($status == PaymentGatewayConst::STATUSPENDING) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => __("Pending"),
            ];
        }else if($status == PaymentGatewayConst::STATUSHOLD) {
            $data = [
                'class'     => "badge badge--warning",
                'value'     => __("Hold"),
            ];
        }else if($status == PaymentGatewayConst::STATUSREJECTED) {
            $data = [
                'class'     => "badge badge--danger",
                'value'     => __("Rejected"),
            ];
        }

        return (object) $data;
    }



    public function scopeServiceOrder($query) {
        return $query->where("type",PaymentGatewayConst::TYPESERVICEORDER);
    }

    public function scopeSearch($query,$data) {
        $data = Str::slug($data);
        return $query->where("trx_id","like","%".$data."%")
                    ->orWhere('type', 'like', '%'.$data.'%')
                    ->orderBy('id',"DESC");

    }

    public function isAuthUser() {
        if($this->user_id === auth()->user()->id) return true;
        return false;
    }


    public function scopeMoneyOut($query) {
        return $query->where("type",PaymentGatewayConst::TYPEMONEYOUT);
    }





}
