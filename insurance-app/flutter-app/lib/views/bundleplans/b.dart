import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

// Helper Function for Opacity
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// Data Model for Insurance Plans
class InsurancePlan {
  final String id;
  final String name;
  final String description;
  final IconData icon;
  final double basePremium;
  final List<String> benefits;
  bool isSelected;

  InsurancePlan({
    required this.id,
    required this.name,
    required this.description,
    required this.icon,
    required this.basePremium,
    required this.benefits,
    this.isSelected = false,
  });
}

// SCREEN 1: Plan Selection Screen
class BundlePlanScreen extends StatefulWidget {
  const BundlePlanScreen({super.key});

  @override
  State<BundlePlanScreen> createState() => BundlePlanScreenState();
}

class BundlePlanScreenState extends State<BundlePlanScreen> with SingleTickerProviderStateMixin {
  late AnimationController _animationController;
  late Animation<double> _fadeAnimation;

  // Enhanced Data with more benefits
  final List<InsurancePlan> plans = [
    InsurancePlan(
        id: 'health',
        name: 'Health Insurance',
        description: 'Comprehensive medical coverage for you and your family.',
        icon: FontAwesomeIcons.heartPulse,
        basePremium: 150.00,
        benefits: ['Doctor visits', 'Prescription drugs', 'Emergency care', 'Mental health services']),
    InsurancePlan(
        id: 'vehicle',
        name: 'Vehicle Insurance',
        description: 'Protection for your car against accidents, theft, and damage.',
        icon: FontAwesomeIcons.car,
        basePremium: 85.50,
        benefits: ['Collision coverage', 'Liability protection', 'Roadside assistance', 'Rental reimbursement']),
    InsurancePlan(
        id: 'life',
        name: 'Life Insurance',
        description: 'Secure your family\'s financial future with a term life plan.',
        icon: FontAwesomeIcons.userShield,
        basePremium: 60.00,
        benefits: ['Death benefit', 'Terminal illness coverage', 'Flexible premiums', 'Convertible policy']),
    InsurancePlan(
        id: 'travel',
        name: 'Travel Insurance',
        description: 'Worry-free travels with coverage for trips and luggage.',
        icon: FontAwesomeIcons.planeDeparture,
        basePremium: 45.00,
        benefits: ['Trip cancellation', 'Lost luggage', 'Medical emergencies', 'Travel delays']),
    InsurancePlan(
        id: 'home',
        name: 'Home Insurance',
        description: 'Protect your home and belongings from unexpected events.',
        icon: FontAwesomeIcons.house,
        basePremium: 95.75,
        benefits: ['Property damage', 'Theft protection', 'Natural disasters', 'Liability coverage']),
    InsurancePlan(
        id: 'pet',
        name: 'Pet Insurance',
        description: 'Keep your furry friends healthy with comprehensive coverage.',
        icon: FontAwesomeIcons.paw,
        basePremium: 35.25,
        benefits: ['Accident coverage', 'Illness protection', 'Routine care', 'Emergency services']),
  ];

