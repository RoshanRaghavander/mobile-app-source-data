import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:fl_chart/fl_chart.dart';

// --- MAIN APP ENTRY POINT ---
void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Insurance App',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        primarySwatch: Colors.deepPurple,
        scaffoldBackgroundColor: Colors.grey[100],
        textTheme: GoogleFonts.poppinsTextTheme(Theme.of(context).textTheme),
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF4A4E69)),
        useMaterial3: true,
      ),
      home: const Appointments(),
    );
  }
}

// --- DATA MODELS ---
// Model for Insurance Plans
class InsurancePlan {
  final String companyName;
  final String planName;
  final String logoUrl;
  final String premium;
  final String coverage;
  final String cashlessHospitals;
  final double rating;
  final List<String> features;
  final String description;

  InsurancePlan({
    required this.companyName,
    required this.planName,
    required this.logoUrl,
    required this.premium,
    required this.coverage,
    required this.cashlessHospitals,
    required this.rating,
    required this.features,
    required this.description,
  });
}

// Model for Insurance Advisors
class InsuranceAdvisor {
  final String name;
  final String specialization;
  final String imageUrl;
  final double rating;
  final int experience;
  final int clients;
  final String about;
  final List<String> expertise;

  InsuranceAdvisor({
    required this.name,
    required this.specialization,
    required this.imageUrl,
    required this.rating,
    required this.experience,
    required this.clients,
    required this.about,
    required this.expertise,
  });
}

// Model for Appointments
class Appointment {
  final String id;
  final String advisorName;
  final String advisorImage;
  final DateTime date;
  final String time;
  final String status;
  final String type;

  Appointment({
    required this.id,
    required this.advisorName,
    required this.advisorImage,
    required this.date,
    required this.time,
    required this.status,
    required this.type,
  });
}

// Model for Claims
class Claim {
  final String id;
  final String title;
  final String insuranceType;
  final DateTime date;
  final String amount;
  final String status;

  Claim({
    required this.id,
    required this.title,
    required this.insuranceType,
    required this.date,
    required this.amount,
    required this.status,
  });
}

// Model for Policies
class Policy {
  final String id;
  final String name;
  final String type;
  final String premium;
  final DateTime startDate;
  final DateTime endDate;
  final String coverage;
  final String status;

  Policy({
    required this.id,
    required this.name,
    required this.type,
    required this.premium,
    required this.startDate,
    required this.endDate,
    required this.coverage,
    required this.status,
  });
}

// --- HELPER FUNCTION ---
/// Converts a double opacity (0.0 - 1.0) to an int alpha value (0 - 255).
int alphaFromOpacity(double opacity) {
  final clampedOpacity = opacity.clamp(0.0, 1.0);
  return (clampedOpacity * 255).round();
}

// --- ENUM FOR VIEW MANAGEMENT ---
// This enum helps manage which "screen" is currently visible.
enum AppView {
  mainMenu,
  comparison,
  booking,
  quote,
  advisorDetails,
  planDetails,
  appointments,
  claims,
  policies,
  profile,
  claimDetails,
  policyDetails
}

// --- SINGLE CLASS FOR ALL SCREENS ---
class Appointments extends StatefulWidget {
  const Appointments({super.key});

  @override
  State<Appointments> createState() => AppointmentsState();
}

class AppointmentsState extends State<Appointments> {
  // --- STATE MANAGEMENT ---
  // Controls which view is currently displayed
  AppView _currentView = AppView.mainMenu;

  // State specific to the Quote screen
  String? _selectedInsuranceType = 'Health Insurance';
  final _ageController = TextEditingController();
  double _coverageAmount = 500000;
  String? _estimatedPremium;

  // Selected advisor for details view
  InsuranceAdvisor? _selectedAdvisor;

  // Selected plan for details view
  InsurancePlan? _selectedPlan;

  // Selected claim for details view
  Claim? _selectedClaim;

  // Selected policy for details view
  Policy? _selectedPolicy;

  final List<String> _insuranceTypes = ['Health Insurance', 'Car Insurance', 'Life Insurance', 'Home Insurance'];

  // Dummy data
  final List<InsurancePlan> _dummyPlans = [
    InsurancePlan(
      companyName: 'SecureLife',
      planName: 'Health Guardian Plus',
      logoUrl: 'https://picsum.photos/seed/logo1/100/100',
      premium: '₹1,250/month',
      coverage: '₹10 Lakhs',
      cashlessHospitals: '7500+',
      rating: 4.7,
      features: ['Cashless Hospitalization', 'Annual Health Check-up', 'Ambulance Coverage', 'Maternity Benefits'],
      description: 'Comprehensive health insurance plan with extensive coverage for individuals and families. Includes cashless hospitalization at over 7500+ network hospitals across the country.',
    ),
    InsurancePlan(
      companyName: 'Future General',
      planName: 'Total Protect',
      logoUrl: 'https://picsum.photos/seed/logo2/100/100',
      premium: '₹980/month',
      coverage: '₹5 Lakhs',
      cashlessHospitals: '5000+',
      rating: 4.5,
      features: ['Basic Health Coverage', 'Doctor Consultation', 'Diagnostic Tests', 'Pharmacy Coverage'],
      description: 'Affordable health insurance plan providing essential coverage for medical emergencies and routine healthcare needs.',
    ),
    InsurancePlan(
      companyName: 'Max Bupa',
      planName: 'Family First Gold',
      logoUrl: 'https://picsum.photos/seed/logo3/100/100',
      premium: '₹1,800/month',
      coverage: '₹20 Lakhs',
      cashlessHospitals: '9000+',
      rating: 4.9,
      features: ['Family Coverage', 'International Coverage', 'No Claim Bonus', 'Restoration Benefit'],
      description: 'Premium family health insurance plan with extensive coverage for the entire family including international treatment options.',
    ),
    InsurancePlan(
      companyName: 'ICICI Lombard',
      planName: 'Car Secure',
      logoUrl: 'https://picsum.photos/seed/logo4/100/100',
      premium: '₹7,500/year',
      coverage: '₹15 Lakhs',
      cashlessHospitals: 'N/A',
      rating: 4.6,
      features: ['Own Damage Cover', 'Third Party Liability', 'Personal Accident Cover', 'Roadside Assistance'],
      description: 'Comprehensive car insurance policy providing complete protection for your vehicle against damages, theft, and natural calamities.',
    ),
    InsurancePlan(
      companyName: 'HDFC Life',
      planName: 'Term Assurance',
      logoUrl: 'https://picsum.photos/seed/logo5/100/100',
      premium: '₹5,000/year',
      coverage: '₹50 Lakhs',
      cashlessHospitals: 'N/A',
      rating: 4.8,
      features: ['Life Coverage', 'Critical Illness Cover', 'Accidental Death Benefit', 'Tax Benefits'],
      description: 'Pure term life insurance plan offering high coverage at affordable premiums to secure your family\'s financial future.',
    ),
    InsurancePlan(
      companyName: 'SBI General',
      planName: 'Home Shield',
      logoUrl: 'https://picsum.photos/seed/logo6/100/100',
      premium: '₹3,500/year',
      coverage: '₹40 Lakhs',
      cashlessHospitals: 'N/A',
      rating: 4.4,
      features: ['Structure Coverage', 'Content Coverage', 'Natural Calamities', 'Burglary & Theft'],
      description: 'Comprehensive home insurance policy protecting your home and belongings against various risks and natural disasters.',
    ),
  ];

