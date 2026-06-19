import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';

// --- Data Model for a Premium Plan ---
class PremiumPlan {
  final String logoUrl;
  final String planName;
  final String coverageType;
  final int rating;
  final int price;
  final List<String> features;
  final List<String> userImageUrls;
  final String description;
  final String coverageAmount;
  final String deductible;
  final String coPay;
  final String network;
  final String prescriptionCoverage;
  final String outOfPocketMax;
  final String planType;
  final Color primaryColor;

  const PremiumPlan({
    required this.logoUrl,
    required this.planName,
    required this.coverageType,
    required this.rating,
    required this.price,
    required this.features,
    required this.userImageUrls,
    required this.description,
    required this.coverageAmount,
    required this.deductible,
    required this.coPay,
    required this.network,
    required this.prescriptionCoverage,
    required this.outOfPocketMax,
    required this.planType,
    required this.primaryColor,
  });
}

// --- The Main Screen Widget ---
class ComparePremiumsPage extends StatefulWidget {
  const ComparePremiumsPage({super.key});

  @override
  State<ComparePremiumsPage> createState() => ComparePremiumsPageState();
}

class ComparePremiumsPageState extends State<ComparePremiumsPage> with TickerProviderStateMixin {
  late AnimationController _fadeController;
  late AnimationController _slideController;
  late Animation<double> _fadeAnimation;
  late Animation<Offset> _slideAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );

    _slideController = AnimationController(
      duration: const Duration(milliseconds: 1000),
      vsync: this,
    );

    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: Curves.easeInOut),
    );

    _slideAnimation = Tween<Offset>(
      begin: const Offset(0, 0.3),
      end: Offset.zero,
    ).animate(
      CurvedAnimation(parent: _slideController, curve: Curves.elasticOut),
    );

    _fadeController.forward();
    _slideController.forward();
  }

  @override
  void dispose() {
    _fadeController.dispose();
    _slideController.dispose();
    super.dispose();
  }

  // --- Dummy Data Source ---
  final List<PremiumPlan> premiumPlans = const [
    PremiumPlan(
      logoUrl: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSd9K20XQYf7lwEJmGCSy_TTzzQQe8FKk6g-w&s', // Cigna SVG
      planName: 'Multi Star Family Health',
      coverageType: 'Comprehensive Coverage',
      rating: 5,
      price: 45,
      features: ['Quick Claims', 'Less Paperwork', '2000+ Partner Hospitals', '24/7 Support'],
      userImageUrls: [
        'https://randomuser.me/api/portraits/women/68.jpg',
        'https://randomuser.me/api/portraits/men/32.jpg',
        'https://randomuser.me/api/portraits/men/45.jpg',
      ],
      description: 'Comprehensive health coverage for your entire family with extensive benefits and nationwide network.',
      coverageAmount: '\$1,000,000',
      deductible: '\$1,000',
      coPay: '\$25',
      network: 'Nationwide PPO',
      prescriptionCoverage: 'Tier 1-4 drugs covered',
      outOfPocketMax: '\$6,000',
      planType: 'HMO',
      primaryColor: Color(0xFF4285F4),
    ),
    PremiumPlan(
      logoUrl: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFW9JUwVHtZEHfubTMb4G8NNzhilnIjZqGSg&s', // Aetna SVG
      planName: 'Premium Plus Plan',
      coverageType: 'Full Coverage',
      rating: 4,
      price: 55,
      features: ['Dental Included', 'Vision Care', '24/7 Support', 'Lower Deductible'],
      userImageUrls: [
        'https://randomuser.me/api/portraits/women/44.jpg',
        'https://randomuser.me/api/portraits/men/60.jpg',
        'https://randomuser.me/api/portraits/women/33.jpg',
      ],
      description: 'Premium health plan with dental and vision included, plus lower deductible for your peace of mind.',
      coverageAmount: '\$2,000,000',
      deductible: '\$500',
      coPay: '\$20',
      network: 'National PPO',
      prescriptionCoverage: 'All tiers covered',
      outOfPocketMax: '\$5,000',
      planType: 'PPO',
      primaryColor: Color(0xFFEA4335),
    ),
    PremiumPlan(
      logoUrl: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcdRJUvlYg35KosH95l02OqZIOYRVAeBDPUw&s',
      planName: 'Gold Standard Plan',
      coverageType: 'Premium Coverage',
      rating: 5,
      price: 65,
      features: ['No Deductible', 'Worldwide Coverage', 'Priority Service', 'Executive Health'],
      userImageUrls: [
        'https://randomuser.me/api/portraits/women/65.jpg',
        'https://randomuser.me/api/portraits/men/75.jpg',
        'https://randomuser.me/api/portraits/women/22.jpg',
      ],
      description: 'Our most premium plan with no deductible, worldwide coverage, and priority service for all your health needs.',
      coverageAmount: 'Unlimited',
      deductible: '\$0',
      coPay: '\$0',
      network: 'Global Network',
      prescriptionCoverage: 'All drugs covered',
      outOfPocketMax: '\$0',
      planType: 'Premium PPO',
      primaryColor: Color(0xFFFBBC05),
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: Color(0xFFF9F5F3),
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(40),
        child: Scaffold(
          backgroundColor: Colors.white,
          body: FadeTransition(
            opacity: _fadeAnimation,
            child: SingleChildScrollView(
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: Column(
                  children: [
                    const SizedBox(height: 40),
                    const CustomAppBar(),
                    const SizedBox(height: 20),
                    const InfoHeader(),
                    const SizedBox(height: 1),
                    ListView.separated(
                      physics: const NeverScrollableScrollPhysics(),
                      shrinkWrap: true,
                      itemCount: premiumPlans.length,
                      itemBuilder: (context, index) {
                        return SlideTransition(
                          position: _slideAnimation,
                          child: AnimatedContainer(
                            duration: const Duration(milliseconds: 300),
                            curve: Curves.easeInOut,
                            child: PremiumCard(plan: premiumPlans[index]),
                          ),
                        );
                      },
                      separatorBuilder: (context, index) => const SizedBox(height: 10),
                    ),
                    const SizedBox(height: 14),
                    const ReferralCard(),
                    const SizedBox(height: 20),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}

// --- Reusable Widgets ---

class CustomAppBar extends StatelessWidget {
  const CustomAppBar({super.key});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        BackButton(),
        Text(
          'Compare Premiums',
          style: GoogleFonts.poppins(
            fontSize: 18,
            fontWeight: FontWeight.bold,
            color: Colors.black,
          ),
        ),
        Container(
          padding: const EdgeInsets.all(8),
          decoration: BoxDecoration(
            shape: BoxShape.circle,
            border: Border.all(color: Colors.grey.shade300, width: 1.5),
          ),
          child: const FaIcon(FontAwesomeIcons.filter, size: 18, color: Colors.black),
        ),
      ],
    );
  }
}

class InfoHeader extends StatelessWidget {
  const InfoHeader({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.grey.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        children: [
          const FaIcon(FontAwesomeIcons.circleInfo, color: Colors.blue, size: 20),
          const SizedBox(width: 12),
          const Expanded(
            child: Text(
              'Showing 3 of 56 health insurance plans based on your requirements',
              style: TextStyle(color: Colors.black54, fontSize: 14, height: 1.4),
            ),
          ),
        ],
      ),
    );
  }
}

class PremiumCard extends StatelessWidget {
  final PremiumPlan plan;
  const PremiumCard({super.key, required this.plan});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(25),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 20,
            spreadRadius: 5,
          )
        ],
        border: Border.all(color: plan.primaryColor.withValues(alpha: 0.2), width: 1),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: plan.primaryColor.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Image.network(plan.logoUrl, height: 60, width: 80),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    RatingStars(rating: plan.rating, color: plan.primaryColor),
                    const SizedBox(height: 4),
                    Text(plan.planName, style: GoogleFonts.poppins(fontWeight: FontWeight.bold, fontSize: 16)),
                    Text(plan.coverageType, style: GoogleFonts.poppins(color: Colors.grey, fontSize: 12)),
                  ],
                ),
              ),
              const SizedBox(width: 12),
              Column(
                children: [
                  Text(
                    '\$${plan.price}',
                    style: GoogleFonts.poppins(
                      color: plan.primaryColor,
                      fontSize: 28,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Text('mo', style: GoogleFonts.poppins(color: Colors.grey)),
                ],
              ),
            ],
          ),
          const SizedBox(height: 16),
          Text(
            plan.description,
            style: GoogleFonts.poppins(
              color: Colors.grey.shade700,
              fontSize: 14,
              height: 1.4,
            ),
          ),
          const SizedBox(height: 16),
          FeaturesChip(features: plan.features, color: plan.primaryColor),
          const SizedBox(height: 16),
          CoverageDetails(plan: plan),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                'Explore Details',
                style: GoogleFonts.poppins(
                  fontWeight: FontWeight.bold,
                  decoration: TextDecoration.underline,
                  color: plan.primaryColor,
                ),
              ),
              StackedAvatars(imageUrls: plan.userImageUrls),
            ],
          ),
          const SizedBox(height: 16),
          _buildActionButtons(context, plan),
        ],
      ),
    );
  }

  Widget _buildActionButtons(BuildContext context, PremiumPlan plan) {
    return Row(
      children: [
        Expanded(
          child: OutlinedButton(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => PlanDetailScreen(plan: plan)),
              );
            },
            style: OutlinedButton.styleFrom(
              side: BorderSide(color: plan.primaryColor),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              padding: const EdgeInsets.symmetric(vertical: 12),
            ),
            child: Text(
              'View Details',
              style: GoogleFonts.poppins(
                color: plan.primaryColor,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
        ),
        const SizedBox(width: 12),
        Expanded(
          child: ElevatedButton(
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text('Added ${plan.planName} to cart'),
                  backgroundColor: plan.primaryColor,
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: plan.primaryColor,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              padding: const EdgeInsets.symmetric(vertical: 12),
            ),
            child: Text(
              'Add to Cart',
              style: GoogleFonts.poppins(
                color: Colors.white,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
        ),
      ],
    );
  }
}

class CoverageDetails extends StatelessWidget {
  final PremiumPlan plan;
  const CoverageDetails({super.key, required this.plan});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.grey.withValues(alpha: 0.05),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _buildCoverageItem('Coverage', plan.coverageAmount),
              _buildCoverageItem('Deductible', plan.deductible),
            ],
          ),
          const SizedBox(height: 8),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _buildCoverageItem('Co-pay', plan.coPay),
              _buildCoverageItem('Plan Type', plan.planType),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildCoverageItem(String label, String value) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: GoogleFonts.poppins(
            fontSize: 12,
            color: Colors.grey.shade600,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: GoogleFonts.poppins(
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
      ],
    );
  }
}