  @override
  void initState() {
    super.initState();
    _animationController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );
    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _animationController, curve: Curves.easeInOut),
    );
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  void togglePlanSelection(int index) {
    setState(() {
      plans[index].isSelected = !plans[index].isSelected;
    });
  }

  @override
  Widget build(BuildContext context) {
    List<InsurancePlan> selectedPlans = plans.where((p) => p.isSelected).toList();
    int selectedCount = selectedPlans.length;
    double subtotal = selectedPlans.fold(0, (sum, item) => sum + item.basePremium);
    double discountPercentage = selectedCount >= 2 ? (selectedCount * 5.0) : 0.0;
    double discountAmount = (subtotal * discountPercentage) / 100;
    double total = subtotal - discountAmount;
    bool canProceed = selectedCount >= 2;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Create Your Insurance Bundle'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const Icon(Icons.info_outline),
            onPressed: () => _showInfoDialog(context),
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: Column(
          children: [
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.all(16.0),
                itemCount: plans.length,
                itemBuilder: (context, index) {
                  return AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    curve: Curves.easeInOut,
                    margin: const EdgeInsets.only(bottom: 16.0),
                    child: buildPlanCard(plans[index], index),
                  );
                },
              ),
            ),
            buildSummarySection(canProceed, selectedCount, subtotal, discountPercentage, total, selectedPlans),
          ],
        ),
      ),
    );
  }

  Widget buildPlanCard(InsurancePlan plan, int index) {
    return Card(
      color: Colors.white,
      elevation: plan.isSelected ? 8.0 : 2.0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16.0),
        side: BorderSide(
          color: plan.isSelected ? Theme.of(context).primaryColor : Colors.transparent,
          width: 2.0,
        ),
      ),
      shadowColor: Theme.of(context).primaryColor.withValues(alpha: 0.2),
      child: InkWell(
        borderRadius: BorderRadius.circular(16.0),
        onTap: () => togglePlanSelection(index),
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  FaIcon(plan.icon, size: 36, color: Theme.of(context).primaryColor),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(plan.name, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 4),
                        Text(plan.description, style: TextStyle(fontSize: 14, color: Colors.grey.shade600)),
                      ],
                    ),
                  ),
                  AnimatedSwitcher(
                    duration: const Duration(milliseconds: 300),
                    child: plan.isSelected
                        ? Icon(Icons.check_circle, color: Colors.green.shade600, size: 28)
                        : Icon(Icons.radio_button_unchecked, color: Colors.grey.shade400, size: 28),
                  ),
                ],
              ),
              if (plan.isSelected) ...[
                const SizedBox(height: 16),
                const Divider(),
                const SizedBox(height: 12),
                Text('Key Benefits:', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.grey.shade700)),
                const SizedBox(height: 8),
                ...plan.benefits.map((benefit) => Padding(
                  padding: const EdgeInsets.only(bottom: 4.0),
                  child: Row(
                    children: [
                      Icon(Icons.check, size: 16, color: Colors.green.shade500),
                      const SizedBox(width: 8),
                      Expanded(child: Text(benefit, style: TextStyle(fontSize: 14))),
                    ],
                  ),
                )),
              ],
            ],
          ),
        ),
      ),
    );
  }

  Widget buildSummarySection(bool canProceed, int count, double sub, double discP, double total, List<InsurancePlan> plans) {
    return AnimatedContainer(
      duration: const Duration(milliseconds: 300),
      padding: const EdgeInsets.all(24.0),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
            offset: const Offset(0, -5),
          ),
        ],
        borderRadius: const BorderRadius.only(
          topLeft: Radius.circular(24),
          topRight: Radius.circular(24),
        ),
      ),
      child: Column(
        children: [
          Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
            Text('Subtotal ($count plans)', style: const TextStyle(fontSize: 16)),
            Text('\$${sub.toStringAsFixed(2)}', style: const TextStyle(fontSize: 16)),
          ]),
          const SizedBox(height: 8),
          Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
            Text('Bundle Discount (${discP.toStringAsFixed(0)}%)',
                style: TextStyle(fontSize: 16, color: Colors.green.shade700)),
            Text('- \$${(sub - total).toStringAsFixed(2)}',
                style: TextStyle(fontSize: 16, color: Colors.green.shade700)),
          ]),
          const Divider(height: 24, thickness: 1),
          Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
            const Text('Total Monthly Premium', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
            Text('\$${total.toStringAsFixed(2)}', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
          ]),
          const SizedBox(height: 20),
          AnimatedContainer(
            duration: const Duration(milliseconds: 300),
            width: double.infinity,
            child: ElevatedButton(
              onPressed: canProceed
                  ? () {
                Navigator.push(
                  context,
                  PageRouteBuilder(
                    pageBuilder: (context, animation, secondaryAnimation) => BundleReviewScreen(selectedPlans: plans),
                    transitionsBuilder: (context, animation, secondaryAnimation, child) {
                      return FadeTransition(opacity: animation, child: child);
                    },
                    transitionDuration: const Duration(milliseconds: 500),
                  ),
                );
              }
                  : null,
              style: ElevatedButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 16),
                backgroundColor: Theme.of(context).primaryColor,
                foregroundColor: Colors.white,
                disabledBackgroundColor: Colors.grey.shade400,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: Text(
                canProceed ? 'Review Bundle' : 'Select at least 2 plans',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
            ),
          )
        ],
      ),
    );
  }

  void _showInfoDialog(BuildContext context) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Bundle Discount'),
        content: const Text('Select 2 or more plans to qualify for our bundle discount. Each additional plan adds 5% to your discount (up to 25%).'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Got it!'),
          ),
        ],
      ),
    );
  }
}

