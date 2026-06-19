@extends('admin.layouts.master')

@push('css')
    <style>
        .fileholder {
            min-height: 194px !important;
        }

        .fileholder-files-view-wrp.accept-single-file .fileholder-single-file-view,.fileholder-files-view-wrp.fileholder-perview-single .fileholder-single-file-view{
            height: 150px !important;
        }
    </style>
@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Date Scheduling")])
@endsection

@section('content')

    <div class="table-area">
        <form action="{{ route('admin.service.schedule.date.update') }}" method="post">
            @csrf
            @method('PUT')
            <div class="row">
                <h4>{{ __("Date Scheduling") }}</h4>
                <div class="col-sm-6 d-flex">
                    <input type="number" value="{{ $schedule_date->schedule_date }}" name="schedule_date" class="form-control">
                    <button class="btn-info btn"> {{ __("Save") }} </button>
                </div>
                <div class="col-sm-2 d-flex">
                    @php
                        $currentDate = \Carbon\Carbon::now();
                        $schedule_date = DB::table('basic_settings')->first(); // how many date show
                    @endphp
                    <select id="selected_date" class="form--control schedule_date select2-basic">
                        @for ($i = 0; $i < $schedule_date->schedule_date; $i++)
                            <option value="{{ $currentDate->format('d-M-Y') }}">
                                {{ $currentDate->format('d-M-Y') }} {{-- ({{ $currentDate->format('l') }}) --}}
                            </option>
                            @php
                                $currentDate->addDay();
                            @endphp
                        @endfor
                    </select>
                </div>
            </div>

        </form>
        <div class="table-wrapper mt-3">
            <div class="table-header">
                <h5 class="title">{{ __("Time Scheduling") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'href'          => "#time-add",
                        'class'         => "modal-btn",
                        'text'          => __("Add New"),
                        'permission'    => "admin.time.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("SL") }}</th>
                            <th>{{ __("Start Time") }}</th>
                            <th>{{ __("End Time") }}</th>
                            <th>{{ __("Create By") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedule_time as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $schedule_time->firstItem() }}</td>
                                <td><span>{{ date("h:i A", strtotime($item->start_time )) }}</span></td>
                                <td><span>{{ date("h:i A", strtotime($item->end_time )) }}</span></td>
                                <td><span> {{ $item->admin->firstname }} {{ $item->admin->lastname }}</span></td>

                                {{-- <td>{{ $item->assignRole->count() }}</td> --}}
                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin.service.schedule.time.update",
                                        ])
                                        @include('admin.components.link.delete-default',[
                                            'class'         => "city-delete-btn",
                                            'permission'    => "admin.service.schedule.time.delete",
                                        ])
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 5])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{ $schedule_time->links() }}



    {{-- Add add-schedule time Modal --}}
    @include('admin.components.modals.add-schedule-time')

    {{-- Edit add-schedule time Modal --}}
    @include('admin.components.modals.edit-schedule-time')

@endsection

@push('script')
    <script>

        $(".city-delete-btn").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.service.schedule.time.delete') }}";
            var target      = oldData.id;
            var message     = `{{ __("Are you sure to delete this item") }}`;
            var remove     = '{{ __("Remove") }}'
            openDeleteModal(actionRoute,target,message,remove);

        });

        switcherAjax("{{ setRoute('admin.city.status.update') }}");

    </script>
@endpush
