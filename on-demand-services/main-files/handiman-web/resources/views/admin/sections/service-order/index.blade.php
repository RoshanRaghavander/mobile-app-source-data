@extends('admin.layouts.master')

@push('css')
@endpush

@section('page-title')
    @include('admin.components.page-title', ['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb', [
        'breadcrumbs' => [
            [
                'name' => __('Dashboard'),
                'url' => setRoute('admin.dashboard'),
            ],
        ],
        'active' => __('Service Order Logs'),
    ])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("Trx") }}</th>
                            <th>{{ __("User") }}</th>
                            <th>{{ __("Amount") }}</th>
                            <th>{{ __("Method") }}</th>
                            {{-- <th>{{ __("Type") }}</th> --}}
                            <th>{{ __("time") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions  as $key => $item)
                            <tr>
                                <td>{{ @$item->trx_id }}</td>
                                <td> <a href="{{ setRoute('admin.users.details',@$item->user->username) }}">{{ @$item->user->username }}</a> </td>
                                <td>{{ @$item->payable }} {{ get_default_currency_code() }}</td>
                                <td>
                                    @if ($item->details->payment_type == "cash_on_delivery")
                                        <span class="text--info"> {{ __("Cash On Delivery") }} </span>
                                    @else
                                        @if ($item->payment_gateway_currency_id)
                                            <span class="text--info">{{ $item->currency->name  }}</span>
                                        @else
                                            <span class="text--info"> {{ __("My Wallet") }} </span>
                                        @endif
                                    @endif
                                    {{-- <span class="text--info"> {{ @$item->currency->name ?? 'Cash On Delivery' }} </span> --}}
                                </td>
                                {{-- <td>{{ @$item->type ?? 'N/A'}} </td> --}}
                                <td>{{ date('d/m/Y H:i', strtotime($item->created_at)) }}</td>
                                <td>
                                    @include('admin.components.link.info-default',[
                                        'href'          => setRoute('admin.service.order.details', $item->id),
                                        'permission'    => "admin.service.order.details",
                                    ])

                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 8])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($transactions) }}
        </div>
    </div>
@endsection

@push('script')
@endpush
