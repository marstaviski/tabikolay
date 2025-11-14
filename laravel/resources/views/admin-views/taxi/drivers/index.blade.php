@extends('layouts.admin.app')

@section('title', translate('Drivers'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title"><i class="tio-filter-list"></i> {{translate('Drivers')}}</h1>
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
                                <th style="width: 30%">{{translate('name')}}</th>
                                <th style="width: 25%">{{translate('contact')}}</th>
                                <th>{{translate('status')}}</th>
                                <th>{{translate('action')}}</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach(\App\Models\DeliveryMan::where('vehicle_id', '!=', null)->get() as \$key=>\$dm)
                                <tr>
                                    <td>{{\$key+1}}</td>
                                    <td>
                                        <span class="d-block font-size-sm text-body">
                                            {{\$dm['f_name'].' '.\$dm['l_name']}}
                                        </span>
                                    </td>
                                    <td>
                                        {{\$dm['phone']}}
                                    </td>
                                    <td>
                                        @if(\$dm->active)
                                            <span class="badge badge-success">{{translate('Online')}}</span>
                                        @else
                                            <span class="badge badge-danger">{{translate('Offline')}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-sm btn-white" href="{{route('admin.delivery-man.edit',[\$dm['id']])}}" title="{{translate('edit')}}"><i class="tio-edit"></i></a>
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
