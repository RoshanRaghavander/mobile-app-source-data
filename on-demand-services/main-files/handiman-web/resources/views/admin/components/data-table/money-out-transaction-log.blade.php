<table class="custom-table transaction-search-table">
    <thead>
        <tr>
            <th>{{ __("SL") }}</th>
            <th>{{ __("Transaction Id") }}</th>
            <th>{{ __("Email") }}</th>
            <th>{{ __("username") }}</th>
            <th>{{ __("Amount") }}</th>
            <th>{{ __("Method") }}</th>
            <th>{{ __("Status") }}</th>
            <th>{{ __("time") }}</th>
            <th>{{ __("Action") }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transactions  as $key => $item)
            <tr>
                <td>{{ $transactions->firstItem()+$loop->index}}</td>
                <td>{{ $item->trx_id }}</td>
                <td>{{ @$item->vendor->email }}</td>
                <td>{{ @$item->vendor->username }}</td>
                <td>{{ get_amount($item->request_amount) }} {{ get_default_currency_code() }}</td>
                <td><span class="text--info">{{ @$item->gateway_currency->name }}</span></td>
                <td><span class="{{ $item->stringStatus->class }}">{{ $item->stringStatus->value }}</span></td>
                <td>{{ $item->created_at->format('d-m-y h:i:s A') }}</td>
                <td>
                    @include('admin.components.link.info-default',[
                        'href'          => setRoute('admin.money.out.details', $item->id),
                        'permission'    => "admin.money.out.details",
                    ])
                </td>
            </tr>
        @empty
        @include('admin.components.alerts.empty',['colspan' => 10])
        @endforelse
    </tbody>
</table>
