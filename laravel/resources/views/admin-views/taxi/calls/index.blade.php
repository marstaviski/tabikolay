@extends('layouts.admin.app')

@section('title', translate('Taxi_Calls'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title"><i class="tio-filter-list"></i> {{translate('Taxi_Calls')}}</h1>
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
                                <th style="width: 30%">{{translate('user')}}</th>
                                <th style="width: 25%">{{translate('driver')}}</th>
                                <th>{{translate('pickup_address')}}</th>
                                <th>{{translate('destination_address')}}</th>
                                <th>{{translate('status')}}</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach(\App\Models\TaxiCall::with(['user', 'deliveryMan'])->get() as \$key=>\$call)
                                <tr>
                                    <td>{{\$key+1}}</td>
                                    <td>
                                        <span class="d-block font-size-sm text-body">
                                            {{\$call->user ? \$call->user->f_name.' '.\$call->user->l_name : 'N/A'}}
                                        </span>
                                    </td>
                                    <td>
                                        {{\$call->deliveryMan ? \$call->deliveryMan->f_name.' '.\$call->deliveryMan->l_name : 'N/A'}}
                                    </td>
                                    <td>
                                        {{\$call->pickup_address}}
                                    </td>
                                    <td>
                                        {{\$call->destination_address}}
                                    </td>
                                    <td>
                                        {{\$call->status}}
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
