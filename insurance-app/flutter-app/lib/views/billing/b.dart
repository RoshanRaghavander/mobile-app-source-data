import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';

// --- Main App Entry Point ---
void main() {
  runApp(const InsuranceApp());
}

class InsuranceApp extends StatelessWidget {
  const InsuranceApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Insurance App UI',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        primarySwatch: Colors.blue,
        scaffoldBackgroundColor: const Color(0xFFF5F7FA),
        textTheme: GoogleFonts.poppinsTextTheme(Theme.of(context).textTheme),
      ),
      home: BillingModuleScreen(),
    );
  }
}

// --- Data Models ---
enum PaymentStatus { paid, pending, overdue }

class BillingInfo {
  final String id;
  final String policyHolderName;
  final String policyHolderImageUrl;
  final String policyType;
  final String invoiceNumber;
  final DateTime paymentDate;
  final double amount;
  final PaymentStatus status;
  final String paymentMethod;
  final String receiptUrl;
  final String policyNumber;
  final DateTime coverageStart;
  final DateTime coverageEnd;
  final String description;
  final String paymentFrequency;
  final String insuranceProvider;
  final List<String> coveredItems;

  BillingInfo({
    required this.id,
    required this.policyHolderName,
    required this.policyHolderImageUrl,
    required this.policyType,
    required this.invoiceNumber,
    required this.paymentDate,
    required this.amount,
    required this.status,
    required this.paymentMethod,
    required this.receiptUrl,
    required this.policyNumber,
    required this.coverageStart,
    required this.coverageEnd,
    required this.description,
    required this.paymentFrequency,
    required this.insuranceProvider,
    required this.coveredItems,
  });
}

// --- Enum to manage which view is visible ---
enum BillingView { list, detail }

// --- The All-in-One Screen Class ---
class BillingModuleScreen extends StatefulWidget {
  const BillingModuleScreen({super.key});

  @override
  State<BillingModuleScreen> createState() => BillingModuleScreenState();
}

