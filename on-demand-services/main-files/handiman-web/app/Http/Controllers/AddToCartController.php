<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\Api\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorService;
use Gloudemans\Shoppingcart\Facades\Cart;

class AddToCartController extends Controller
{
    public function serviceAddToCart(Request $request) {

        if ($request->ajax()) {

           if(auth()->guard('web')->check() == false){
            $data = [
                'redirect_route' => route('user.login'),
            ];
            $success = ['success' => [__('please login')]];
            return Helpers::success($success, (object)$data, 200);
           }
            $service = VendorService::find($request->id);

            $cart = Cart::content();
            $vendorId = null;
            foreach ($cart as $item) {
                $currentVendorId = $item->options->get('vendor_id');
            }

            if (Cart::count()>0) {

                if ($currentVendorId == $service->vendor_id) {
                    Cart::add([
                        'id'      => $service->id,
                        'name'    => $service->service_name,
                        'qty'     => $request->service_qty,
                        'price'   => $service->price,
                        'details' => $service->details,
                        'weight'  => '1',
                        'options' => [
                            'thumbnail' => $service->thumbnail,
                            'item'   => $service->item,
                            'cat_id'  => $service->category_id,
                            'user_id'  => auth()->user()->id,
                            'vendor_id'  => $service->vendor_id,
                            'main_amount'   => $service->price*$request->service_qty,
                        ]
                    ]);

                    $success = ['success' => [__('Cart Added Successfully')]];
                    return Helpers::success($success, null, 200);

                }else {
                    $message =  ['error'=>[__('You Can\'t Add To Cart Different Vendor Services At a Time')]];
                    return Helpers::error($message,$request->id);
                }
            } else {

                Cart::add([
                    'id'      => $service->id,
                    'name'    => $service->service_name,
                    'qty'     => $request->service_qty,
                    'price'   => $service->price,
                    'details' => $service->details,
                    'weight'  => '1',
                    'options' => [
                        'thumbnail' => $service->thumbnail,
                        'item'   => $service->item,
                        'cat_id'  => $service->category_id,
                        'user_id'  => auth()->user()->id,
                        'vendor_id'  => $service->vendor_id,
                        'main_amount'   => $service->price*$request->service_qty,
                    ]
                ]);

                $success = ['success' => [__('Cart Added Successfully')]];
                return Helpers::success($success, null, 200);

            }

        }


    }
    public function serviceAddToCartSecond(Request $request){
        Cart::destroy();
        $service = VendorService::find($request->service_id);
        Cart::add([
            'id'      => $service->id,
            'name'    => $service->service_name,
            'qty'     => $request->service_qty,
            'price'   => $service->price,
            'details' => $service->details,
            'weight'  => '1',
            'options' => [
                'thumbnail' => $service->thumbnail,
                'item'   => $service->item,
                'cat_id'  => $service->category_id,
                'user_id'  => auth()->user()->id,
                'vendor_id'  => $service->vendor_id,
                'main_amount'   => $service->price*$request->service_qty,
            ]
        ]);
        return back()->with(['success' => [__('Cart Added Successfully')]]);
    }
    public function cartRemove(Request $request) {
        Cart::remove($request->target);
        return back()->with(['success' => [__('Cart removed Successfully')]]);

    }
}