class RatingStars extends StatelessWidget {
  final int rating;
  final Color color;
  const RatingStars({super.key, required this.rating, required this.color});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: List.generate(
        5,
            (index) => FaIcon(
          index < rating ? FontAwesomeIcons.solidStar : FontAwesomeIcons.star,
          color: index < rating ? color : Colors.grey.shade300,
          size: 14,
        ),
      ),
    );
  }
}

class FeaturesChip extends StatelessWidget {
  final List<String> features;
  final Color color;
  const FeaturesChip({super.key, required this.features, required this.color});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(15),
      ),
      child: Wrap(
        spacing: 8,
        runSpacing: 8,
        children: features
            .map((feature) => Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: color.withValues(alpha: 0.3)),
          ),
          child: Text(
            feature,
            style: GoogleFonts.poppins(
              fontWeight: FontWeight.w500,
              fontSize: 12,
              color: color,
            ),
          ),
        ))
            .toList(),
      ),
    );
  }
}

class StackedAvatars extends StatelessWidget {
  final List<String> imageUrls;
  const StackedAvatars({super.key, required this.imageUrls});

  @override
  Widget build(BuildContext context) {
    const double overlap = 15.0;
    return SizedBox(
      height: 30,
      width: (imageUrls.length * (30 - overlap)) + overlap,
      child: Stack(
        children: List.generate(imageUrls.length, (index) {
          return Positioned(
            left: index * (30 - overlap),
            child: CircleAvatar(
              radius: 15,
              backgroundColor: Colors.white,
              child: CircleAvatar(
                radius: 13,
                backgroundImage: NetworkImage(imageUrls[index]),
              ),
            ),
          );
        }),
      ),
    );
  }
}

