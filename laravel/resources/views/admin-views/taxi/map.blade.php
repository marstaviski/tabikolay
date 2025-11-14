@extends('layouts.admin.app')

@section('title', translate('Live_Map'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title"><i class="tio-map"></i> {{translate('Live_Map')}}</h1>
                </div>
            </div>
        </div>
        <!-- End Page Header -->
        <div class="row gx-2 gx-lg-3">
            <div class="col-sm-12 col-lg-12 mb-3 mb-lg-2">
                <!-- Card -->
                <div class="card">
                    <div class="card-body">
                        <div id="map" style="height: 600px;"></div>
                    </div>
                </div>
                <!-- End Card -->
            </div>
        </div>
    </div>

@endsection

@push('script_2')
    <script src="https://maps.googleapis.com/maps/api/js?key={{\App\Models\BusinessSetting::where('key', 'map_api_key')->first()->value}}&libraries=places"></script>

    <script>
        var map;
        var markers = [];

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: 23.8103, lng: 90.4125},
                zoom: 12
            });

            setInterval(function() {
                updateMarkers();
            }, 5000);
        }

        function updateMarkers() {
            \$.get('{{route('admin.taxi.get-driver-locations')}}', function(data) {
                // Remove old markers
                for (var i = 0; i < markers.length; i++) {
                    markers[i].setMap(null);
                }
                markers = [];

                // Add new markers
                for (var i = 0; i < data.length; i++) {
                    var marker = new google.maps.Marker({
                        position: {lat: parseFloat(data[i].latitude), lng: parseFloat(data[i].longitude)},
                        map: map,
                        title: data[i].delivery_man.f_name + ' ' + data[i].delivery_man.l_name
                    });
                    markers.push(marker);
                }
            });
        }
    </script>
    <script>
        \$(document).ready(function() {
            initMap();
        });
    </script>
@endpush