// SCREEN 2: Bundle Review Screen
class BundleReviewScreen extends StatefulWidget {
  final List<InsurancePlan> selectedPlans;

  const BundleReviewScreen({super.key, required this.selectedPlans});

  @override
  State<BundleReviewScreen> createState() => BundleReviewScreenState();
}

class BundleReviewScreenState extends State<BundleReviewScreen> with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _scaleAnimation;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 500),
      vsync: this,
    );
    _scaleAnimation = Tween<double>(begin: 0.8, end: 1.0).animate(
      CurvedAnimation(parent: _controller, curve: Curves.elasticOut),
    );
    _controller.forward();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    double subtotal = widget.selectedPlans.fold(0, (sum, item) => sum + item.basePremium);
    double discountPercentage = widget.selectedPlans.length * 5.0;
    double discountAmount = (subtotal * discountPercentage) / 100;
    double total = subtotal - discountAmount;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Review Your Bundle'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: ScaleTransition(
          scale: _scaleAnimation,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              buildPolicyHolderCard(),
              const SizedBox(height: 24),
              Text('Selected Plans (${widget.selectedPlans.length})',
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 16),
              ...widget.selectedPlans.map((plan) => buildPlanReviewItem(plan)),
              const SizedBox(height: 24),
              buildPricingSummary(subtotal, discountAmount, total),
              const SizedBox(height: 32),
              buildConfirmButton(context),
            ],
          ),
        ),
      ),
    );
  }

  Widget buildPolicyHolderCard() {
    return Card(
      color: Colors.white,
      elevation: 3,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Row(
          children: [
            Hero(
              tag: 'profile',
              child: CircleAvatar(
                radius: 30,
                backgroundImage: const NetworkImage('https://randomuser.me/api/portraits/men/11.jpg'),
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Policy Holder', style: TextStyle(color: Colors.grey)),
                  const SizedBox(height: 4),
                  const Text('Michael Johnson', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Icon(Icons.email, size: 16, color: Colors.grey.shade600),
                      const SizedBox(width: 4),
                      Text('m.johnson@example.com', style: TextStyle(color: Colors.grey.shade600)),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Icon(Icons.phone, size: 16, color: Colors.grey.shade600),
                      const SizedBox(width: 4),
                      Text('(555) 123-4567', style: TextStyle(color: Colors.grey.shade600)),
                    ],
                  ),
                ],
              ),
            )
          ],
        ),
      ),
    );
  }

  Widget buildPlanReviewItem(InsurancePlan plan) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      elevation: 1,
      color: Colors.white,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: ListTile(
        leading: FaIcon(plan.icon, color: Colors.indigo.shade700, size: 28),
        title: Text(plan.name, style: const TextStyle(fontWeight: FontWeight.w600)),
        subtitle: Text('\$${plan.basePremium.toStringAsFixed(2)}/month',
            style: TextStyle(color: Colors.grey.shade600)),
        trailing: const Icon(Icons.chevron_right),
        onTap: () => _showPlanDetails(context, plan),
      ),
    );
  }

  Widget buildPricingSummary(double subtotal, double discount, double total) {
    return Card(
      elevation: 3,
      color: Colors.white,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            buildPricingRow('Subtotal', '\$${subtotal.toStringAsFixed(2)}'),
            const SizedBox(height: 12),
            buildPricingRow('Bundle Discount', '- \$${discount.toStringAsFixed(2)}',
                color: Colors.green.shade700),
            const Divider(height: 24, thickness: 1),
            buildPricingRow('Total Monthly Premium', '\$${total.toStringAsFixed(2)}', isTotal: true),
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: Colors.green.shade50,
                borderRadius: BorderRadius.circular(8),
              ),
              child: Row(
                children: [
                  Icon(Icons.info, color: Colors.green.shade700),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'You\'re saving ${(discount / subtotal * 100).toStringAsFixed(1)}% with this bundle!',
                      style: TextStyle(color: Colors.green.shade700),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildPricingRow(String label, String value, {Color? color, bool isTotal = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: isTotal ? 18 : 16,
            fontWeight: isTotal ? FontWeight.bold : FontWeight.normal,
            color: color ?? Colors.black87,
          ),
        ),
        Text(
          value,
          style: TextStyle(
            fontSize: isTotal ? 18 : 16,
            fontWeight: isTotal ? FontWeight.bold : FontWeight.w500,
            color: color ?? Colors.black87,
          ),
        ),
      ],
    );
  }

  Widget buildConfirmButton(BuildContext context) {
    return SizedBox(
      width: double.infinity,
      child: ElevatedButton.icon(
        icon: const Icon(Icons.lock_outline),
        label: const Text('Proceed to Secure Payment'),
        onPressed: () {
          Navigator.push(
            context,
            PageRouteBuilder(
              pageBuilder: (context, animation, secondaryAnimation) => PaymentScreen(selectedPlans: widget.selectedPlans),
              transitionsBuilder: (context, animation, secondaryAnimation, child) {
                return SlideTransition(
                  position: Tween<Offset>(
                    begin: const Offset(0.0, 1.0),
                    end: Offset.zero,
                  ).animate(CurvedAnimation(
                    parent: animation,
                    curve: Curves.easeInOut,
                  )),
                  child: child,
                );
              },
              transitionDuration: const Duration(milliseconds: 500),
            ),
          );
        },
        style: ElevatedButton.styleFrom(
          padding: const EdgeInsets.symmetric(vertical: 16),
          backgroundColor: Colors.green.shade600,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white),
        ),
      ),
    );
  }

  void _showPlanDetails(BuildContext context, InsurancePlan plan) {
    showDialog(
      context: context,
      builder: (context) => Dialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  FaIcon(plan.icon, color: Theme.of(context).primaryColor, size: 28),
                  const SizedBox(width: 12),
                  Text(plan.name, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                ],
              ),
              const SizedBox(height: 16),
              Text(plan.description, style: TextStyle(color: Colors.grey.shade700)),
              const SizedBox(height: 16),
              const Text('Key Benefits:', style: TextStyle(fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              ...plan.benefits.map((benefit) => Padding(
                padding: const EdgeInsets.only(bottom: 4.0),
                child: Row(
                  children: [
                    Icon(Icons.check, size: 16, color: Colors.green.shade500),
                    const SizedBox(width: 8),
                    Expanded(child: Text(benefit)),
                  ],
                ),
              )),
              const SizedBox(height: 24),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () => Navigator.pop(context),
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    backgroundColor: Theme.of(context).primaryColor,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                  child: const Text('Close'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// SCREEN 3: Payment Screen
class PaymentScreen extends StatefulWidget {
  final List<InsurancePlan> selectedPlans;

  const PaymentScreen({super.key, required this.selectedPlans});

  @override
  State<PaymentScreen> createState() => PaymentScreenState();
}

class PaymentScreenState extends State<PaymentScreen> with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _fadeAnimation;
  final _formKey = GlobalKey<FormState>();
  final _cardNumberController = TextEditingController();
  final _expiryController = TextEditingController();
  final _cvvController = TextEditingController();
  final _nameController = TextEditingController();
  bool _saveCard = true;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );
    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _controller, curve: Curves.easeInOut),
    );
    _controller.forward();
  }

  @override
  void dispose() {
    _controller.dispose();
    _cardNumberController.dispose();
    _expiryController.dispose();
    _cvvController.dispose();
    _nameController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    double subtotal = widget.selectedPlans.fold(0, (sum, item) => sum + item.basePremium);
    double discountPercentage = widget.selectedPlans.length * 5.0;
    double discountAmount = (subtotal * discountPercentage) / 100;
    double total = subtotal - discountAmount;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Secure Payment'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                buildPaymentSummary(total),
                const SizedBox(height: 24),
                buildPaymentMethodSelector(),
                const SizedBox(height: 24),
                buildCardForm(),
                const SizedBox(height: 24),
                buildBillingAddress(),
                const SizedBox(height: 32),
                buildPayButton(total),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget buildPaymentSummary(double total) {
    return Card(
      elevation: 3,
      color: Colors.white,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Payment Summary', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('Total Monthly Premium', style: TextStyle(color: Colors.grey.shade700)),
                Text('\$${total.toStringAsFixed(2)}', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              ],
            ),
            const SizedBox(height: 8),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('Next Payment Date', style: TextStyle(color: Colors.grey.shade700)),
                Text('Jun 15, 2023', style: TextStyle(color: Colors.grey.shade700)),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget buildPaymentMethodSelector() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('Payment Method', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        Card(
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: ListTile(
            leading: FaIcon(FontAwesomeIcons.creditCard, color: Colors.indigo.shade700),
            title: const Text('Credit/Debit Card'),
            trailing: const Icon(Icons.check_circle, color: Colors.green),
            onTap: () {},
          ),
        ),
        const SizedBox(height: 8),
        Card(
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: ListTile(
            leading: FaIcon(FontAwesomeIcons.paypal, color: Colors.blue.shade700),
            title: const Text('PayPal'),
            onTap: () {},
          ),
        ),
      ],
    );
  }

  Widget buildCardForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('Card Information', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        TextFormField(
          controller: _cardNumberController,
          decoration: InputDecoration(
            labelText: 'Card Number',
            hintText: '1234 5678 9012 3456',
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
          ),
          keyboardType: TextInputType.number,
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please enter card number';
            }
            if (value.length < 16) {
              return 'Card number is too short';
            }
            return null;
          },
        ),
        const SizedBox(height: 16),
        Row(
          children: [
            Expanded(
              child: TextFormField(
                controller: _expiryController,
                decoration: InputDecoration(
                  labelText: 'Expiry Date',
                  hintText: 'MM/YY',
                  border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                ),
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Required';
                  }
                  return null;
                },
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: TextFormField(
                controller: _cvvController,
                decoration: InputDecoration(
                  labelText: 'CVV',
                  hintText: '123',
                  border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                ),
                keyboardType: TextInputType.number,
                obscureText: true,
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Required';
                  }
                  if (value.length < 3) {
                    return 'Invalid CVV';
                  }
                  return null;
                },
              ),
            ),
          ],
        ),
        const SizedBox(height: 16),
        TextFormField(
          controller: _nameController,
          decoration: InputDecoration(
            labelText: 'Cardholder Name',
            hintText: 'John Doe',
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
          ),
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please enter cardholder name';
            }
            return null;
          },
        ),
        const SizedBox(height: 16),
        CheckboxListTile(
          value: _saveCard,
          onChanged: (value) {
            setState(() {
              _saveCard = value ?? true;
            });
          },
          title: const Text('Save card for future payments'),
          controlAffinity: ListTileControlAffinity.leading,
          contentPadding: EdgeInsets.zero,
        ),
      ],
    );
  }

  Widget buildBillingAddress() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('Billing Address', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        Card(
          elevation: 2,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Same as policy holder address', style: TextStyle(fontWeight: FontWeight.w500)),
                const SizedBox(height: 8),
                Text('123 Main Street, Apt 4B', style: TextStyle(color: Colors.grey.shade700)),
                Text('New York, NY 10001', style: TextStyle(color: Colors.grey.shade700)),
                Text('United States', style: TextStyle(color: Colors.grey.shade700)),
                const SizedBox(height: 12),
                TextButton(
                  onPressed: () {},
                  child: const Text('Change Address'),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget buildPayButton(double total) {
    return SizedBox(
      width: double.infinity,
      child: ElevatedButton(
        onPressed: () {
          if (_formKey.currentState!.validate()) {
            Navigator.push(
              context,
              PageRouteBuilder(
                pageBuilder: (context, animation, secondaryAnimation) => PaymentSuccessScreen(total: total),
                transitionsBuilder: (context, animation, secondaryAnimation, child) {
                  return FadeTransition(opacity: animation, child: child);
                },
                transitionDuration: const Duration(milliseconds: 500),
              ),
            );
          }
        },
        style: ElevatedButton.styleFrom(
          padding: const EdgeInsets.symmetric(vertical: 16),
          backgroundColor: Colors.green.shade600,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white),
        ),
        child: Text('Pay \$${total.toStringAsFixed(2)}'),
      ),
    );
  }
}

// SCREEN 4: Payment Success Screen
class PaymentSuccessScreen extends StatefulWidget {
  final double total;

  const PaymentSuccessScreen({super.key, required this.total});

  @override
  State<PaymentSuccessScreen> createState() => PaymentSuccessScreenState();
}

class PaymentSuccessScreenState extends State<PaymentSuccessScreen> with TickerProviderStateMixin {
  late AnimationController _scaleController;
  late AnimationController _fadeController;
  late Animation<double> _scaleAnimation;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _scaleController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );

    _scaleAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _scaleController, curve: Curves.elasticOut),
    );

    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: Curves.easeIn),
    );

    _scaleController.forward();
    _fadeController.forward();
  }

  @override
  void dispose() {
    _scaleController.dispose();
    _fadeController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: Center(
          child: Padding(
            padding: const EdgeInsets.all(24.0),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                ScaleTransition(
                  scale: _scaleAnimation,
                  child: Container(
                    width: 120,
                    height: 120,
                    decoration: BoxDecoration(
                      color: Colors.green.shade100,
                      shape: BoxShape.circle,
                    ),
                    child: Icon(
                      Icons.check,
                      color: Colors.green.shade600,
                      size: 60,
                    ),
                  ),
                ),
                const SizedBox(height: 24),
                Text(
                  'Payment Successful!',
                  style: TextStyle(
                    fontSize: 28,
                    fontWeight: FontWeight.bold,
                    color: Colors.green.shade700,
                  ),
                ),
                const SizedBox(height: 16),
                Text(
                  'Your payment of \$${widget.total.toStringAsFixed(2)} has been processed successfully.',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 18,
                    color: Colors.grey.shade700,
                  ),
                ),
                const SizedBox(height: 32),
                Card(
                  elevation: 3,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                  child: Padding(
                    padding: const EdgeInsets.all(20.0),
                    child: Column(
                      children: [
                        Row(
                          children: [
                            Icon(Icons.receipt_long, color: Colors.indigo.shade700),
                            const SizedBox(width: 12),
                            const Text('Transaction Details', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                          ],
                        ),
                        const SizedBox(height: 16),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text('Transaction ID:', style: TextStyle(color: Colors.grey.shade700)),
                            Text('TXN123456789', style: TextStyle(fontWeight: FontWeight.w500)),
                          ],
                        ),
                        const SizedBox(height: 8),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text('Payment Date:', style: TextStyle(color: Colors.grey.shade700)),
                            Text('May 15, 2023', style: TextStyle(fontWeight: FontWeight.w500)),
                          ],
                        ),
                        const SizedBox(height: 8),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text('Amount:', style: TextStyle(color: Colors.grey.shade700)),
                            Text('\$${widget.total.toStringAsFixed(2)}', style: TextStyle(fontWeight: FontWeight.bold)),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 32),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () {
                      Navigator.pushAndRemoveUntil(
                        context,
                        MaterialPageRoute(builder: (context) => const BundlePlanScreen()),
                            (route) => false,
                      );
                    },
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      backgroundColor: Colors.indigo.shade600,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    child: const Text(
                      'Back to Dashboard',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}