class ReferralCard extends StatelessWidget {
  const ReferralCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
      decoration: BoxDecoration(
        color: const Color(0xFFE8F5E9),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: const Color(0xFF81C784).withValues(alpha: 0.3)),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: const Color(0xFF81C784).withValues(alpha: 0.2),
              shape: BoxShape.circle,
            ),
            child: const FaIcon(
              FontAwesomeIcons.gift,
              color: Color(0xFF388E3C),
              size: 24,
            ),
          ),
          const SizedBox(width: 16),
          const Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Refer friends & earn rewards',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                SizedBox(height: 4),
                Text(
                  'Get a free month for each friend who signs up',
                  style: TextStyle(
                    fontSize: 14,
                    color: Colors.black54,
                  ),
                ),
              ],
            ),
          ),
          const FaIcon(
            FontAwesomeIcons.chevronRight,
            color: Color(0xFF388E3C),
          ),
        ],
      ),
    );
  }
}

// A simple PlanDetailScreen for navigation
class PlanDetailScreen extends StatelessWidget {
  final PremiumPlan plan;
  const PlanDetailScreen({super.key, required this.plan});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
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
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: plan.primaryColor.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(16),
              ),
              child: SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  children: [
                    Image.network(plan.logoUrl, height: 80, width: 100),
                    const SizedBox(width: 16),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          plan.planName,
                          style: GoogleFonts.poppins(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        Text(
                          plan.coverageType,
                          style: GoogleFonts.poppins(
                            color: Colors.grey.shade600,
                          ),
                        ),
                        const SizedBox(height: 8),
                        Text(
                          '\$${plan.price}/mo',
                          style: GoogleFonts.poppins(
                            fontSize: 24,
                            fontWeight: FontWeight.bold,
                            color: plan.primaryColor,
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Plan Details',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            Text(
              plan.description,
              style: GoogleFonts.poppins(
                fontSize: 16,
                height: 1.5,
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Coverage Information',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            _buildCoverageInfo('Coverage Amount', plan.coverageAmount),
            _buildCoverageInfo('Deductible', plan.deductible),
            _buildCoverageInfo('Co-pay', plan.coPay),
            _buildCoverageInfo('Network', plan.network),
            _buildCoverageInfo('Prescription Coverage', plan.prescriptionCoverage),
            _buildCoverageInfo('Out of Pocket Max', plan.outOfPocketMax),
            _buildCoverageInfo('Plan Type', plan.planType),
            const SizedBox(height: 24),
            Text(
              'Key Features',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            ...plan.features.map((feature) => Padding(
              padding: const EdgeInsets.only(bottom: 8.0),
              child: Row(
                children: [
                  const FaIcon(
                    FontAwesomeIcons.checkCircle,
                    color: Colors.green,
                    size: 16,
                  ),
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
            const SizedBox(height: 32),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(context);
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Purchased ${plan.planName}'),
                    backgroundColor: plan.primaryColor,
                  ),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: plan.primaryColor,
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
              child: Center(
                child: Text(
                  'Purchase Plan',
                  style: GoogleFonts.poppins(
                    fontSize: 18,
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

  Widget _buildCoverageInfo(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        children: [
          Text(
            '$label:',
            style: GoogleFonts.poppins(
              fontSize: 16,
              fontWeight: FontWeight.w600,
            ),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              value,
              style: GoogleFonts.poppins(
                fontSize: 16,
              ),
            ),
          ),
        ],
      ),
    );
  }
}