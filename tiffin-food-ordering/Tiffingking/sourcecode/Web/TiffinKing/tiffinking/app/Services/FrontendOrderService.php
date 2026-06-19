<?php

namespace App\Services;

use Exception;
use Carbon\Carbon;
use App\Enums\Status;
use App\Enums\Activity;
use App\Models\Address;
use App\Enums\OrderType;
use App\Models\OrderTax;
use App\Models\OrderItem;
use App\Enums\OrderStatus;
use App\Events\SendOrderSms;
use App\Models\DeliveryArea;
use App\Models\OrderAddress;
use App\Models\OrderHistory;
use App\Events\SendOrderMail;
use App\Events\SendOrderPush;
use App\Models\FrontendOrder;
use App\Events\SendOrderGotSms;
use App\Events\SendOrderGotMail;
use App\Events\SendOrderGotPush;
use App\Models\OrderDeliveryDate;
use App\Models\OrderItemCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OrderRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\OrderStatusRequest;
use Dipokhalder\Settings\Facades\Settings;

class FrontendOrderService
{

    public object $frontendOrder;
    protected array $frontendOrderFilter = [
        'order_serial_no',
        'user_id',
        'total',
        'order_type',
        'order_datetime',
        'payment_method',
        'payment_status',
        'status',
        'delivery_boy_id',
        'active'
    ];

    protected array $exceptFilter = [
        'excepts'
    ];

