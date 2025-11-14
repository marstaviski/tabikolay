import 'package:flutter/material.dart';

class DriverOnlineScreen extends StatefulWidget {
  @override
  _DriverOnlineScreenState createState() => _DriverOnlineScreenState();
}

class _DriverOnlineScreenState extends State<DriverOnlineScreen> {
  bool _isOnline = false;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Driver Status'),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: <Widget>[
            Text(
              _isOnline ? 'You are online' : 'You are offline',
            ),
            SizedBox(height: 20),
            Switch(
              value: _isOnline,
              onChanged: (value) {
                setState(() {
                  _isOnline = value;
                });
                // TODO: Implement online/offline logic
              },
            ),
          ],
        ),
      ),
    );
  }
}
