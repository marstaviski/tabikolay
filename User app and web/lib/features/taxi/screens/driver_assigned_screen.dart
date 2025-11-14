import 'package:flutter/material.dart';

class DriverAssignedScreen extends StatefulWidget {
  @override
  _DriverAssignedScreenState createState() => _DriverAssignedScreenState();
}

class _DriverAssignedScreenState extends State<DriverAssignedScreen> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Driver Assigned'),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: <Widget>[
            Text(
              'Driver is on the way!',
            ),
            // TODO: Display driver information
          ],
        ),
      ),
    );
  }
}
