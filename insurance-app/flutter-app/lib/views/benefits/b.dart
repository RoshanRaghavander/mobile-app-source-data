import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';

// --- Data Model for a Benefit Item ---
class Benefit {
  final String id;
  final String title;
  final String description;
  final IconData icon;
  final Color iconBackgroundColor;
  final Color iconColor;
  final String detailedDescription;
  final List<String> keyFeatures;
  final String terms;
  final String howToUse;
  final String availability;
  final String category;

  Benefit({
    required this.id,
    required this.title,
    required this.description,
    required this.icon,
    required this.iconBackgroundColor,
    required this.iconColor,
    required this.detailedDescription,
    required this.keyFeatures,
    required this.terms,
    required this.howToUse,
    required this.availability,
    required this.category,
  });
}

// --- The Main Screen Widget ---
class BenefitsPage extends StatefulWidget {
  const BenefitsPage({super.key});

  @override
  State<BenefitsPage> createState() => BenefitsPageState();
}

class BenefitsPageState extends State<BenefitsPage> with TickerProviderStateMixin {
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

  // --- Dummy Data Source ---
  final List<Benefit> benefitsList = [
    Benefit(
      id: '1',
      title: '24/7 Roadside Assistance',
      description: 'Get help anytime, anywhere for breakdowns, flat tires, and more.',
      icon: FontAwesomeIcons.carBurst,
      iconBackgroundColor: const Color(0xFFFFF3E2),
      iconColor: const Color(0xFFF7B15C),
      detailedDescription: 'Our 24/7 Roadside Assistance provides you with peace of mind whenever you\'re on the road. Whether you have a flat tire, dead battery, or need towing, we\'re just a call away.',
      keyFeatures: ['Towing up to 100 miles', 'Flat tire change', 'Battery jump-start', 'Fuel delivery', 'Lockout service'],
      terms: 'Available for all policyholders. Limited to 5 incidents per year.',
      howToUse: 'Call our 24/7 hotline at 1-800-ROADSIDE or use our mobile app to request assistance.',
      availability: 'Available 24 hours a day, 7 days a week, 365 days a year.',
      category: 'Vehicle',
    ),
    Benefit(
      id: '2',
      title: 'Health & Wellness Program',
      description: 'Access to exclusive wellness content and health tracking tools.',
      icon: FontAwesomeIcons.heartPulse,
      iconBackgroundColor: const Color(0xFFFEE8E8),
      iconColor: const Color(0xFFF36A6A),
      detailedDescription: 'Our Health & Wellness Program helps you stay healthy with personalized resources, fitness tracking, and expert advice to support your well-being.',
      keyFeatures: ['Personalized health plans', 'Fitness tracking integration', 'Nutrition guidance', 'Mental health resources', 'Rewards for healthy activities'],
      terms: 'Available for all policyholders. Some premium features may require additional subscription.',
      howToUse: 'Download our wellness app and sign in with your policy details to access all features.',
      availability: 'Available 24/7 through our mobile app and website.',
      category: 'Health',
    ),
    Benefit(
      id: '3',
      title: 'Free Annual Check-up',
      description: 'One complimentary health screening per year at our network hospitals.',
      icon: FontAwesomeIcons.stethoscope,
      iconBackgroundColor: const Color(0xFFE2F6FE),
      iconColor: const Color(0xFF4AC4F3),
      detailedDescription: 'Get a comprehensive health check-up at no cost once every year. This benefit includes all standard tests and screenings to keep you healthy.',
      keyFeatures: ['Complete blood work', 'Physical examination', 'Cardiovascular screening', 'Cancer screening', 'Consultation with specialist'],
      terms: 'Available once per policy year. Must be scheduled at a network hospital.',
      howToUse: 'Call our customer service to schedule your annual check-up at a network hospital near you.',
      availability: 'Available Monday to Friday, 8 AM to 6 PM.',
      category: 'Health',
    ),
    Benefit(
      id: '4',
      title: 'No-Claim Bonus Protection',
      description: 'Your bonus is protected even if you make one claim during the policy year.',
      icon: FontAwesomeIcons.shieldHalved,
      iconBackgroundColor: const Color(0xFFE8E6FC),
      iconColor: const Color(0xFF6A5AE0),
      detailedDescription: 'With our No-Claim Bonus Protection, you won\'t lose your hard-earned bonus if you make one claim during the policy year. Keep your premium low even after an incident.',
      keyFeatures: ['Bonus protection for one claim', 'No increase in premium', 'Applies to all policy types', 'Automatic enrollment', 'No additional cost'],
      terms: 'Applies to the first claim made during the policy year. Does not apply to major claims exceeding \$5,000.',
      howToUse: 'This benefit is automatically applied to your policy. No action required.',
      availability: 'Available for all active policies with at least one year of no-claim bonus.',
      category: 'Discount',
    ),
    Benefit(
      id: '5',
      title: 'Exclusive Gym Discounts',
      description: 'Up to 30% off on memberships at our partner fitness centers.',
      icon: FontAwesomeIcons.dumbbell,
      iconBackgroundColor: const Color(0xFFE2F8F0),
      iconColor: const Color(0xFF34D399),
      detailedDescription: 'Stay fit and save money with exclusive discounts at over 10,000 partner gyms and fitness centers nationwide.',
      keyFeatures: ['Up to 30% discount', 'No enrollment fees', 'Access to premium facilities', 'Personal training discounts', 'Family membership options'],
      terms: 'Discount percentage varies by location. Subject to availability and terms of the gym.',
      howToUse: 'Present your membership card at any partner gym or use our app to find participating locations.',
      availability: 'Available at all partner gyms during their regular business hours.',
      category: 'Lifestyle',
    ),
    Benefit(
      id: '6',
      title: 'International Travel Coverage',
      description: 'Stay protected with emergency medical coverage when you travel abroad.',
      icon: FontAwesomeIcons.planeDeparture,
      iconBackgroundColor: const Color(0xFFFCE4EC),
      iconColor: const Color(0xFFE91E63),
      detailedDescription: 'Travel with confidence knowing you\'re covered for medical emergencies, trip cancellations, and lost luggage when you\'re outside the country.',
      keyFeatures: ['Emergency medical coverage', 'Trip cancellation protection', 'Lost luggage reimbursement', 'Emergency evacuation', '24/7 travel assistance'],
      terms: 'Coverage limits apply. Pre-existing conditions may not be covered. 90-day maximum per trip.',
      howToUse: 'Activate your travel coverage before your trip through our mobile app or website.',
      availability: 'Available for trips outside your home country. 24/7 emergency assistance.',
      category: 'Travel',
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF7F8FC),
      appBar: AppBar(
        backgroundColor: const Color(0xFFF7F8FC),
        elevation: 0,
        leading: Padding(
          padding: const EdgeInsets.all(8.0),
          child: CircleAvatar(
            backgroundColor: Colors.white,
            child: IconButton(
              icon: const Icon(Icons.arrow_back, color: Colors.black),
              onPressed: () => Navigator.of(context).pop(),
            ),
          ),
        ),
        title: Text(
          'My Benefits',
          style: GoogleFonts.poppins(
            color: Colors.black,
            fontWeight: FontWeight.bold,
            fontSize: 18,
          ),
        ),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.filter_list, color: Colors.black),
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
            _buildBenefitsSummary(),
            const SizedBox(height: 8),
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.symmetric(horizontal: 15.0),
                itemCount: benefitsList.length,
                itemBuilder: (context, index) {
                  final benefit = benefitsList[index];
                  return AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    curve: Curves.easeInOut,
                    child: Padding(
                      padding: const EdgeInsets.only(bottom: 10.0),
                      child: BenefitCard(benefit: benefit),
                    ),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBenefitsSummary() {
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
            'Your Benefits Summary',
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
              _buildSummaryStat('Active', benefitsList.length.toString()),
              _buildSummaryStat('Used', '3'),
              _buildSummaryStat('Savings', '\$1,250'),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildSummaryStat(String label, String value) {
    return Column(
      children: [
        Text(
          value,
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

  void _showFilterDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Filter Benefits'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              _buildFilterOption('All', true),
              _buildFilterOption('Health', false),
              _buildFilterOption('Vehicle', false),
              _buildFilterOption('Travel', false),
              _buildFilterOption('Lifestyle', false),
              _buildFilterOption('Discount', false),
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

// --- Reusable Widget for a single Benefit Card ---
class BenefitCard extends StatelessWidget {
  final Benefit benefit;

  const BenefitCard({
    super.key,
    required this.benefit,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            spreadRadius: 5,
          )
        ],
      ),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => BenefitDetailScreen(benefit: benefit)),
          );
        },
        borderRadius: BorderRadius.circular(20),
        child: Padding(
          padding: const EdgeInsets.all(9.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: benefit.iconBackgroundColor,
                      borderRadius: BorderRadius.circular(15),
                    ),
                    child: FaIcon(benefit.icon, color: benefit.iconColor, size: 24),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          benefit.title,
                          style: GoogleFonts.poppins(
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          benefit.category,
                          style: GoogleFonts.poppins(
                            color: Colors.grey.shade600,
                            fontSize: 12,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Text(
                benefit.description,
                style: GoogleFonts.poppins(
                  color: Colors.grey.shade700,
                  fontSize: 14,
                  height: 1.4,
                ),
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.end,
                children: [
                  Text(
                    'Learn More',
                    style: GoogleFonts.poppins(
                      color: Theme.of(context).primaryColor,
                      fontWeight: FontWeight.w500,
                      fontSize: 14,
                    ),
                  ),
                  const SizedBox(width: 4),
                  Icon(
                    Icons.arrow_forward_ios,
                    color: Theme.of(context).primaryColor,
                    size: 16,
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// --- Benefit Detail Screen ---
class BenefitDetailScreen extends StatelessWidget {
  final Benefit benefit;

  const BenefitDetailScreen({super.key, required this.benefit});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(benefit.title),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Benefit Header
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: benefit.iconBackgroundColor,
                borderRadius: BorderRadius.circular(16),
              ),
              child: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      shape: BoxShape.circle,
                    ),
                    child: FaIcon(benefit.icon, color: benefit.iconColor, size: 30),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          benefit.title,
                          style: GoogleFonts.poppins(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          benefit.category,
                          style: GoogleFonts.poppins(
                            color: Colors.grey.shade700,
                            fontSize: 14,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            // Detailed Description
            Text(
              'Overview',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              benefit.detailedDescription,
              style: GoogleFonts.poppins(
                fontSize: 16,
                height: 1.5,
                color: Colors.grey.shade700,
              ),
            ),
            const SizedBox(height: 24),
            // Key Features
            Text(
              'Key Features',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            ...benefit.keyFeatures.map((feature) => Padding(
              padding: const EdgeInsets.only(bottom: 8.0),
              child: Row(
                children: [
                  const Icon(Icons.check_circle, color: Colors.green, size: 16),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      feature,
                      style: GoogleFonts.poppins(
                        fontSize: 16,
                      ),
                    ),
                  ),
                ],
              ),
            )),
            const SizedBox(height: 24),
            // How to Use
            Text(
              'How to Use',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.grey.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                benefit.howToUse,
                style: GoogleFonts.poppins(
                  fontSize: 16,
                  height: 1.5,
                ),
              ),
            ),
            const SizedBox(height: 24),
            // Availability
            Text(
              'Availability',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.blue.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Row(
                children: [
                  const Icon(Icons.access_time, color: Colors.blue),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      benefit.availability,
                      style: GoogleFonts.poppins(
                        fontSize: 16,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            // Terms
            Text(
              'Terms & Conditions',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.grey.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                benefit.terms,
                style: GoogleFonts.poppins(
                  fontSize: 16,
                  height: 1.5,
                ),
              ),
            ),
            const SizedBox(height: 32),
            // Action Button
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Activating ${benefit.title}...'),
                      backgroundColor: benefit.iconColor,
                    ),
                  );
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: benefit.iconColor,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: Text(
                  'Activate Benefit',
                  style: GoogleFonts.poppins(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}