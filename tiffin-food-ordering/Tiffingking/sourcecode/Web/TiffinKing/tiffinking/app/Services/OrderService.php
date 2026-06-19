<?php

namespace App\Services;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Enums\Status;
use App\Models\Order;
use App\Models\Address;
use App\Models\OrderTax;
use App\Models\OrderItem;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\SendOrderSms;
use App\Models\DeliveryArea;
use App\Models\OrderAddress;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use App\Events\SendOrderMail;
use App\Events\SendOrderPush;
use App\Libraries\AppLibrary;
use App\Models\OrderDeliveryDate;
use App\Models\OrderItemCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\PosOrderRequest;
use App\Events\SendOrderDeliveryBoySms;
use App\Events\SendOrderDeliveryBoyMail;
use App\Events\SendOrderDeliveryBoyPush;
use App\Http\Requests\OrderStatusRequest;
use App\Http\Requests\PaymentStatusRequest;

class OrderService
{
    public object $order;
    protected array $orderFilter = [
        'order_serial_no',
        'user_id',
        'total',
        'order_type',
        'order_datetime',
        'payment_method',
        'payment_status',
        'status',
        'delivery_boy_id',
        'source',
        'meal_type',
        'active'
    ];

    protected array $exceptFilter = [
        'excepts'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            $requests    = $request->all();
            $method      = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType   = $request->get('order_by') ?? 'desc';

            return Order::with('transaction', 'orderItems')->where('active', Status::ACTIVE)->where(function ($query) use ($requests) {
                if (isset($requests['from_date']) && isset($requests['to_date'])) {
                    $first_date = Date('Y-m-d', strtotime($requests['from_date']));
                    $last_date  = Date('Y-m-d', strtotime($requests['to_date']));
                    $query->whereDate('order_datetime', '>=', $first_date)->whereDate(
                        'order_datetime',
                        '<=',
                        $last_date
                    );
                }
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->orderFilter)) {
                        if ($key === "status" || $key == "active" || $key == 'meal_type') {
                            $query->where($key, (int)$request);
                        } else {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }

                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('order_type', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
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
    public function userOrder(PaginateRequest $request, User $user)
    {
        try {
            $requests    = $request->all();
            $method      = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType   = $request->get('order_by') ?? 'desc';

            return Order::where('active', Status::ACTIVE)->where(function ($query) use ($requests, $user) {
                $query->where('user_id', $user->id);
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->orderFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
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
            })->orderBy($orderColumn, $orderType)->$method(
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
    public function posOrderStore(PosOrderRequest $request): object
    {
        try {
            DB::transaction(function () use ($request) {
                $requestDeliveryDates = json_decode($request->delivery_dates);
                $sortedDates = collect($requestDeliveryDates)->sort()->values();
                $firstDate = Carbon::parse($sortedDates->first())->format('Y-m-d H:i:s');
                $lastDate = Carbon::parse($sortedDates->last())->format('Y-m-d H:i:s');

                $this->order = Order::create(
                    $request->validated() + [
                        'user_id'        => $request->customer_id,
                        'status'         => OrderStatus::ACCEPT,
                        'order_datetime' => date('Y-m-d H:i:s'),
                        'token'          => $request->token,
                        'payment_status' => PaymentStatus::PAID,
                        'active'         => Status::ACTIVE,
                        'start_date'     => $firstDate,
                        'end_date'       => $lastDate
                    ]
                );

                $requestItems = json_decode($request->items);

                if (!blank($requestItems)) {
                    foreach ($requestItems as $item) {
                        OrderItem::create([
                            'order_id'             => $this->order->id,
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
                                    'order_id'   => $this->order->id,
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
                            'order_id'             => $this->order->id,
                            'date'                 => Carbon::parse($date)->format('Y-m-d H:i:s')
                        ]);
                    }
                }

                $requestMealTypes = json_decode($request->meal_types);
                if (!blank($requestMealTypes)) {
                    foreach ($requestMealTypes as $mealType) {
                        OrderItemCategory::create([
                            'order_id'               => $this->order->id,
                            'order_item_category_id' => $mealType->id
                        ]);
                    }
                }

                $this->order->order_serial_no = date('dmy') . $this->order->id;
                $this->order->order_area_id = $request->area_id;
                $this->order->save();

                $orderAddress = Address::where('user_id', $request->customer_id)->first();
                $orderArea = DeliveryArea::findOrFail($request->area_id);
                OrderAddress::create([
                    'order_id'     => $this->order->id,
                    'user_id'      => $orderAddress->user_id,
                    'name'         => $orderAddress->name,
                    'address'      => $orderAddress->address,
                    'area'         => $orderArea->name,
                    'phone'        => $orderAddress->phone,
                    'country_code' => $orderAddress->country_code
                ]);

                if ($this->order->status ===  OrderStatus::ACCEPT) {
                    foreach ($this->order->orderItemCategories as $category) {
                        foreach ($this->order->deliveryDates as $date) {
                            OrderHistory::create([
                                'order_id'               => $this->order->id,
                                'order_item_category_id' => $category->order_item_category_id,
                                'delivery_boy_id'        => null,
                                'date'                   => $date->date,
                                'status'                 => OrderStatus::ACCEPT,
                            ]);
                        }
                    }
                }
            });
            return $this->order;
        } catch (Exception $exception) {
            DB::rollBack();
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function show(Order $order, $auth = false): Order|array
    {
        try {
            if ($auth) {
                if ($order->user_id == Auth::user()->id) {
                    return $order;
                } else {
                    return [];
                }
            } else {
                return $order;
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function orderDetails(User $user, Order $order): Order|array
    {
        try {
            if ($order->user_id == $user->id) {
                return $order;
            } else {
                return [];
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function deliveryBoyOrder(PaginateRequest $request)
    {
        try {
            $requests = $request->all();
            $method = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType = $request->get('order_by') ?? 'desc';
            $categoryId = (int)$request->get('category_id');

            if (!$categoryId) {
                return [];
            }

            return OrderHistory::with([
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
            ])->where('order_item_category_id', $categoryId)
                ->whereDate('date', '=', now())
                ->where('delivery_boy_id', Auth::user()->id)
                ->where('status', '!=', OrderStatus::DELIVERED)
                ->orderBy($orderColumn, $orderType)->$method(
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
    public function deliveryBoyOrderHistory(PaginateRequest $request)
    {
        try {
            $requests = $request->all();
            $method = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType = $request->get('order_by') ?? 'desc';
            $categoryId = (int)$request->get('category_id');

            if (!$categoryId) {
                return [];
            }

            return OrderHistory::with([
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
            ])->where('order_item_category_id', $categoryId)
                ->where('delivery_boy_id', Auth::user()->id)
                ->where('status', OrderStatus::DELIVERED)
                ->orderBy($orderColumn, $orderType)->$method(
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
    public function deliveryBoyOrderDetails(OrderHistory $orderHistory): OrderHistory|array
    {
        try {
            if ($orderHistory->delivery_boy_id == Auth::user()->id) {
                return $orderHistory->load([
                    'order.user',
                    'order.address',
                    'order.deliveryBoy',
                    'order.transaction',
                    'order.orderItems',
                    'order.orderItemCategories.orderItemCategory',
                    'order.deliveryDates',
                ]);
            } else {
                return [];
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function deliveryBoyOrderChangeStatus(OrderHistory $orderHistory, OrderStatusRequest $request): OrderHistory
    {
        try {
            SendOrderMail::dispatch(['order_id' => $orderHistory->order_id, 'status' => OrderStatus::DELIVERED]);
            SendOrderSms::dispatch(['order_id' => $orderHistory->order_id, 'status' => OrderStatus::DELIVERED]);
            SendOrderPush::dispatch(['order_id' => $orderHistory->order_id, 'status' => OrderStatus::DELIVERED]);

            $orderHistory->status          = OrderStatus::DELIVERED;
            $orderHistory->save();

            $latestHistory = OrderHistory::where('order_id', $orderHistory->order_id)->orderByDesc('id')->first();
            $order =  Order::findOrFail($orderHistory->order_id);
            if ($latestHistory && $latestHistory->id === $orderHistory->id && $orderHistory->status > OrderStatus::OUT_FOR_DELIVERY) {
                $order->status = OrderStatus::DELIVERED;
                $order->save();
            }
            return $orderHistory->load([
                'order.user',
                'order.address',
                'order.deliveryBoy',
                'order.transaction',
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
                'order.deliveryDates',
            ]);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function deliveredOrder(PaginateRequest $request, User $user)
    {
        try {
            $isPaginated = $request->boolean('paginate');
            $perPage = (int) $request->get('per_page', 10);
            $orderColumn = $request->get('order_column', 'id');
            $orderType = $request->get('order_by', 'desc');
            $categoryId = (int) $request->get('category_id');

            if (!$categoryId) {
                return $isPaginated
                    ? new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage, $request->get('page', 1), [
                        'path' => $request->url(),
                        'pageName' => 'page',
                    ])
                    : collect([]);
            }

            $query = OrderHistory::with([
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
            ])
                ->where('order_item_category_id', $categoryId)
                ->where('delivery_boy_id', $user->id)
                ->whereHas('order', function ($query) {
                    $query->whereNotIn('status', [
                        OrderStatus::PENDING,
                        OrderStatus::REJECTED,
                        OrderStatus::CANCELED,
                    ]);
                })
                ->orderBy($orderColumn, $orderType);

            $orderHistories = $isPaginated
                ? $query->paginate($perPage)
                : $query->get();

            return $orderHistories;
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function deliveryBoyDeliveredOrderDetails(User $user,  OrderHistory $orderHistory): OrderHistory|array
    {
        try {
            if ($orderHistory->delivery_boy_id == $user->id) {
                return $orderHistory->load([
                    'order.user',
                    'order.address',
                    'order.deliveryBoy',
                    'order.transaction',
                    'order.orderItems',
                    'order.orderItemCategories.orderItemCategory',
                    'order.deliveryDates',
                ]);
            } else {
                return [];
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function deliveryBoyOrderCount(): array
    {
        try {
            $orderCountArray                    = [];
            $orderCountArray['total_delivered'] = OrderHistory::where('delivery_boy_id', Auth::id())
                ->whereDate('date', now())
                ->where('status', OrderStatus::DELIVERED)
                ->whereHas('order.deliveryDates', function ($query) {
                    $query->whereDate('date', now());
                })->with(['order'])->count();

            $orderCountArray['total_pending']  = OrderHistory::where('delivery_boy_id', Auth::id())
                ->whereDate('date', now())
                ->where('status', '!=', OrderStatus::DELIVERED)
                ->whereHas('order.deliveryDates', function ($query) {
                    $query->whereDate('date', now());
                })->with(['order'])->count();

            return $orderCountArray;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function changeStatus(Order $order, $auth = false, OrderStatusRequest $request): Order|array
    {
        try {
            $checkHistory = OrderHistory::where('order_id', $order->id)->first();
            if ($auth) {
                if ($order->user_id == Auth::user()->id) {
                    if ($request->reason) {
                        $order->reason = $request->reason;
                    }

                    if ($request->status == OrderStatus::REJECTED || $request->status == OrderStatus::CANCELED) {
                        if ($order->transaction) {
                            app(PaymentService::class)->cashBack(
                                $order,
                                'credit',
                                rand(111111111111111, 99999999999999)
                            );
                        }
                    }

                    if ($request->status ===  OrderStatus::ACCEPT && !$checkHistory) {
                        foreach ($order->orderItemCategories as $category) {
                            foreach ($order->deliveryDates as $date) {
                                OrderHistory::create([
                                    'order_id'               => $order->id,
                                    'order_item_category_id' => $category->order_item_category_id,
                                    'delivery_boy_id'        => null,
                                    'date'                   => $date->date,
                                    'status'                 => OrderStatus::ACCEPT,
                                ]);
                            }
                        }
                    }
                    SendOrderMail::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                    SendOrderSms::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                    SendOrderPush::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                    $order->status = $request->status;
                    $order->save();
                }
            } else {
                if ($request->status == OrderStatus::REJECTED || $request->status == OrderStatus::CANCELED) {
                    $request->validate([
                        'reason' => 'required|max:700',
                    ]);

                    if ($request->reason) {
                        $order->reason = $request->reason;
                    }

                    if ($order->transaction) {
                        app(PaymentService::class)->cashBack(
                            $order,
                            'credit',
                            rand(111111111111111, 99999999999999)
                        );
                    }
                }

                if ($request->status ===  OrderStatus::ACCEPT && !$checkHistory) {
                    foreach ($order->orderItemCategories as $category) {
                        foreach ($order->deliveryDates as $date) {
                            OrderHistory::create([
                                'order_id'               => $order->id,
                                'order_item_category_id' => $category->order_item_category_id,
                                'delivery_boy_id'        => null,
                                'date'                   => $date->date,
                                'status'                 => OrderStatus::ACCEPT,
                            ]);
                        }
                    }
                }
                SendOrderMail::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                SendOrderSms::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                SendOrderPush::dispatch(['order_id' => $order->id, 'status' => $request->status]);
                $order->status = $request->status;
                $order->save();
            }
            return $order;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function changePaymentStatus(Order $order, $auth = false, PaymentStatusRequest $request): Order|array
    {
        try {
            if ($auth) {
                if ($order->user_id == Auth::user()->id) {
                    $order->payment_status = $request->payment_status;
                    $order->save();
                    return $order;
                } else {
                    return [];
                }
            } else {
                $order->payment_status = $request->payment_status;
                $order->save();
                return $order;
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function selectDeliveryBoy(Order $order, $auth = false, Request $request)
    {
        try {
            return DB::transaction(function () use ($order, $auth, $request) {
                if ($auth && $order->user_id !== Auth::id()) {
                    return [];
                }

                $existingDeliveryBoyId = $order->delivery_boy_id;
                $newDeliveryBoyId = $request->delivery_boy_id;

                if (!$existingDeliveryBoyId) {
                    OrderHistory::where([
                        'order_id' => $order->id,
                    ])->update(['delivery_boy_id' => $newDeliveryBoyId]);
                } elseif ($existingDeliveryBoyId !== $newDeliveryBoyId) {
                    OrderHistory::where([
                        'order_id' => $order->id,
                        'delivery_boy_id' => $existingDeliveryBoyId
                    ])->update(['delivery_boy_id' => $newDeliveryBoyId]);
                }

                $order->delivery_boy_id = $newDeliveryBoyId;
                $order->save();

                $payload = ['order_id' => $order->id, 'status' => 101];
                SendOrderDeliveryBoyMail::dispatch($payload);
                SendOrderDeliveryBoySms::dispatch($payload);
                SendOrderDeliveryBoyPush::dispatch($payload);

                return $order;
            });
        } catch (Exception $exception) {
            Log::error('selectDeliveryBoy error: ' . $exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function destroy(Order $order)
    {
        try {
            DB::transaction(function () use ($order) {
                $order->address()?->delete();
                $order->coupon()?->delete();
                $order->orderItems()?->delete();
                $order->delete();
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function salesReportOverview(Request $request)
    {
        try {
            $requests    = $request->all();
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType   = $request->get('order_by') ?? 'desc';

            $orders = Order::with('transaction', 'orderItems')->where('active', Status::ACTIVE)->whereNotIn('status', [OrderStatus::PENDING, OrderStatus::CANCELED, OrderStatus::REJECTED])->where(function ($query) use ($requests) {
                if (isset($requests['from_date']) && isset($requests['to_date'])) {
                    $first_date = Date('Y-m-d', strtotime($requests['from_date']));
                    $last_date  = Date('Y-m-d', strtotime($requests['to_date']));
                    $query->whereDate('order_datetime', '>=', $first_date)->whereDate(
                        'order_datetime',
                        '<=',
                        $last_date
                    );
                }
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->orderFilter)) {
                        if ($key === "status") {
                            $query->where($key, (int)$request);
                        } else if ($key === 'payment_method' && (int)$request < 0) {
                            $query->where('pos_payment_method', abs($request));
                        } else if ($key === 'source') {
                            $query->where($key, $request);
                        } else {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }

                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('order_type', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->get();
            $salesReportArray = [];

            $salesReportArray['total_orders']           = $orders->count();
            $salesReportArray['total_earnings']         = AppLibrary::currencyAmountFormat($orders->where('payment_status', PaymentStatus::PAID)->sum('total'));
            $salesReportArray['total_tax']              = AppLibrary::currencyAmountFormat($orders->where('payment_status', PaymentStatus::PAID)->sum('total_tax'));
            $salesReportArray['total_delivery_charges'] = AppLibrary::currencyAmountFormat($orders->where('payment_status', PaymentStatus::PAID)->sum('delivery_charge'));

            return $salesReportArray;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}