import 'package.dart';

class SubscriptionScreen extends StatefulWidget {
  @override
  _SubscriptionScreenState createState() => _SubscriptionScreenState();
}

class _SubscriptionScreenState extends State<SubscriptionScreen> {
  // TODO: Fetch subscription plans and current subscription
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('My Subscription'),
      ),
      body: Column(
        children: [
          // TODO: Display current subscription status
          Expanded(
            child: ListView.builder(
              itemCount: 3, // TODO: Replace with actual plan count
              itemBuilder: (context, index) {
                return ListTile(
                  title: Text('Plan \$index'), // TODO: Replace with plan name
                  subtitle: Text('Description of plan \$index'), // TODO: Replace with plan description
                  trailing: ElevatedButton(
                    onPressed: () {
                      // TODO: Implement subscription logic
                    },
                    child: Text('Subscribe'),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
