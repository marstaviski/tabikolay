import 'package:flutter/material.dart';

class TaxiRequestScreen extends StatefulWidget {
  @override
  _TaxiRequestScreenState createState() => _TaxiRequestScreenState();
}

class _TaxiRequestScreenState extends State<TaxiRequestScreen> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Call Taxi'),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: <Widget>[
            Text(
              'Press the button to call a taxi',
            ),
            SizedBox(height: 20),
            ElevatedButton(
              onPressed: () {
                // TODO: Implement taxi call logic
              },
              child: Text('Call Taxi'),
            ),
          ],
        ),
      ),
    );
  }
}