    /**
     * @throws Exception
     */
    public function myOrder(PaginateRequest $request)
    {
        try {
            $requests = $request->all();
            $method = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $frontendOrderColumn = $request->get('order_column') ?? 'id';
            $frontendOrderType = $request->get('order_by') ?? 'desc';

            return FrontendOrder::where('order_type', "!=", OrderType::POS)->where('active', Status::ACTIVE)->where(function ($query) use ($requests) {
                $query->where('user_id', Auth::user()->id);
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->frontendOrderFilter)) {
                        if ($key === "status" || $key === "active") {
                            $query->where($key, (int)$request);
                        } else {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('status', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($frontendOrderColumn, $frontendOrderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function myOrderStore(OrderRequest $request): object
    {
        try {
            DB::transaction(function () use ($request) {

                $oldOrder     = FrontendOrder::where(['user_id' => Auth::user()->id, 'active' => Status::INACTIVE]);
                $orderReplace = $oldOrder;
                if (!blank($oldOrder->get())) {
                    $ids          = $oldOrder->pluck('id');
                    OrderAddress::whereIn('order_id', $ids)->where(['user_id' => Auth::user()->id])?->delete();
                    OrderTax::whereIn('order_id', $ids)?->delete();
                    OrderItem::whereIn('order_id', $ids)?->delete();
                    OrderItemCategory::whereIn('order_id', $ids)?->delete();
                    OrderHistory::whereIn('order_id', $ids)?->delete();
                    OrderDeliveryDate::whereIn('order_id', $ids)?->delete();
                    $orderReplace->delete();
                }

                $requestDeliveryDates = json_decode($request->delivery_dates);
                $sortedDates = collect($requestDeliveryDates)->sort()->values();
                $firstDate = Carbon::parse($sortedDates->first())->format('Y-m-d H:i:s');
                $lastDate = Carbon::parse($sortedDates->last())->format('Y-m-d H:i:s');

                $this->frontendOrder = FrontendOrder::create(
                    $request->validated() + [
                        'user_id'        => Auth::user()->id,
                        'status'         => OrderStatus::PENDING,
                        'order_datetime' => date('Y-m-d H:i:s'),
                        'active'         => Settings::group('site')->get('site_cash_on_delivery') == Activity::ENABLE ? Status::ACTIVE : Status::INACTIVE,
                        'start_date'     => $firstDate,
                        'end_date'       => $lastDate
                    ]
                );

                $requestItems = json_decode($request->items);

                if (!blank($requestItems)) {
                    foreach ($requestItems as $item) {
                        OrderItem::create([
                            'order_id'             => $this->frontendOrder->id,
                            'item_id'              => $item->item_id,
                            'item_category_id'     => $item->item_category->id,
                            'quantity'             => $item->quantity,
                            'discount'             => (float)$item->discount,
                            'price'                => $item->item_price,
                            'item_variations'      => json_encode($item->item_variations),
                            'instruction'          => $item->instruction,
                            'item_variation_total' => $item->item_variation_total,
                            'total_price'          => $item->total_price,
                        ]);

                        if ($item->taxes) {
                            $i               = 0;
                            $itemTaxArray = [];
                            foreach ($item->taxes as $tax) {
                                $itemTaxArray[$i] = [
                                    'order_id'   => $this->frontendOrder->id,
                                    'item_id'    => $item->item_id,
                                    'tax_id'     => $tax->id,
                                    'name'       => $tax->name,
                                    'code'       => $tax->code,
                                    'tax_rate'   => $tax->tax_rate,
                                    'tax_amount' => $tax->tax_amount,
                                    'created_at' => now(),
                                    'updated_at' => now()
                                ];
                                $i++;
                            }
                            OrderTax::insert($itemTaxArray);
                        }
                    }
                }


                if (!blank($sortedDates)) {
                    foreach ($sortedDates as $date) {
                        OrderDeliveryDate::create([
                            'order_id'             => $this->frontendOrder->id,
                            'date'                 => Carbon::parse($date)->format('Y-m-d H:i:s')
                        ]);
                    }
                }

                $requestMealTypes = json_decode($request->meal_types);
                if (!blank($requestMealTypes)) {
                    foreach ($requestMealTypes as $mealType) {
                        OrderItemCategory::create([
                            'order_id'               => $this->frontendOrder->id,
                            'order_item_category_id' => $mealType->id
                        ]);
                    }
                }

                $this->frontendOrder->order_serial_no = date('dmy') . $this->frontendOrder->id;
                $this->frontendOrder->order_area_id = $request->area;
                $this->frontendOrder->save();

                $userAddress =  Address::where('user_id', Auth::user()->id)->first();

                if ($userAddress) {
                    $userAddress->update([
                        'name'         => $request->name,
                        'address'      => $request->address,
                        'area_id'      => $request->area,
                        'phone'        => $request->phone,
                        'country_code' => $request->country_code
                    ]);
                } else {
                    Address::create([
                        'user_id'      => Auth::user()->id,
                        'name'         => $request->name,
                        'address'      => $request->address,
                        'area_id'      => $request->area,
                        'phone'        => $request->phone,
                        'country_code' => $request->country_code
                    ]);
                }

                $orderArea = DeliveryArea::findOrFail($request->area);
                OrderAddress::create([
                    'order_id'     => $this->frontendOrder->id,
                    'user_id'      => Auth::user()->id,
                    'name'         => $request->name,
                    'address'      => $request->address,
                    'area'         => $orderArea->name,
                    'phone'        => $request->phone,
                    'country_code' => $request->country_code
                ]);

                SendOrderMail::dispatch(['order_id' => $this->frontendOrder->id, 'status' => OrderStatus::PENDING]);
                SendOrderSms::dispatch(['order_id' => $this->frontendOrder->id, 'status' => OrderStatus::PENDING]);
                SendOrderPush::dispatch(['order_id' => $this->frontendOrder->id, 'status' => OrderStatus::PENDING]);

                SendOrderGotMail::dispatch(['order_id' => $this->frontendOrder->id]);
                SendOrderGotSms::dispatch(['order_id' => $this->frontendOrder->id]);
                SendOrderGotPush::dispatch(['order_id' => $this->frontendOrder->id]);
            });
            return $this->frontendOrder;
        } catch (Exception $exception) {
            DB::rollBack();
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(FrontendOrder $frontendOrder): FrontendOrder|array
    {
        try {
            if ($frontendOrder->user_id == Auth::user()->id) {
                return $frontendOrder;
            }
            return [];
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function changeStatus(FrontendOrder $frontendOrder, OrderStatusRequest $request): FrontendOrder
    {
        try {
            if ($frontendOrder->user_id == Auth::user()->id) {
                if ($request->status == OrderStatus::CANCELED) {
                    if ($frontendOrder->status >= OrderStatus::ACCEPT) {
                        throw new Exception(trans('all.message.order_accept'), 422);
                    } else {
                        if ($frontendOrder->transaction) {
                            app(PaymentService::class)->cashBack(
                                $frontendOrder,
                                'credit',
                                rand(111111111111111, 99999999999999)
                            );
                        }
                        SendOrderMail::dispatch(['order_id' => $frontendOrder->id, 'status' => $request->status]);
                        SendOrderSms::dispatch(['order_id' => $frontendOrder->id, 'status' => $request->status]);
                        SendOrderPush::dispatch(['order_id' => $frontendOrder->id, 'status' => $request->status]);
                        $frontendOrder->status = $request->status;
                        $frontendOrder->save();
                    }
                }
            }
            return $frontendOrder;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}