class BillingModuleScreenState extends State<BillingModuleScreen> with TickerProviderStateMixin {
  // --- STATE MANAGEMENT ---
  BillingView _currentView = BillingView.list;
  BillingInfo? _selectedBillingInfo;
  late AnimationController _fadeController;
  late AnimationController _scaleController;
  late Animation<double> _fadeAnimation;
  late Animation<double> _scaleAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );

    _scaleController = AnimationController(
      duration: const Duration(milliseconds: 1000),
      vsync: this,
    );

    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: Curves.easeInOut),
    );

    _scaleAnimation = Tween<double>(begin: 0.8, end: 1.0).animate(
      CurvedAnimation(parent: _scaleController, curve: Curves.elasticOut),
    );

    _fadeController.forward();
    _scaleController.forward();
  }

  @override
  void dispose() {
    _fadeController.dispose();
    _scaleController.dispose();
    super.dispose();
  }

  // --- DUMMY DATA ---
  final List<BillingInfo> billingHistory = [
    BillingInfo(
        id: '1',
        policyHolderName: 'Johnathan Doe',
        policyHolderImageUrl: 'https://randomuser.me/api/portraits/men/11.jpg',
        policyType: 'Comprehensive Car Insurance',
        invoiceNumber: 'INV-2023-001',
        paymentDate: DateTime(2023, 10, 25),
        amount: 350.75,
        status: PaymentStatus.paid,
        paymentMethod: 'Credit Card (**** 4242)',
        receiptUrl: 'https://example.com/receipt/1',
        policyNumber: 'POL-CA-2023-12345',
        coverageStart: DateTime(2023, 1, 1),
        coverageEnd: DateTime(2023, 12, 31),
        description: 'Full coverage for your vehicle including collision, liability, and comprehensive protection.',
        paymentFrequency: 'Monthly',
        insuranceProvider: 'SecureDrive Insurance',
        coveredItems: ['Collision Damage', 'Liability Protection', 'Theft Coverage', 'Natural Disasters']),
    BillingInfo(
        id: '2',
        policyHolderName: 'Jane Smith',
        policyHolderImageUrl: 'https://randomuser.me/api/portraits/women/22.jpg',
        policyType: 'Family Health Plan',
        invoiceNumber: 'INV-2023-002',
        paymentDate: DateTime(2023, 11, 15),
        amount: 720.50,
        status: PaymentStatus.pending,
        paymentMethod: 'Bank Transfer',
        receiptUrl: 'https://example.com/receipt/2',
        policyNumber: 'POL-HL-2023-67890',
        coverageStart: DateTime(2023, 6, 1),
        coverageEnd: DateTime(2024, 5, 31),
        description: 'Comprehensive health coverage for your entire family including doctor visits, hospital stays, and prescription medications.',
        paymentFrequency: 'Quarterly',
        insuranceProvider: 'HealthGuard Insurance',
        coveredItems: ['Doctor Visits', 'Hospital Stays', 'Prescription Drugs', 'Dental Coverage', 'Vision Care']),
    BillingInfo(
        id: '3',
        policyHolderName: 'Michael Johnson',
        policyHolderImageUrl: 'https://randomuser.me/api/portraits/men/33.jpg',
        policyType: 'Home & Content Insurance',
        invoiceNumber: 'INV-2023-003',
        paymentDate: DateTime(2023, 9, 1),
        amount: 450.00,
        status: PaymentStatus.overdue,
        paymentMethod: 'Credit Card (**** 5890)',
        receiptUrl: 'https://example.com/receipt/3',
        policyNumber: 'POL-HM-2023-24680',
        coverageStart: DateTime(2023, 3, 1),
        coverageEnd: DateTime(2024, 2, 29),
        description: 'Complete protection for your home and belongings against damage, theft, and natural disasters.',
        paymentFrequency: 'Monthly',
        insuranceProvider: 'HomeSafe Insurance',
        coveredItems: ['Structure Coverage', 'Personal Property', 'Liability Protection', 'Additional Living Expenses']),
    BillingInfo(
        id: '4',
        policyHolderName: 'Emily Davis',
        policyHolderImageUrl: 'https://randomuser.me/api/portraits/women/44.jpg',
        policyType: 'Travel Insurance - Europe',
        invoiceNumber: 'INV-2023-004',
        paymentDate: DateTime(2023, 8, 20),
        amount: 120.00,
        status: PaymentStatus.paid,
        paymentMethod: 'PayPal',
        receiptUrl: 'https://example.com/receipt/4',
        policyNumber: 'POL-TR-2023-13579',
        coverageStart: DateTime(2023, 7, 15),
        coverageEnd: DateTime(2023, 8, 15),
        description: 'Comprehensive travel coverage for your European vacation including trip cancellation, medical emergencies, and lost luggage.',
        paymentFrequency: 'One-time',
        insuranceProvider: 'TravelSafe Insurance',
        coveredItems: ['Trip Cancellation', 'Medical Emergencies', 'Lost Luggage', 'Flight Delay', 'Rental Car Damage']),
  ];

  // --- HELPER FUNCTIONS ---
  int alphaFromOpacity(double opacity) => (opacity * 255).round();

  Color _getStatusColor(PaymentStatus status) {
    switch (status) {
      case PaymentStatus.paid:
        return Colors.green.shade700;
      case PaymentStatus.pending:
        return Colors.orange.shade800;
      case PaymentStatus.overdue:
        return Colors.red.shade800;
    }
  }

  IconData _getStatusIcon(PaymentStatus status) {
    switch (status) {
      case PaymentStatus.paid:
        return FontAwesomeIcons.solidCircleCheck;
      case PaymentStatus.pending:
        return FontAwesomeIcons.solidClock;
      case PaymentStatus.overdue:
        return FontAwesomeIcons.solidCircleXmark;
    }
  }

  // --- NAVIGATION LOGIC ---
  void _showListView() {
    setState(() {
      _currentView = BillingView.list;
      _selectedBillingInfo = null;
    });
  }

  void _showDetailView(BillingInfo info) {
    setState(() {
      _currentView = BillingView.detail;
      _selectedBillingInfo = info;
    });
  }

  // --- MAIN BUILD METHOD ---
  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: _currentView != BillingView.detail,
      onPopInvokedWithResult: (didPop, result) {
        if (!didPop && _currentView == BillingView.detail) {
          _showListView();
        }
      },
      child: Scaffold(
        body: AnimatedSwitcher(
          duration: const Duration(milliseconds: 300),
          child: _currentView == BillingView.list
              ? _buildListView()
              : _buildDetailView(),
        ),
      ),
    );
  }

  // --- UI BUILDER: LIST VIEW ---
  Widget _buildListView() {
    return Scaffold(
      key: const ValueKey('ListView'),
      appBar: AppBar(
        title: const Text('Invoice & Billing History'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const Icon(Icons.filter_list),
            onPressed: () {
              _showFilterDialog();
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: Column(
          children: [
            _buildSummaryCard(),
            const SizedBox(height: 1),
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.symmetric(horizontal: 16),
                itemCount: billingHistory.length,
                itemBuilder: (context, index) {
                  final item = billingHistory[index];
                  return AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    curve: Curves.easeInOut,
                    child: _buildBillingItemCard(item),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSummaryCard() {
    int paidCount = billingHistory.where((b) => b.status == PaymentStatus.paid).length;
    int pendingCount = billingHistory.where((b) => b.status == PaymentStatus.pending).length;
    int overdueCount = billingHistory.where((b) => b.status == PaymentStatus.overdue).length;
    double totalAmount = billingHistory.fold(0, (sum, item) => sum + item.amount);

    return Container(
      margin: const EdgeInsets.all(16.0),
      padding: const EdgeInsets.all(20.0),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [Colors.blue.shade300, Colors.purple.shade300],
        ),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          const Text(
            'Billing Summary',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: Colors.white,
            ),
          ),
          const SizedBox(height: 9),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _buildSummaryStat('Paid', paidCount, Colors.green),
              _buildSummaryStat('Pending', pendingCount, Colors.orange),
              _buildSummaryStat('Overdue', overdueCount, Colors.red),
            ],
          ),
          const SizedBox(height: 8),
          Divider(color: Colors.white.withValues(alpha: 0.3)),
          const SizedBox(height: 8),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Total Amount',
                style: TextStyle(
                  fontSize: 16,
                  color: Colors.white,
                ),
              ),
              Text(
                '\$${totalAmount.toStringAsFixed(2)}',
                style: const TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                  color: Colors.white,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildSummaryStat(String label, int count, Color color) {
    return Column(
      children: [
        Text(
          count.toString(),
          style: const TextStyle(
            fontSize: 24,
            fontWeight: FontWeight.bold,
            color: Colors.white,
          ),
        ),
        Text(
          label,
          style: TextStyle(
            fontSize: 14,
            color: Colors.white.withValues(alpha: 0.8),
          ),
        ),
      ],
    );
  }

  Widget _buildBillingItemCard(BillingInfo item) {
    final statusColor = _getStatusColor(item.status);

    return Card(
      elevation: 4.0,
      color: Colors.white,
      margin: const EdgeInsets.only(bottom: 11.0),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.0)),
      shadowColor: Colors.black.withValues(alpha: 0.1),
      child: InkWell(
        borderRadius: BorderRadius.circular(12.0),
        onTap: () => _showDetailView(item),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  CircleAvatar(
                    radius: 28,
                    backgroundImage: NetworkImage(item.policyHolderImageUrl),
                  ),
                  const SizedBox(width: 16.0),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(item.policyHolderName,
                            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                        const SizedBox(height: 4.0),
                        Text(item.policyType,
                            style: TextStyle(color: Colors.grey.shade600, fontSize: 14),
                            overflow: TextOverflow.ellipsis),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8.0),
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                    decoration: BoxDecoration(
                      color: statusColor.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(6.0),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Icon(_getStatusIcon(item.status), color: statusColor, size: 12),
                        const SizedBox(width: 6),
                        Text(item.status.name,
                            style: TextStyle(color: statusColor, fontWeight: FontWeight.w600, fontSize: 12)),
                      ],
                    ),
                  ),
                  const Spacer(),
                  Text('\$${item.amount.toStringAsFixed(2)}',
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 17, color: Color(0xFF0D47A1))),
                ],
              ),
              const SizedBox(height: 8.0),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(DateFormat.yMMMd().format(item.paymentDate),
                      style: TextStyle(color: Colors.grey.shade600, fontSize: 12)),
                  Text(item.paymentFrequency,
                      style: TextStyle(color: Colors.grey.shade600, fontSize: 12)),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  // --- UI BUILDER: DETAIL VIEW ---
  Widget _buildDetailView() {
    if (_selectedBillingInfo == null) {
      return const Center(child: Text("Error: No item selected."));
    }
    final item = _selectedBillingInfo!;

    return Scaffold(
      key: const ValueKey('DetailView'),
      appBar: AppBar(
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: _showListView,
        ),
        title: const Text('Invoice Details'),
        backgroundColor: const Color(0xFFF5F7FA),
        elevation: 0,
        foregroundColor: Colors.black,
        iconTheme: const IconThemeData(color: Colors.black),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.symmetric(horizontal: 14.0, vertical: 10.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              _buildHeaderCard(item),
              const SizedBox(height: 11),
              _buildSummaryCardDetail(item),
              const SizedBox(height: 11),
              _buildCoverageCard(item),
              const SizedBox(height: 11),
              _buildDownloadButton(),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildHeaderCard(BillingInfo item) {
    return Card(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      elevation: 0,
      color: Colors.white,
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            CircleAvatar(radius: 40, backgroundImage: NetworkImage(item.policyHolderImageUrl)),
            const SizedBox(height: 16),
            Text(item.policyHolderName,
                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 22),
                textAlign: TextAlign.center),
            const SizedBox(height: 6),
            Text(item.policyType,
                style: TextStyle(fontSize: 16, color: Colors.grey.shade600),
                textAlign: TextAlign.center),
            const SizedBox(height: 12),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
              decoration: BoxDecoration(
                color: _getStatusColor(item.status).withValues(alpha: 0.15),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(_getStatusIcon(item.status), color: _getStatusColor(item.status), size: 14),
                  const SizedBox(width: 8),
                  Text(
                    item.status.name,
                    style: TextStyle(color: _getStatusColor(item.status), fontWeight: FontWeight.bold),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSummaryCardDetail(BillingInfo item) {
    return Card(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      elevation: 0,
      color: Colors.white,
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Payment Summary', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            const Divider(),
            _buildDetailRow(icon: FontAwesomeIcons.hashtag, label: 'Invoice Number', value: item.invoiceNumber),
            _buildDetailRow(icon: FontAwesomeIcons.solidCalendarDays, label: 'Payment Date', value: DateFormat.yMMMMd().format(item.paymentDate)),
            _buildDetailRow(icon: FontAwesomeIcons.creditCard, label: 'Payment Method', value: item.paymentMethod),
            _buildDetailRow(icon: FontAwesomeIcons.solidCircleCheck, label: 'Status', value: item.status.name, valueColor: _getStatusColor(item.status)),
            _buildDetailRow(icon: FontAwesomeIcons.repeat, label: 'Payment Frequency', value: item.paymentFrequency),
            _buildDetailRow(icon: FontAwesomeIcons.building, label: 'Insurance Provider', value: item.insuranceProvider),
            const Divider(height: 32),
            _buildDetailRow(icon: FontAwesomeIcons.dollarSign, label: 'Amount Paid', value: '\$${item.amount.toStringAsFixed(2)}', isTotal: true),
          ],
        ),
      ),
    );
  }

  Widget _buildCoverageCard(BillingInfo item) {
    return Card(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      elevation: 0,
      color: Colors.white,
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Coverage Details', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            _buildDetailRow(icon: FontAwesomeIcons.hashtag, label: 'Policy Number', value: item.policyNumber),
            _buildDetailRow(icon: FontAwesomeIcons.solidCalendarDays, label: 'Coverage Start', value: DateFormat.yMMMMd().format(item.coverageStart)),
            _buildDetailRow(icon: FontAwesomeIcons.solidCalendarCheck, label: 'Coverage End', value: DateFormat.yMMMMd().format(item.coverageEnd)),
            const SizedBox(height: 16),
            const Text('Description', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
            const SizedBox(height: 8),
            Text(item.description, style: TextStyle(fontSize: 14, color: Colors.grey.shade700)),
            const SizedBox(height: 16),
            const Text('Covered Items', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
            const SizedBox(height: 8),
            ...item.coveredItems.map((item) => Padding(
              padding: const EdgeInsets.only(bottom: 4.0),
              child: Row(
                children: [
                  const Icon(Icons.check_circle, color: Colors.green, size: 16),
                  const SizedBox(width: 8),
                  Text(item, style: TextStyle(fontSize: 14, color: Colors.grey.shade700)),
                ],
              ),
            )),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow({required IconData icon, required String label, required String value, Color? valueColor, bool isTotal = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        child: Row(
          children: [
            FaIcon(icon, size: 16, color: Colors.grey.shade500),
            const SizedBox(width: 16),
            Text(label, style: TextStyle(fontSize: 15, color: Colors.grey.shade700)),
            Text(value, style: TextStyle(fontSize: isTotal ? 20 : 16, fontWeight: isTotal ? FontWeight.bold : FontWeight.w500, color: valueColor ?? Colors.black87)),
          ],
        ),
      ),
    );
  }

  Widget _buildDownloadButton() {
    return ElevatedButton.icon(
      icon: const FaIcon(FontAwesomeIcons.download, size: 20),
      label: const Text('DOWNLOAD RECEIPT'),
      onPressed: () {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Downloading receipt... (demo)'),
            backgroundColor: Color(0xFF0D47A1),
          ),
        );
      },
      style: ElevatedButton.styleFrom(
        backgroundColor: const Color(0xFF1565C0),
        padding: const EdgeInsets.symmetric(vertical: 16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
      ),
    );
  }

  void _showFilterDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Filter Invoices'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              _buildFilterOption('All', true),
              _buildFilterOption('Paid', false),
              _buildFilterOption('Pending', false),
              _buildFilterOption('Overdue', false),
            ],
          ),
          actions: <Widget>[
            TextButton(
              child: const Text('Cancel'),
              onPressed: () {
                Navigator.of(context).pop();
              },
            ),
            TextButton(
              child: const Text('Apply'),
              onPressed: () {
                Navigator.of(context).pop();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Filter applied')),
                );
              },
            ),
          ],
        );
      },
    );
  }

  Widget _buildFilterOption(String title, bool isSelected) {
    return Container(
      margin: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        children: [
          Radio(
            value: isSelected,
            groupValue: true,
            onChanged: (value) {},
          ),
          Text(title),
        ],
      ),
    );
  }
}