  final List<InsuranceAdvisor> _dummyAdvisors = [
    InsuranceAdvisor(
      name: 'Johnathan Doe',
      specialization: 'Health Insurance Specialist',
      imageUrl: 'https://randomuser.me/api/portraits/men/11.jpg',
      rating: 4.8,
      experience: 12,
      clients: 850,
      about: 'Certified health insurance advisor with over 12 years of experience in helping clients find the best health coverage for their needs.',
      expertise: ['Health Insurance', 'Critical Illness Cover', 'Family Floater Plans', 'Senior Citizen Plans'],
    ),
    InsuranceAdvisor(
      name: 'Jane Smith',
      specialization: 'Auto & Property Insurance',
      imageUrl: 'https://randomuser.me/api/portraits/women/22.jpg',
      rating: 4.9,
      experience: 15,
      clients: 1200,
      about: 'Expert in auto and property insurance with a proven track record of providing tailored solutions for individual and commercial clients.',
      expertise: ['Car Insurance', 'Home Insurance', 'Commercial Property', 'Fleet Insurance'],
    ),
    InsuranceAdvisor(
      name: 'Robert Brown',
      specialization: 'Life & Investment Plans',
      imageUrl: 'https://randomuser.me/api/portraits/men/33.jpg',
      rating: 4.7,
      experience: 10,
      clients: 650,
      about: 'Financial advisor specializing in life insurance and investment plans to help clients secure their financial future.',
      expertise: ['Term Life', 'Whole Life', 'ULIPs', 'Retirement Planning'],
    ),
    InsuranceAdvisor(
      name: 'Emily White',
      specialization: 'Family Insurance Advisor',
      imageUrl: 'https://randomuser.me/api/portraits/women/44.jpg',
      rating: 5.0,
      experience: 8,
      clients: 420,
      about: 'Dedicated family insurance advisor focused on providing comprehensive protection plans for families of all sizes.',
      expertise: ['Family Health', 'Child Plans', 'Education Insurance', 'Spouse Coverage'],
    ), InsuranceAdvisor(
      name: 'Johnathan Doe',
      specialization: 'Health Insurance Specialist',
      imageUrl: 'https://randomuser.me/api/portraits/men/11.jpg',
      rating: 4.8,
      experience: 12,
      clients: 850,
      about: 'Certified health insurance advisor with over 12 years of experience in helping clients find the best health coverage for their needs.',
      expertise: ['Health Insurance', 'Critical Illness Cover', 'Family Floater Plans', 'Senior Citizen Plans'],
    ),
    InsuranceAdvisor(
      name: 'Jane Smith',
      specialization: 'Auto & Property Insurance',
      imageUrl: 'https://randomuser.me/api/portraits/women/22.jpg',
      rating: 4.9,
      experience: 15,
      clients: 1200,
      about: 'Expert in auto and property insurance with a proven track record of providing tailored solutions for individual and commercial clients.',
      expertise: ['Car Insurance', 'Home Insurance', 'Commercial Property', 'Fleet Insurance'],
    ),
    InsuranceAdvisor(
      name: 'Robert Brown',
      specialization: 'Life & Investment Plans',
      imageUrl: 'https://randomuser.me/api/portraits/men/33.jpg',
      rating: 4.7,
      experience: 10,
      clients: 650,
      about: 'Financial advisor specializing in life insurance and investment plans to help clients secure their financial future.',
      expertise: ['Term Life', 'Whole Life', 'ULIPs', 'Retirement Planning'],
    ),
    InsuranceAdvisor(
      name: 'Emily White',
      specialization: 'Family Insurance Advisor',
      imageUrl: 'https://randomuser.me/api/portraits/women/44.jpg',
      rating: 5.0,
      experience: 8,
      clients: 420,
      about: 'Dedicated family insurance advisor focused on providing comprehensive protection plans for families of all sizes.',
      expertise: ['Family Health', 'Child Plans', 'Education Insurance', 'Spouse Coverage'],
    ),
  ];

  final List<Appointment> _dummyAppointments = [
    Appointment(
      id: 'APT001',
      advisorName: 'Johnathan Doe',
      advisorImage: 'https://randomuser.me/api/portraits/men/11.jpg',
      date: DateTime.now().add(const Duration(days: 2)),
      time: '10:00 AM',
      status: 'Confirmed',
      type: 'Health Insurance Consultation',
    ),
    Appointment(
      id: 'APT002',
      advisorName: 'Jane Smith',
      advisorImage: 'https://randomuser.me/api/portraits/women/22.jpg',
      date: DateTime.now().add(const Duration(days: 5)),
      time: '2:30 PM',
      status: 'Pending',
      type: 'Car Insurance Renewal',
    ),
    Appointment(
      id: 'APT003',
      advisorName: 'Robert Brown',
      advisorImage: 'https://randomuser.me/api/portraits/men/33.jpg',
      date: DateTime.now().subtract(const Duration(days: 3)),
      time: '11:00 AM',
      status: 'Completed',
      type: 'Investment Plan Discussion',
    ),
  ];

  final List<Claim> _dummyClaims = [
    Claim(
      id: 'CLM001',
      title: 'Hospitalization Claim',
      insuranceType: 'Health Insurance',
      date: DateTime.now().subtract(const Duration(days: 10)),
      amount: '₹45,000',
      status: 'Approved',
    ),
    Claim(
      id: 'CLM002',
      title: 'Car Accident Repair',
      insuranceType: 'Car Insurance',
      date: DateTime.now().subtract(const Duration(days: 25)),
      amount: '₹32,000',
      status: 'Processing',
    ),
    Claim(
      id: 'CLM003',
      title: 'Home Damage due to Flood',
      insuranceType: 'Home Insurance',
      date: DateTime.now().subtract(const Duration(days: 45)),
      amount: '₹1,20,000',
      status: 'Rejected',
    ),
  ];

