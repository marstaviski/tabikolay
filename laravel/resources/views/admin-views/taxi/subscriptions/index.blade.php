@extends('layouts.admin.app')

@section('title', translate('Subscriptions'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title"><i class="tio-filter-list"></i> {{translate('Subscriptions')}}</h1>
                </div>
            </div>
        </div>
        <!-- End Page Header -->
        <div class="row gx-2 gx-lg-3">
            <div class="col-sm-12 col-lg-12 mb-3 mb-lg-2">
                <!-- Card -->
                <div class="card">
                    <!-- Header -->
                    <div class="card-header">
                        <h5 class="card-header-title"></h5>
                    </div>
                    <!-- End Header -->

                    <!-- Table -->
                    <div class="table-responsive datatable-custom">
                        <table id="column-search-datatable"
                               class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table"
                               data-hs-datatables-options='{
                                 "order": [],
                                 "orderCellsTop": true
                               }'>
                            <thead class="thead-light">
                            <tr>
                                <th>{{translate('#')}}</th>
                                <th style="width: 30%">{{translate('driver')}}</th>
                                <th style="width: 25%">{{translate('plan')}}</th>
                                <th>{{translate('start_date')}}</th>
                                <th>{{translate('end_date')}}</th>
                                <th>{{translate('status')}}</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach(\App\Models\DriverSubscription::with(['deliveryMan', 'subscriptionPlan'])->get() as \$key=>\$subscription)
                                <tr>
                                    <td>{{\$key+1}}</td>
                                    <td>
                                        <span class="d-block font-size-sm text-body">
                                            {{\$subscription->deliveryMan ? \$subscription->deliveryMan->f_name.' '.\$subscription->deliveryMan->l_name : 'N/A'}}
                                        </span>
                                    </td>
                                    <td>
                                        {{\$subscription->subscriptionPlan ? \$subscription->subscriptionPlan->name : 'N/A'}}
                                    </td>
                                    <td>
                                        {{\$subscription->start_date}}
                                    </td>
                                    <td>
                                        {{\$subscription->end_date}}
                                    </td>
                                    <td>
                                        @if(\$subscription->is_active)
                                            <span class="badge badge-success">{{translate('Active')}}</span>
                                        @else
                                            <span class="badge badge-danger">{{translate('Inactive')}}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- End Table -->
                </div>
                <!-- End Card -->
            </div>
        </div>
    </div>

@endsection

@push('script_2')
    <script>
        \$(document).on('ready', function () {
            // INITIALIZATION OF DATATABLES
            // =======================================================
            var datatable = \$('.datatable').DataTable();
        });
    </script>
@endpush
