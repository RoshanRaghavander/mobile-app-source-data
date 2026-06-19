<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = "orders";
    protected $fillable = [
        'order_serial_no',
        'token',
        'user_id',
        'order_area_id',
        'cart_total',
        'subtotal',
        'discount',
        'delivery_charge',
        'total_tax',
        'total',
        'order_type',
        'order_datetime',
        'payment_method',
        'payment_status',
        'status',
        'source',
        'active',
        'number_of_days',
        'start_date',
        'end_date',
        'pos_payment_method',
        'pos_payment_note',
        'pos_received_amount'
    ];

    protected $casts = [
        'id'                  => 'integer',
        'order_serial_no'     => 'string',
        'token'               => 'string',
        'user_id'             => 'integer',
        'order_area_id'       => 'integer',
        'cart_total'          => 'decimal:6',
        'subtotal'            => 'decimal:6',
        'discount'            => 'decimal:6',
        'delivery_charge'     => 'decimal:6',
        'total_tax'           => 'decimal:6',
        'total'               => 'decimal:6',
        'order_type'          => 'integer',
        'order_datetime'      => 'datetime',
        'payment_method'      => 'integer',
        'payment_status'      => 'integer',
        'status'              => 'integer',
        'source'              => 'string',
        'active'              => 'integer',
        'number_of_days'      => 'integer',
        'start_date'          => 'datetime',
        'end_date'            => 'datetime',
        'pos_payment_method'  => 'integer',
        'pos_payment_note'    => 'string',
        'pos_received_amount' => 'decimal:6'
    ];

    protected static function boot(): void
    {
        parent::boot();
    }

    public function orderItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'order_items')->withTrashed();
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function address(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(OrderAddress::class);
    }

    public function deliveryBoy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'delivery_boy_id', 'id');
    }

    public function provider(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id', 'id');
    }

    public function scopePending($query)
    {
        return $query->where('status', OrderStatus::PENDING);
    }

    public function scopeAccept($query)
    {
        return $query->where('status', OrderStatus::ACCEPT);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', OrderStatus::DELIVERED);
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', OrderStatus::CANCELED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', OrderStatus::REJECTED);
    }

    public function transaction(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function deliveryDates()
    {
        return $this->hasMany(OrderDeliveryDate::class, 'order_id', 'id');
    }

    public function orderItemCategories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderItemCategory::class, 'order_id', 'id');
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(OrderItemCategory::class, 'order_item_category_id');
    }
    public function orderHistories(): \Illuminate\Database\Eloquent\Relations\hasMany
    {
        return $this->hasMany(OrderHistory::class, 'order_id', 'id');
    }
}