  final List<Policy> _dummyPolicies = [
    Policy(
      id: 'POL001',
      name: 'Health Guardian Plus',
      type: 'Health Insurance',
      premium: '₹1,250/month',
      startDate: DateTime.now().subtract(const Duration(days: 200)),
      endDate: DateTime.now().add(const Duration(days: 165)),
      coverage: '₹10 Lakhs',
      status: 'Active',
    ),
    Policy(
      id: 'POL002',
      name: 'Car Secure',
      type: 'Car Insurance',
      premium: '₹7,500/year',
      startDate: DateTime.now().subtract(const Duration(days: 100)),
      endDate: DateTime.now().add(const Duration(days: 265)),
      coverage: '₹15 Lakhs',
      status: 'Active',
    ),
    Policy(
      id: 'POL003',
      name: 'Term Assurance',
      type: 'Life Insurance',
      premium: '₹5,000/year',
      startDate: DateTime.now().subtract(const Duration(days: 300)),
      endDate: DateTime.now().add(const Duration(days: 65)),
      coverage: '₹50 Lakhs',
      status: 'Active',
    ),
  ];

  @override
  void dispose() {
    _ageController.dispose();
    super.dispose();
  }

  // --- NAVIGATION LOGIC ---
  /// Updates the state to show a different view
  void _navigateTo(AppView view, {dynamic data}) {
    // Reset quote form when leaving the quote screen
    if (_currentView == AppView.quote) {
      _resetQuoteForm();
    }

    // Set selected data based on navigation
    if (view == AppView.advisorDetails) {
      _selectedAdvisor = data as InsuranceAdvisor;
    } else if (view == AppView.planDetails) {
      _selectedPlan = data as InsurancePlan;
    } else if (view == AppView.claimDetails) {
      _selectedClaim = data as Claim;
    } else if (view == AppView.policyDetails) {
      _selectedPolicy = data as Policy;
    }

    setState(() {
      _currentView = view;
    });
  }

  /// Builds the appropriate UI based on the current view state
  Widget _buildCurrentView() {
    switch (_currentView) {
      case AppView.comparison:
        return _buildComparisonView();
      case AppView.booking:
        return _buildBookingView();
      case AppView.quote:
        return _buildQuoteView();
      case AppView.advisorDetails:
        return _buildAdvisorDetailsView();
      case AppView.planDetails:
        return _buildPlanDetailsView();
      case AppView.appointments:
        return _buildAppointmentsView();
      case AppView.claims:
        return _buildClaimsView();
      case AppView.policies:
        return _buildPoliciesView();
      case AppView.profile:
        return _buildProfileView();
      case AppView.claimDetails:
        return _buildClaimDetailsView();
      case AppView.policyDetails:
        return _buildPolicyDetailsView();
      case AppView.mainMenu:
        return _buildMainMenuView();
    }
  }

  // --- MAIN BUILD METHOD ---
  @override
  Widget build(BuildContext context) {
    // The Scaffold body changes based on the _currentView state
    return Scaffold(body: _buildCurrentView());
  }

  // --- VIEW BUILDERS (Each builder represents a screen) ---

