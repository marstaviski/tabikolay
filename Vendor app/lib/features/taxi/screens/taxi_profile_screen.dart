import 'package:flutter/material.dart';

class TaxiProfileScreen extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Taksi Hizmet Sağlayıcısı'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Fleet Management',
              style: Theme.of(context).textTheme.headline6,
            ),
            // TODO: Add fleet management UI
            SizedBox(height: 20),
            Text(
              'Call History',
              style: Theme.of(context).textTheme.headline6,
            ),
            // TODO: Add call history UI
          ],
        ),
      ),
    );
  }
}
