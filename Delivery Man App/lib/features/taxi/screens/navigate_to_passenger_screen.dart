import 'package:flutter/material.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';

class NavigateToPassengerScreen extends StatefulWidget {
  @override
  _NavigateToPassengerScreenState createState() => _NavigateToPassengerScreenState();
}

class _NavigateToPassengerScreenState extends State<NavigateToPassengerScreen> {
  GoogleMapController _controller;
  // TODO: Add passenger location logic
  final LatLng _passengerPosition = LatLng(23.8103, 90.4125);

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Navigate to Passenger'),
      ),
      body: GoogleMap(
        initialCameraPosition: CameraPosition(
          target: _passengerPosition,
          zoom: 15,
        ),
        onMapCreated: (GoogleMapController controller) {
          _controller = controller;
        },
        markers: {
          Marker(
            markerId: MarkerId('passenger'),
            position: _passengerPosition,
          ),
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          // TODO: Implement trip start logic
        },
        child: Icon(Icons.navigation),
      ),
    );
  }
}