  // 1. Main Menu View
  Widget _buildMainMenuView() {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Insurance Hub', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Theme.of(context).scaffoldBackgroundColor,
        elevation: 0,
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.person),
            onPressed: () => _navigateTo(AppView.profile),
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text("Welcome Back!", style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text("Find the best insurance plan for you.", style: TextStyle(fontSize: 16, color: Colors.grey[600])),
            const SizedBox(height: 30),
            _buildFeatureCard(
              icon: FontAwesomeIcons.shieldHalved,
              title: "Insurance Purchase & Comparison",
              subtitle: "Compare and buy plans from top insurers.",
              color: Colors.blueAccent,
              onTap: () => _navigateTo(AppView.comparison),
            ),
            const SizedBox(height: 16),
            _buildFeatureCard(
              icon: FontAwesomeIcons.calendarCheck,
              title: "Appointments & Consultation",
              subtitle: "Book a consultation with our expert advisors.",
              color: Colors.green,
              onTap: () => _navigateTo(AppView.booking),
            ),
            const SizedBox(height: 16),
            _buildFeatureCard(
              icon: FontAwesomeIcons.fileInvoiceDollar,
              title: "Instant Quote Generation",
              subtitle: "Get a quick quote for your insurance needs.",
              color: Colors.orange,
              onTap: () => _navigateTo(AppView.quote),
            ),
            const SizedBox(height: 16),
            _buildFeatureCard(
              icon: FontAwesomeIcons.clipboardList,
              title: "My Policies",
              subtitle: "View and manage all your insurance policies.",
              color: Colors.purple,
              onTap: () => _navigateTo(AppView.policies),
            ),
            const SizedBox(height: 16),
            _buildFeatureCard(
              icon: FontAwesomeIcons.handHoldingUsd,
              title: "Claims",
              subtitle: "Track and manage your insurance claims.",
              color: Colors.red,
              onTap: () => _navigateTo(AppView.claims),
            ),
          ],
        ),
      ),
    );
  }

  // 2. Insurance Purchase & Comparison View
  Widget _buildComparisonView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('Compare Insurance Plans'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: Column(
        children: [
          // Filter tabs
          Container(
            height: 60,
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              itemCount: _insuranceTypes.length,
              itemBuilder: (context, index) {
                final type = _insuranceTypes[index];
                return Container(
                  margin: const EdgeInsets.only(right: 8),
                  child: FilterChip(
                    label: Text(type),
                    selected: _selectedInsuranceType == type,
                    onSelected: (selected) {
                      setState(() {
                        _selectedInsuranceType = selected ? type : null;
                      });
                    },
                    backgroundColor: Colors.grey[200],
                    selectedColor: Theme.of(context).primaryColor.withValues(alpha: 0.2),
                    checkmarkColor: Theme.of(context).primaryColor,
                  ),
                );
              },
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _dummyPlans.length,
              itemBuilder: (context, index) {
                final plan = _dummyPlans[index];
                return Card(
                  color: Colors.white,
                  margin: const EdgeInsets.only(bottom: 12),
                  elevation: 5,
                  shadowColor: Colors.black.withAlpha(alphaFromOpacity(0.08)),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  child: Padding(
                    padding: const EdgeInsets.all(11.0),
                    child: Column(
                      children: [
                        Row(
                          children: [
                            ClipRRect(
                              borderRadius: BorderRadius.circular(8.0),
                              child: Image.network(plan.logoUrl, height: 40, width: 40, fit: BoxFit.cover),
                            ),
                            const SizedBox(width: 12),
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(plan.companyName, style: const TextStyle(fontSize: 14, color: Colors.grey)),
                                  Text(plan.planName, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                            Row(
                              children: [
                                Icon(Icons.star, color: Colors.amber[600], size: 16),
                                const SizedBox(width: 4),
                                Text(plan.rating.toString(), style: const TextStyle(fontWeight: FontWeight.bold)),
                              ],
                            ),
                          ],
                        ),
                        const Divider(height: 24),
                        _buildComparisonFeatureRow(FontAwesomeIcons.umbrella, 'Coverage', plan.coverage),
                        const SizedBox(height: 10),
                        if (plan.cashlessHospitals != 'N/A')
                          _buildComparisonFeatureRow(FontAwesomeIcons.hospital, 'Cashless Hospitals', plan.cashlessHospitals),
                        const SizedBox(height: 10),
                        _buildComparisonFeatureRow(FontAwesomeIcons.indianRupeeSign, 'Premium', plan.premium),
                        const SizedBox(height: 20),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            ElevatedButton(
                              onPressed: () => _navigateTo(AppView.planDetails, data: plan),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.white,
                                foregroundColor: Theme.of(context).primaryColor,
                                side: BorderSide(color: Theme.of(context).primaryColor),
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                              ),
                              child: const Text('View Details'),
                            ),
                            ElevatedButton(
                              onPressed: () {
                                /* Buy Now Logic */
                              },
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Theme.of(context).primaryColor,
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                              ),
                              child: const Text('Buy Now'),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }

  // 3. Appointments & Consultation Booking View
  Widget _buildBookingView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('Book a Consultation'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(13),
        itemCount: _dummyAdvisors.length,
        itemBuilder: (context, index) {
          final advisor = _dummyAdvisors[index];
          return Card(
            color: Colors.white,
            margin: const EdgeInsets.only(bottom: 9),
            elevation: 4.0,
            shadowColor: Colors.black.withAlpha(alphaFromOpacity(0.1)),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15.0)),
            child: Padding(
              padding: const EdgeInsets.all(11.0),
              child: Row(
                children: [
                  CircleAvatar(radius: 35, backgroundImage: NetworkImage(advisor.imageUrl)),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(advisor.name, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 4),
                        Text(advisor.specialization, style: TextStyle(color: Colors.grey[600])),
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            Icon(Icons.star, color: Colors.amber[600], size: 20),
                            const SizedBox(width: 4),
                            Text(advisor.rating.toString(), style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                            const SizedBox(width: 8),
                            Text('${advisor.experience} years exp.', style: TextStyle(color: Colors.grey[600], fontSize: 14)),
                          ],
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 10),
                  Column(
                    children: [
                      IconButton(
                        onPressed: () => _navigateTo(AppView.advisorDetails, data: advisor),
                        icon: const Icon(Icons.info_outline),
                        color: Theme.of(context).primaryColor,
                      ),
                      IconButton(
                        onPressed: () {
                          /* Booking Logic */
                        },
                        icon: const FaIcon(FontAwesomeIcons.solidCalendarPlus),
                        color: Theme.of(context).primaryColor,
                        iconSize: 24,
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  // 4. Instant Quote Generation View
  Widget _buildQuoteView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('Get an Instant Quote'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            DropdownButtonFormField<String>(
              value: _selectedInsuranceType,
              decoration: InputDecoration(
                labelText: 'Type of Insurance',
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
                filled: true,
                fillColor: Colors.white,
              ),
              items: _insuranceTypes.map((String value) => DropdownMenuItem<String>(value: value, child: Text(value))).toList(),
              onChanged: (newValue) => setState(() => _selectedInsuranceType = newValue),
            ),
            const SizedBox(height: 20),
            TextFormField(
              controller: _ageController,
              keyboardType: TextInputType.number,
              decoration: InputDecoration(
                labelText: 'Your Age',
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
                filled: true,
                fillColor: Colors.white,
              ),
            ),
            const SizedBox(height: 20),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Desired Coverage: ₹${_coverageAmount.toStringAsFixed(0)}',
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w500),
                ),
                Slider(
                  value: _coverageAmount,
                  min: 100000,
                  max: 5000000,
                  divisions: 49,
                  label: '₹${_coverageAmount.round()}',
                  onChanged: (double value) => setState(() => _coverageAmount = value),
                ),
              ],
            ),
            const SizedBox(height: 30),
            ElevatedButton(
              onPressed: _getQuote,
              style: ElevatedButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 16),
                backgroundColor: Theme.of(context).primaryColor,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              ),
              child: const Text('Get My Quote', style: TextStyle(fontSize: 16)),
            ),
            const SizedBox(height: 30),
            if (_estimatedPremium != null) _buildQuoteResult(),
          ],
        ),
      ),
    );
  }

  // 5. Advisor Details View
  Widget _buildAdvisorDetailsView() {
    if (_selectedAdvisor == null) return const SizedBox.shrink();

    final advisor = _selectedAdvisor!;

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.booking)),
        title: Text(advisor.name),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Advisor Profile Header
            Card(
              color: Colors.white,
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Row(
                      children: [
                        CircleAvatar(radius: 50, backgroundImage: NetworkImage(advisor.imageUrl)),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(advisor.name, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                              const SizedBox(height: 4),
                              Text(advisor.specialization, style: TextStyle(color: Colors.grey[600], fontSize: 16)),
                              const SizedBox(height: 8),
                              SingleChildScrollView(
                                scrollDirection: Axis.horizontal,
                                child: Row(
                                  children: [
                                    Row(
                                      children: [
                                        Icon(Icons.star, color: Colors.amber[600], size: 18),
                                        const SizedBox(width: 4),
                                        Text(advisor.rating.toString(), style: const TextStyle(fontWeight: FontWeight.bold)),
                                      ],
                                    ),
                                    const SizedBox(width: 16),
                                    Row(
                                      children: [
                                        Icon(Icons.work, color: Colors.grey[600], size: 18),
                                        const SizedBox(width: 4),
                                        Text('${advisor.experience} years', style: const TextStyle(fontWeight: FontWeight.bold)),
                                      ],
                                    ),
                                    const SizedBox(width: 16),
                                    Row(
                                      children: [
                                        Icon(Icons.people, color: Colors.grey[600], size: 18),
                                        const SizedBox(width: 4),
                                        Text('${advisor.clients}+ clients', style: const TextStyle(fontWeight: FontWeight.bold)),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 10),
                    Text(
                      'About',
                      style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      advisor.about,
                      style: TextStyle(color: Colors.grey[700], fontSize: 14),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 8),

            // Expertise Section
            SizedBox(
              width: double.infinity,
              child: Card(
                color: Colors.white,
                elevation: 4,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Areas of Expertise',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 12),
                      Wrap(
                        spacing: 8,
                        runSpacing: 8,
                        children: advisor.expertise.map((skill) {
                          return Container(
                            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                            decoration: BoxDecoration(
                              color: Theme.of(context).primaryColor.withValues(alpha: 0.1),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              skill,
                              style: TextStyle(
                                color: Theme.of(context).primaryColor,
                                fontWeight: FontWeight.w500,
                              ),
                            ),
                          );
                        }).toList(),
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 8),

            // Availability Section
            Card(
              color: Colors.white,
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Availability',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 12),
                    _buildAvailabilitySlot('Monday', '9:00 AM - 5:00 PM'),
                    _buildAvailabilitySlot('Tuesday', '9:00 AM - 5:00 PM'),
                    _buildAvailabilitySlot('Wednesday', '10:00 AM - 6:00 PM'),
                    _buildAvailabilitySlot('Thursday', '9:00 AM - 5:00 PM'),
                    _buildAvailabilitySlot('Friday', '9:00 AM - 4:00 PM'),
                    _buildAvailabilitySlot('Saturday', '10:00 AM - 2:00 PM', isWeekend: true),
                    _buildAvailabilitySlot('Sunday', 'Not Available', isWeekend: true),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Book Appointment Button
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  /* Booking Logic */
                },
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  backgroundColor: Theme.of(context).primaryColor,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
                child: const Text('Book Appointment', style: TextStyle(fontSize: 16)),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAvailabilitySlot(String day, String time, {bool isWeekend = false}) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        children: [
          SizedBox(
            width: 80,
            child: Text(
              day,
              style: TextStyle(
                fontWeight: FontWeight.bold,
                color: isWeekend ? Colors.red : Colors.black,
              ),
            ),
          ),
          Expanded(
            child: Text(
              time,
              style: TextStyle(
                color: isWeekend ? Colors.red : Colors.grey[700],
              ),
            ),
          ),
        ],
      ),
    );
  }

  // 6. Plan Details View
  Widget _buildPlanDetailsView() {
    if (_selectedPlan == null) return const SizedBox.shrink();

    final plan = _selectedPlan!;

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.comparison)),
        title: Text(plan.planName),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Plan Header
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Row(
                      children: [
                        ClipRRect(
                          borderRadius: BorderRadius.circular(8.0),
                          child: Image.network(plan.logoUrl, height: 60, width: 60, fit: BoxFit.cover),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(plan.companyName, style: const TextStyle(fontSize: 16, color: Colors.grey)),
                              Text(plan.planName, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                              const SizedBox(height: 8),
                              Row(
                                children: [
                                  Row(
                                    children: [
                                      Icon(Icons.star, color: Colors.amber[600], size: 18),
                                      const SizedBox(width: 4),
                                      Text(plan.rating.toString(), style: const TextStyle(fontWeight: FontWeight.bold)),
                                    ],
                                  ),
                                  const SizedBox(width: 16),
                                  Text(
                                    plan.premium,
                                    style: TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.bold,
                                      color: Theme.of(context).primaryColor,
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    Text(
                      plan.description,
                      style: TextStyle(color: Colors.grey[700], fontSize: 14),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Key Features
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Key Features',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 12),
                    ...plan.features.map((feature) {
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 8),
                        child: Row(
                          children: [
                            Icon(Icons.check_circle, color: Theme.of(context).primaryColor, size: 20),
                            const SizedBox(width: 8),
                            Expanded(
                              child: Text(
                                feature,
                                style: const TextStyle(fontSize: 16),
                              ),
                            ),
                          ],
                        ),
                      );
                    }).toList(),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Coverage Details
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Coverage Details',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 12),
                    _buildCoverageDetailRow('Coverage Amount', plan.coverage),
                    if (plan.cashlessHospitals != 'N/A')
                      _buildCoverageDetailRow('Cashless Hospitals', plan.cashlessHospitals),
                    _buildCoverageDetailRow('Premium', plan.premium),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Action Buttons
            Row(
              children: [
                Expanded(
                  child: ElevatedButton(
                    onPressed: () {
                      /* Get Quote Logic */
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.white,
                      foregroundColor: Theme.of(context).primaryColor,
                      side: BorderSide(color: Theme.of(context).primaryColor),
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Get Quote', style: TextStyle(fontSize: 16)),
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: ElevatedButton(
                    onPressed: () {
                      /* Buy Now Logic */
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Theme.of(context).primaryColor,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Buy Now', style: TextStyle(fontSize: 16)),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCoverageDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          SizedBox(
            width: 120,
            child: Text(
              label,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                fontSize: 16,
              ),
            ),
          ),
        ],
      ),
    );
  }

  // 7. Appointments View
  Widget _buildAppointmentsView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('My Appointments'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: Column(
        children: [
          // Tabs for Upcoming and Past Appointments
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.1),
                  blurRadius: 4,
                  offset: const Offset(0, 2),
                ),
              ],
            ),
            child: TabBar(
              labelColor: Theme.of(context).primaryColor,
              unselectedLabelColor: Colors.grey,
              indicatorColor: Theme.of(context).primaryColor,
              tabs: const [
                Tab(text: 'Upcoming'),
                Tab(text: 'Past'),
              ],
            ),
          ),
          Expanded(
            child: TabBarView(
              children: [
                // Upcoming Appointments
                ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _dummyAppointments.where((a) => a.date.isAfter(DateTime.now())).length,
                  itemBuilder: (context, index) {
                    final appointment = _dummyAppointments.where((a) => a.date.isAfter(DateTime.now())).toList()[index];
                    return _buildAppointmentCard(appointment);
                  },
                ),
                // Past Appointments
                ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _dummyAppointments.where((a) => a.date.isBefore(DateTime.now())).length,
                  itemBuilder: (context, index) {
                    final appointment = _dummyAppointments.where((a) => a.date.isBefore(DateTime.now())).toList()[index];
                    return _buildAppointmentCard(appointment);
                  },
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAppointmentCard(Appointment appointment) {
    return Card(
      elevation: 3,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      margin: const EdgeInsets.only(bottom: 16),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                CircleAvatar(radius: 25, backgroundImage: NetworkImage(appointment.advisorImage)),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        appointment.advisorName,
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        appointment.type,
                        style: TextStyle(color: Colors.grey[600], fontSize: 14),
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: appointment.status == 'Confirmed'
                        ? Colors.green.withValues(alpha: 0.1)
                        : appointment.status == 'Pending'
                        ? Colors.orange.withValues(alpha: 0.1)
                        : Colors.grey.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    appointment.status,
                    style: TextStyle(
                      color: appointment.status == 'Confirmed'
                          ? Colors.green
                          : appointment.status == 'Pending'
                          ? Colors.orange
                          : Colors.grey,
                      fontWeight: FontWeight.bold,
                      fontSize: 12,
                    ),
                  ),
                ),
              ],
            ),
            const Divider(height: 24),
            Row(
              children: [
                Icon(Icons.calendar_today, color: Colors.grey[600], size: 18),
                const SizedBox(width: 8),
                Text(
                  '${appointment.date.day}/${appointment.date.month}/${appointment.date.year}',
                  style: const TextStyle(fontSize: 16),
                ),
                const SizedBox(width: 16),
                Icon(Icons.access_time, color: Colors.grey[600], size: 18),
                const SizedBox(width: 8),
                Text(
                  appointment.time,
                  style: const TextStyle(fontSize: 16),
                ),
              ],
            ),
            const SizedBox(height: 16),
            if (appointment.status == 'Confirmed')
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton(
                      onPressed: () {
                        /* Reschedule Logic */
                      },
                      style: OutlinedButton.styleFrom(
                        side: BorderSide(color: Theme.of(context).primaryColor),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                      ),
                      child: const Text('Reschedule'),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {
                        /* Cancel Logic */
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.red,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                      ),
                      child: const Text('Cancel'),
                    ),
                  ),
                ],
              )
            else if (appointment.status == 'Pending')
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    /* Confirm Logic */
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                  child: const Text('Confirm Appointment'),
                ),
              ),
          ],
        ),
      ),
    );
  }

  // 8. Claims View
  Widget _buildClaimsView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('My Claims'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () {
              /* New Claim Logic */
            },
          ),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _dummyClaims.length,
        itemBuilder: (context, index) {
          final claim = _dummyClaims[index];
          return Card(
            elevation: 3,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            margin: const EdgeInsets.only(bottom: 16),
            child: InkWell(
              onTap: () => _navigateTo(AppView.claimDetails, data: claim),
              borderRadius: BorderRadius.circular(12),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          claim.title,
                          style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: claim.status == 'Approved'
                                ? Colors.green.withValues(alpha: 0.1)
                                : claim.status == 'Processing'
                                ? Colors.orange.withValues(alpha: 0.1)
                                : Colors.red.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Text(
                            claim.status,
                            style: TextStyle(
                              color: claim.status == 'Approved'
                                  ? Colors.green
                                  : claim.status == 'Processing'
                                  ? Colors.orange
                                  : Colors.red,
                              fontWeight: FontWeight.bold,
                              fontSize: 12,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      claim.insuranceType,
                      style: TextStyle(color: Colors.grey[600], fontSize: 14),
                    ),
                    const Divider(height: 24),
                    Row(
                      children: [
                        Icon(Icons.calendar_today, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          '${claim.date.day}/${claim.date.month}/${claim.date.year}',
                          style: const TextStyle(fontSize: 16),
                        ),
                        const SizedBox(width: 16),
                        Icon(Icons.money, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          claim.amount,
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  // 9. Policies View
  Widget _buildPoliciesView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('My Policies'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _dummyPolicies.length,
        itemBuilder: (context, index) {
          final policy = _dummyPolicies[index];
          return Card(
            elevation: 3,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            margin: const EdgeInsets.only(bottom: 16),
            child: InkWell(
              onTap: () => _navigateTo(AppView.policyDetails, data: policy),
              borderRadius: BorderRadius.circular(12),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          policy.name,
                          style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: policy.status == 'Active'
                                ? Colors.green.withValues(alpha: 0.1)
                                : Colors.red.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Text(
                            policy.status,
                            style: TextStyle(
                              color: policy.status == 'Active' ? Colors.green : Colors.red,
                              fontWeight: FontWeight.bold,
                              fontSize: 12,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      policy.type,
                      style: TextStyle(color: Colors.grey[600], fontSize: 14),
                    ),
                    const Divider(height: 24),
                    Row(
                      children: [
                        Icon(Icons.money, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          policy.premium,
                          style: const TextStyle(fontSize: 16),
                        ),
                        const SizedBox(width: 16),
                        Icon(Icons.umbrella, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          policy.coverage,
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Icon(Icons.calendar_today, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'Valid till: ${policy.endDate.day}/${policy.endDate.month}/${policy.endDate.year}',
                            style: const TextStyle(fontSize: 14),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  // 10. Profile View
  Widget _buildProfileView() {
    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.mainMenu)),
        title: const Text('My Profile'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const Icon(Icons.edit),
            onPressed: () {
              /* Edit Profile Logic */
            },
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Profile Header
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Row(
                      children: [
                        const CircleAvatar(
                          radius: 40,
                          backgroundImage: NetworkImage('https://randomuser.me/api/portraits/men/11.jpg'),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                'Alex Johnson',
                                style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'alex.johnson@example.com',
                                style: TextStyle(color: Colors.grey[600], fontSize: 14),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                '+91 98765 43210',
                                style: TextStyle(color: Colors.grey[600], fontSize: 14),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceAround,
                      children: [
                        _buildProfileStat('Policies', _dummyPolicies.length.toString()),
                        _buildProfileStat('Claims', _dummyClaims.length.toString()),
                        _buildProfileStat('Appointments', _dummyAppointments.length.toString()),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Personal Information
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Personal Information',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildProfileInfoRow('Full Name', 'Alex Johnson'),
                    _buildProfileInfoRow('Date of Birth', '15/08/1985'),
                    _buildProfileInfoRow('Address', '123, Main Street, Mumbai, Maharashtra - 400001'),
                    _buildProfileInfoRow('Occupation', 'Software Engineer'),
                    _buildProfileInfoRow('Annual Income', '₹15,00,000'),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Quick Actions
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Quick Actions',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildQuickActionButton(
                      icon: Icons.add,
                      title: 'New Policy',
                      onTap: () => _navigateTo(AppView.comparison),
                    ),
                    _buildQuickActionButton(
                      icon: Icons.upload_file,
                      title: 'File a Claim',
                      onTap: () => _navigateTo(AppView.claims),
                    ),
                    _buildQuickActionButton(
                      icon: Icons.calendar_today,
                      title: 'Book Appointment',
                      onTap: () => _navigateTo(AppView.booking),
                    ),
                    _buildQuickActionButton(
                      icon: Icons.help_outline,
                      title: 'Help & Support',
                      onTap: () {
                        /* Help & Support Logic */
                      },
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildProfileStat(String label, String value) {
    return Column(
      children: [
        Text(
          value,
          style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
        ),
        Text(
          label,
          style: TextStyle(color: Colors.grey[600], fontSize: 14),
        ),
      ],
    );
  }

  Widget _buildProfileInfoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 120,
            child: Text(
              label,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                fontSize: 16,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildQuickActionButton({
    required IconData icon,
    required String title,
    required VoidCallback onTap,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(8),
        child: Padding(
          padding: const EdgeInsets.symmetric(vertical: 8),
          child: Row(
            children: [
              Icon(icon, color: Theme.of(context).primaryColor),
              const SizedBox(width: 16),
              Text(
                title,
                style: const TextStyle(fontSize: 16),
              ),
              const Spacer(),
              const Icon(Icons.arrow_forward_ios, size: 16, color: Colors.grey),
            ],
          ),
        ),
      ),
    );
  }

  // 11. Claim Details View
  Widget _buildClaimDetailsView() {
    if (_selectedClaim == null) return const SizedBox.shrink();

    final claim = _selectedClaim!;

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.claims)),
        title: const Text('Claim Details'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Claim Header
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          claim.title,
                          style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: claim.status == 'Approved'
                                ? Colors.green.withValues(alpha: 0.1)
                                : claim.status == 'Processing'
                                ? Colors.orange.withValues(alpha: 0.1)
                                : Colors.red.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Text(
                            claim.status,
                            style: TextStyle(
                              color: claim.status == 'Approved'
                                  ? Colors.green
                                  : claim.status == 'Processing'
                                  ? Colors.orange
                                  : Colors.red,
                              fontWeight: FontWeight.bold,
                              fontSize: 14,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      claim.insuranceType,
                      style: TextStyle(color: Colors.grey[600], fontSize: 16),
                    ),
                    const Divider(height: 24),
                    Row(
                      children: [
                        Icon(Icons.receipt, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Claim ID: ${claim.id}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.calendar_today, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Date: ${claim.date.day}/${claim.date.month}/${claim.date.year}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.money, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Claim Amount: ${claim.amount}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Claim Timeline
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Claim Timeline',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildTimelineStep(
                      title: 'Claim Filed',
                      date: '${claim.date.day}/${claim.date.month}/${claim.date.year}',
                      description: 'Your claim has been submitted successfully',
                      isCompleted: true,
                      isActive: false,
                    ),
                    _buildTimelineStep(
                      title: 'Document Verification',
                      date: '${claim.date.add(const Duration(days: 2)).day}/${claim.date.add(const Duration(days: 2)).month}/${claim.date.add(const Duration(days: 2)).year}',
                      description: 'Documents are being verified',
                      isCompleted: claim.status != 'Pending',
                      isActive: claim.status == 'Processing',
                    ),
                    _buildTimelineStep(
                      title: 'Claim Assessment',
                      date: '${claim.date.add(const Duration(days: 5)).day}/${claim.date.add(const Duration(days: 5)).month}/${claim.date.add(const Duration(days: 5)).year}',
                      description: 'Claim is under assessment',
                      isCompleted: claim.status == 'Approved',
                      isActive: claim.status == 'Processing',
                    ),
                    _buildTimelineStep(
                      title: 'Settlement',
                      date: '${claim.date.add(const Duration(days: 10)).day}/${claim.date.add(const Duration(days: 10)).month}/${claim.date.add(const Duration(days: 10)).year}',
                      description: 'Claim settlement process',
                      isCompleted: claim.status == 'Approved',
                      isActive: false,
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Claim Documents
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Claim Documents',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildDocumentItem('Hospital Bill', 'PDF', 2.5),
                    _buildDocumentItem('Discharge Summary', 'PDF', 1.2),
                    _buildDocumentItem('Prescription', 'PDF', 0.8),
                    _buildDocumentItem('ID Proof', 'PDF', 0.5),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Action Buttons
            if (claim.status == 'Processing')
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    /* Upload Document Logic */
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  child: const Text('Upload Additional Documents', style: TextStyle(fontSize: 16)),
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildTimelineStep({
    required String title,
    required String date,
    required String description,
    required bool isCompleted,
    required bool isActive,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 24),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Column(
            children: [
              Container(
                width: 20,
                height: 20,
                decoration: BoxDecoration(
                  color: isCompleted ? Colors.green : (isActive ? Theme.of(context).primaryColor : Colors.grey),
                  shape: BoxShape.circle,
                ),
                child: isCompleted
                    ? const Icon(Icons.check, color: Colors.white, size: 12)
                    : null,
              ),
              if (isActive || isCompleted)
                Container(
                  width: 2,
                  height: 40,
                  color: isCompleted ? Colors.green : Theme.of(context).primaryColor,
                ),
            ],
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 4),
                Text(
                  date,
                  style: TextStyle(color: Colors.grey[600], fontSize: 14),
                ),
                const SizedBox(height: 4),
                Text(
                  description,
                  style: TextStyle(color: Colors.grey[700], fontSize: 14),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDocumentItem(String name, String type, double size) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          Container(
            width: 40,
            height: 40,
            decoration: BoxDecoration(
              color: Theme.of(context).primaryColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              Icons.picture_as_pdf,
              color: Theme.of(context).primaryColor,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  name,
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                Text(
                  '$type • ${size}MB',
                  style: TextStyle(color: Colors.grey[600], fontSize: 14),
                ),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.download),
            onPressed: () {
              /* Download Logic */
            },
          ),
        ],
      ),
    );
  }

  // 12. Policy Details View
  Widget _buildPolicyDetailsView() {
    if (_selectedPolicy == null) return const SizedBox.shrink();

    final policy = _selectedPolicy!;

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(icon: const Icon(Icons.arrow_back_ios), onPressed: () => _navigateTo(AppView.policies)),
        title: const Text('Policy Details'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Policy Header
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          policy.name,
                          style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: policy.status == 'Active'
                                ? Colors.green.withValues(alpha: 0.1)
                                : Colors.red.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Text(
                            policy.status,
                            style: TextStyle(
                              color: policy.status == 'Active' ? Colors.green : Colors.red,
                              fontWeight: FontWeight.bold,
                              fontSize: 14,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      policy.type,
                      style: TextStyle(color: Colors.grey[600], fontSize: 16),
                    ),
                    const Divider(height: 24),
                    Row(
                      children: [
                        Icon(Icons.receipt, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Policy ID: ${policy.id}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.calendar_today, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Start Date: ${policy.startDate.day}/${policy.startDate.month}/${policy.startDate.year}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.event_available, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'End Date: ${policy.endDate.day}/${policy.endDate.month}/${policy.endDate.year}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.money, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Premium: ${policy.premium}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Icon(Icons.umbrella, color: Colors.grey[600], size: 18),
                        const SizedBox(width: 8),
                        Text(
                          'Coverage: ${policy.coverage}',
                          style: const TextStyle(fontSize: 16),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Premium Payment History
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Premium Payment History',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildPaymentHistoryRow('Jan 2023', policy.premium, 'Paid', '15/01/2023'),
                    _buildPaymentHistoryRow('Feb 2023', policy.premium, 'Paid', '12/02/2023'),
                    _buildPaymentHistoryRow('Mar 2023', policy.premium, 'Paid', '10/03/2023'),
                    _buildPaymentHistoryRow('Apr 2023', policy.premium, 'Pending', '-'),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Policy Benefits
            Card(
              elevation: 4,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Policy Benefits',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 16),
                    _buildPolicyBenefitItem('Cashless Hospitalization', 'Available at network hospitals'),
                    _buildPolicyBenefitItem('Tax Benefits', 'Under Section 80D of Income Tax Act'),
                    _buildPolicyBenefitItem('No Claim Bonus', 'Up to 50% discount on renewal'),
                    _buildPolicyBenefitItem('Free Health Check-up', 'Annual health check-up for policyholders'),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Action Buttons
            Row(
              children: [
                Expanded(
                  child: ElevatedButton(
                    onPressed: () {
                      /* Renew Policy Logic */
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Theme.of(context).primaryColor,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Renew Policy', style: TextStyle(fontSize: 16)),
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: ElevatedButton(
                    onPressed: () {
                      /* File Claim Logic */
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.white,
                      foregroundColor: Theme.of(context).primaryColor,
                      side: BorderSide(color: Theme.of(context).primaryColor),
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('File a Claim', style: TextStyle(fontSize: 16)),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildPaymentHistoryRow(String month, String amount, String status, String date) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          Expanded(
            flex: 2,
            child: Text(
              month,
              style: const TextStyle(fontSize: 16),
            ),
          ),
          Expanded(
            flex: 2,
            child: Text(
              amount,
              style: const TextStyle(fontSize: 16),
            ),
          ),
          Expanded(
            flex: 2,
            child: Text(
              status,
              style: TextStyle(
                fontSize: 16,
                color: status == 'Paid' ? Colors.green : Colors.orange,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
          Expanded(
            flex: 2,
            child: Text(
              date,
              style: const TextStyle(fontSize: 16),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPolicyBenefitItem(String title, String description) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(
            Icons.check_circle,
            color: Theme.of(context).primaryColor,
            size: 20,
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                Text(
                  description,
                  style: TextStyle(color: Colors.grey[600], fontSize: 14),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // --- WIDGET HELPERS ---

  void _getQuote() {
    if (_ageController.text.isEmpty) return;
    final age = int.tryParse(_ageController.text) ?? 0;
    double premium = (_coverageAmount / 1000) + (age * 10);
    if (_selectedInsuranceType == 'Car Insurance') {
      premium *= 1.5;
    } else if (_selectedInsuranceType == 'Life Insurance') {
      premium *= 2.0;
    }
    setState(() {
      _estimatedPremium = '₹${premium.toStringAsFixed(0)} / year';
    });
    FocusScope.of(context).unfocus();
  }

  void _resetQuoteForm() {
    setState(() {
      _ageController.clear();
      _estimatedPremium = null;
      _coverageAmount = 500000;
      _selectedInsuranceType = 'Health Insurance';
    });
  }

  Widget _buildQuoteResult() {
    return Card(
      color: Theme.of(context).primaryColor.withAlpha(alphaFromOpacity(0.1)),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      elevation: 0,
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            const Text(
              'Estimated Premium',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.deepPurple),
            ),
            const SizedBox(height: 10),
            Text(
              _estimatedPremium!,
              style: const TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: Colors.deepPurple),
            ),
            const SizedBox(height: 8),
            Text(
              'This is an estimate. Actual premium may vary.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Theme.of(context).primaryColor.withValues(alpha: 0.8)),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildFeatureCard({
    required IconData icon,
    required String title,
    required String subtitle,
    required Color color,
    required VoidCallback onTap,
  }) {
    return Card(
      elevation: 4.0,
      color: Colors.white,
      shadowColor: Colors.black.withValues(alpha: 0.1),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15.0)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(15.0),
        child: Padding(
          padding: const EdgeInsets.all(11.0),
          child: Row(
            children: [
              CircleAvatar(
                radius: 30,
                backgroundColor: color.withValues(alpha: 0.1),
                child: FaIcon(icon, size: 28, color: color),
              ),
              const SizedBox(width: 20),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 5),
                    Text(subtitle, style: TextStyle(fontSize: 14, color: Colors.grey[700])),
                  ],
                ),
              ),
              const Icon(Icons.arrow_forward_ios, color: Colors.grey),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildComparisonFeatureRow(IconData icon, String title, String value) {
    return Row(
      children: [
        FaIcon(icon, size: 16, color: Colors.grey[600]),
        const SizedBox(width: 10),
        Text('$title: ', style: TextStyle(color: Colors.grey[700])),
        Text(value, style: const TextStyle(fontWeight: FontWeight.bold)),
      ],
    );
  }
}