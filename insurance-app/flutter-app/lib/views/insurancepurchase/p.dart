import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

// ===========================================================================
// Helper Function (As requested)
// ===========================================================================

/// Converts an opacity value (0.0 to 1.0) to an alpha value (0 to 255).
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// ===========================================================================
// App Colors
// ===========================================================================

class AppColors {
  static const Color primary = Color(0xFF0D47A1);
  static const Color secondary = Color(0xFF29B6F6);
  static const Color accent = Color(0xFFFFC107);
  static const Color textDark = Color(0xFF1E2126);
  static const Color textLight = Color(0xFF6E747A);
  static const Color white = Colors.white;
  static const Color background = Color(0xFFF4F7FC);
  static const Color success = Color(0xFF4CAF50);
  static const Color warning = Color(0xFFFF9800);
  static const Color error = Color(0xFFE53935);
}

// ===========================================================================
// Data Models
// ===========================================================================

class InsuranceCategory {
  final String title;
  final String imageUrl;
  final IconData icon;
  final Color color;

  InsuranceCategory({
    required this.title,
    required this.imageUrl,
    required this.icon,
    required this.color,
  });
}

class InsurancePlan {
  final String companyName;
  final String companyLogoUrl;
  final String planName;
  final double monthlyPremium;
  final double coverageAmount;
  final List<String> keyFeatures;
  final List<Review> reviews;

  InsurancePlan({
    required this.companyName,
    required this.companyLogoUrl,
    required this.planName,
    required this.monthlyPremium,
    required this.coverageAmount,
    required this.keyFeatures,
    required this.reviews,
  });
}

class Review {
  final String reviewerName;
  final String reviewerAvatarUrl;
  final double rating;
  final String comment;

  Review({
    required this.reviewerName,
    required this.reviewerAvatarUrl,
    required this.rating,
    required this.comment,
  });
}

class Claim {
  final String id;
  final String policyName;
  final String date;
  final double amount;
  final String status;
  final String description;

  Claim({
    required this.id,
    required this.policyName,
    required this.date,
    required this.amount,
    required this.status,
    required this.description,
  });
}

class Policy {
  final String id;
  final String name;
  final String type;
  final String coverageAmount;
  final String premium;
  final String expiryDate;
  final bool isActive;

  Policy({
    required this.id,
    required this.name,
    required this.type,
    required this.coverageAmount,
    required this.premium,
    required this.expiryDate,
    required this.isActive,
  });
}

class UserProfile {
  final String name;
  final String email;
  final String phone;
  final String address;
  final String membershipDate;
  final List<String> documents;

  UserProfile({
    required this.name,
    required this.email,
    required this.phone,
    required this.address,
    required this.membershipDate,
    required this.documents,
  });
}

// ===========================================================================
// Dummy Data with Unsplash Images
// ===========================================================================

final List<InsuranceCategory> dummyCategories = [
  InsuranceCategory(
    title: 'Health',
    imageUrl:
        'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.heartPulse,
    color: Color(0xFFE57373).withValues(alpha: 0.2),
  ),
  InsuranceCategory(
    title: 'Motor',
    imageUrl:
        'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.car,
    color: Color(0xFF64B5F6).withValues(alpha: 0.2),
  ),
  InsuranceCategory(
    title: 'Travel',
    imageUrl:
        'https://images.unsplash.com/photo-1503220317375-aaad61436b1b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.planeDeparture,
    color: Color(0xFF81C784).withValues(alpha: 0.2),
  ),
  InsuranceCategory(
    title: 'Life',
    imageUrl:
        'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.umbrella,
    color: Color(0xFFFFD54F).withValues(alpha: 0.2),
  ),
  InsuranceCategory(
    title: 'Home',
    imageUrl:
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.house,
    color: Color(0xFF9575CD).withValues(alpha: 0.2),
  ),
  InsuranceCategory(
    title: 'Business',
    imageUrl:
        'https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    icon: FontAwesomeIcons.building,
    color: Color(0xFF4DB6AC).withValues(alpha: 0.2),
  ),
];

final List<InsurancePlan> dummyHealthPlans = [
  InsurancePlan(
    companyName: 'SecureHealth',
    companyLogoUrl:
        'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    planName: 'Comprehensive Care',
    monthlyPremium: 45.50,
    coverageAmount: 500000,
    keyFeatures: [
      '100% Bill Coverage',
      '5000+ Hospitals',
      'No Room Rent Limit',
      'Free Annual Checkup',
      '24/7 Doctor Support',
    ],
    reviews: [
      Review(
        reviewerName: 'John Doe',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/men/11.jpg',
        rating: 4.5,
        comment: 'Great plan with excellent hospital coverage.',
      ),
      Review(
        reviewerName: 'Jane Smith',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/women/22.jpg',
        rating: 5.0,
        comment: 'Easy claim process. Highly recommended!',
      ),
      Review(
        reviewerName: 'Robert Johnson',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/men/33.jpg',
        rating: 4.2,
        comment: 'Good coverage for the price. Customer service is responsive.',
      ),
    ],
  ),
  InsurancePlan(
    companyName: 'LifeGuard',
    companyLogoUrl:
        'https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    planName: 'Family First',
    monthlyPremium: 65.00,
    coverageAmount: 1000000,
    keyFeatures: [
      'Covers 4 members',
      'Maternity Benefits',
      'Free Health Checkups',
      'Dental Coverage',
      'Vision Care',
    ],
    reviews: [
      Review(
        reviewerName: 'Peter Jones',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/men/44.jpg',
        rating: 4.0,
        comment: 'Good family plan, but the premium is a bit high.',
      ),
      Review(
        reviewerName: 'Emily Wilson',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/women/55.jpg',
        rating: 4.7,
        comment: 'Excellent coverage for my whole family. Worth the price.',
      ),
    ],
  ),
  InsurancePlan(
    companyName: 'MediTrust',
    companyLogoUrl:
        'https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
    planName: 'Tax Saver Pro',
    monthlyPremium: 38.99,
    coverageAmount: 300000,
    keyFeatures: [
      'Tax Benefits',
      'Daily Hospital Cash',
      'OPD Cover',
      'Pre-existing Diseases',
      'No Co-payment',
    ],
    reviews: [
      Review(
        reviewerName: 'Susan Williams',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/women/66.jpg',
        rating: 4.8,
        comment: 'Perfect for saving tax and getting good coverage.',
      ),
      Review(
        reviewerName: 'Michael Brown',
        reviewerAvatarUrl: 'https://randomuser.me/api/portraits/men/77.jpg',
        rating: 4.3,
        comment: 'Great tax benefits. The coverage is decent for the premium.',
      ),
    ],
  ),
];

final List<Claim> dummyClaims = [
  Claim(
    id: 'CLM-001',
    policyName: 'Comprehensive Health Insurance',
    date: '2023-05-15',
    amount: 1250.00,
    status: 'Approved',
    description: 'Hospitalization for appendicitis surgery',
  ),
  Claim(
    id: 'CLM-002',
    policyName: 'Motor Vehicle Insurance',
    date: '2023-06-20',
    amount: 850.00,
    status: 'Pending',
    description: 'Car repair after minor accident',
  ),
  Claim(
    id: 'CLM-003',
    policyName: 'Travel Insurance',
    date: '2023-07-10',
    amount: 320.00,
    status: 'Rejected',
    description: 'Lost baggage during international flight',
  ),
  Claim(
    id: 'CLM-004',
    policyName: 'Comprehensive Health Insurance',
    date: '2023-08-05',
    amount: 450.00,
    status: 'Approved',
    description: 'Dental treatment and consultation',
  ),
];

final List<Policy> dummyPolicies = [
  Policy(
    id: 'POL-001',
    name: 'Comprehensive Health Insurance',
    type: 'Health',
    coverageAmount: '\$500,000',
    premium: '\$45.50/month',
    expiryDate: '2024-12-31',
    isActive: true,
  ),
  Policy(
    id: 'POL-002',
    name: 'Motor Vehicle Insurance',
    type: 'Auto',
    coverageAmount: '\$100,000',
    premium: '\$65.00/month',
    expiryDate: '2024-09-15',
    isActive: true,
  ),
  Policy(
    id: 'POL-003',
    name: 'Travel Insurance',
    type: 'Travel',
    coverageAmount: '\$250,000',
    premium: '\$25.00/trip',
    expiryDate: '2023-12-31',
    isActive: false,
  ),
  Policy(
    id: 'POL-004',
    name: 'Home Insurance',
    type: 'Property',
    coverageAmount: '\$750,000',
    premium: '\$85.00/month',
    expiryDate: '2025-03-20',
    isActive: true,
  ),
];

final UserProfile userProfile = UserProfile(
  name: 'Alex Johnson',
  email: 'alex.johnson@example.com',
  phone: '+1 (555) 123-4567',
  address: '123 Main Street, New York, NY 10001',
  membershipDate: '2020-03-15',
  documents: [
    'Driver License',
    'Passport',
    'Birth Certificate',
    'Medical Records',
    'Previous Insurance Policies',
  ],
);

// ===========================================================================
// Screen 1: Insurance Purchase Screen
// ===========================================================================

class InsurancePurchaseScreen extends StatelessWidget {
  const InsurancePurchaseScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        leading: BackButton(),
        title: SingleChildScrollView(
          scrollDirection: Axis.horizontal,
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Hello, Alex!',
                    style: TextStyle(
                      fontSize: 28,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textDark,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Find the best insurance plan for you.',
                    style: TextStyle(fontSize: 16, color: AppColors.textLight),
                  ),
                ],
              ),
              GestureDetector(
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (_) => ProfileScreen()),
                  );
                },
                child: Hero(
                  tag: 'profilePicture',
                  child: CircleAvatar(
                    radius: 30,
                    backgroundImage: NetworkImage(
                      'https://randomuser.me/api/portraits/men/85.jpg',
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SizedBox(height: 1),
              Text(
                'Browse Plans',
                style: TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.bold,
                  color: AppColors.textDark,
                ),
              ),
              const SizedBox(height: 10),
              _buildCategoryGrid(context),
              const SizedBox(height: 10),
              SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Popular Health Plans',
                      style: TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textDark,
                      ),
                    ),
                    TextButton(
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) =>
                                ComparisonScreen(plans: dummyHealthPlans),
                          ),
                        );
                      },
                      child: Text('Compare All'),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 10),
              _buildPopularPlansList(context),
              const SizedBox(height: 8),
              _buildQuickActions(context),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildCategoryGrid(BuildContext context) {
    return GridView.builder(
      shrinkWrap: true,
      physics: NeverScrollableScrollPhysics(),
      gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 2,
        crossAxisSpacing: 3,
        mainAxisSpacing: 3,
        childAspectRatio: 1.9,
      ),
      itemCount: dummyCategories.length,
      itemBuilder: (context, index) {
        final category = dummyCategories[index];
        return AnimatedContainer(
          duration: Duration(milliseconds: 300),
          curve: Curves.easeInOut,
          child: CategoryCard(category: category),
        );
      },
    );
  }

  Widget _buildPopularPlansList(BuildContext context) {
    return ListView.builder(
      padding: EdgeInsets.zero,
      shrinkWrap: true,
      physics: NeverScrollableScrollPhysics(),
      itemCount: dummyHealthPlans.length,
      itemBuilder: (context, index) {
        final plan = dummyHealthPlans[index];
        return AnimatedContainer(
          duration: Duration(milliseconds: 300 + (index * 100)),
          curve: Curves.easeInOut,
          child: Padding(
            padding: const EdgeInsets.only(bottom: 6.0),
            child: PlanCard(
              plan: plan,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (_) => PlanDetailsScreen(plan: plan),
                  ),
                );
              },
            ),
          ),
        );
      },
    );
  }

  Widget _buildQuickActions(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          'Quick Actions',
          style: TextStyle(
            fontSize: 22,
            fontWeight: FontWeight.bold,
            color: AppColors.textDark,
          ),
        ),
        const SizedBox(height: 10),
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
          children: [
            _buildActionButton(
              context,
              icon: FontAwesomeIcons.fileLines,
              label: 'My Claims',
              color: AppColors.primary,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => ClaimsScreen()),
                );
              },
            ),
            _buildActionButton(
              context,
              icon: FontAwesomeIcons.shieldHalved,
              label: 'My Policies',
              color: AppColors.secondary,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => PoliciesScreen()),
                );
              },
            ),
            _buildActionButton(
              context,
              icon: FontAwesomeIcons.user,
              label: 'My Profile',
              color: AppColors.accent,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => ProfileScreen()),
                );
              },
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildActionButton(
    BuildContext context, {
    required IconData icon,
    required String label,
    required Color color,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: Duration(milliseconds: 200),
        curve: Curves.easeInOut,
        padding: EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: AppColors.white,
          borderRadius: BorderRadius.circular(12),
          boxShadow: [
            BoxShadow(
              color: Colors.grey.withValues(alpha: 0.1),
              blurRadius: 5,
              spreadRadius: 1,
            ),
          ],
        ),
        child: Column(
          children: [
            Container(
              padding: EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: color.withValues(alpha: 0.1),
                shape: BoxShape.circle,
              ),
              child: FaIcon(icon, color: color, size: 24),
            ),
            SizedBox(height: 8),
            Text(
              label,
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// ===========================================================================
// Screen 2: Plan Details Screen
// ===========================================================================

class PlanDetailsScreen extends StatelessWidget {
  final InsurancePlan plan;

  const PlanDetailsScreen({super.key, required this.plan});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Plan Details'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildPlanHeader(),
            const SizedBox(height: 24),
            _buildSectionTitle('Key Features'),
            _buildKeyFeatures(),
            const SizedBox(height: 24),
            _buildSectionTitle('Coverage Details'),
            _buildCoverageDetails(),
            const SizedBox(height: 24),
            _buildSectionTitle('Customer Reviews'),
            _buildReviewsList(),
          ],
        ),
      ),
      bottomNavigationBar: _buildQuoteButton(context),
    );
  }

  Widget _buildPlanHeader() {
    return Card(
      color: AppColors.white,
      elevation: 4,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Row(
              children: [
                Image.network(plan.companyLogoUrl, width: 40, height: 40),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        plan.companyName,
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textDark,
                        ),
                      ),
                      Text(
                        plan.planName,
                        style: TextStyle(
                          fontSize: 14,
                          color: AppColors.textLight,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 20),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceAround,
              children: [
                _buildHeaderInfo(
                  'Premium',
                  '\$${plan.monthlyPremium.toStringAsFixed(2)}/mo',
                ),
                _buildHeaderInfo(
                  'Coverage',
                  '\$${(plan.coverageAmount / 1000).toStringAsFixed(0)}K',
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeaderInfo(String title, String value) {
    return Column(
      children: [
        Text(title, style: TextStyle(color: AppColors.textLight, fontSize: 14)),
        const SizedBox(height: 4),
        AnimatedContainer(
          duration: Duration(milliseconds: 500),
          curve: Curves.elasticOut,
          child: Text(
            value,
            style: TextStyle(
              color: AppColors.primary,
              fontSize: 20,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildKeyFeatures() {
    return Wrap(
      spacing: 8.0,
      runSpacing: 8.0,
      children: plan.keyFeatures
          .map(
            (feature) => Chip(
              avatar: Icon(
                FontAwesomeIcons.circleCheck,
                color: AppColors.secondary,
                size: 16,
              ),
              label: Text(feature),
              backgroundColor: AppColors.secondary.withValues(alpha: 0.1),
              labelStyle: TextStyle(
                color: AppColors.secondary,
                fontWeight: FontWeight.w500,
              ),
              padding: EdgeInsets.symmetric(horizontal: 8, vertical: 6),
            ),
          )
          .toList(),
    );
  }

  Widget _buildCoverageDetails() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildCoverageRow(
              'Hospitalization',
              'Up to \$${plan.coverageAmount}',
            ),
            _buildCoverageRow('Ambulance', 'Up to \$2,000'),
            _buildCoverageRow('Day Care Procedures', 'Up to \$50,000'),
            _buildCoverageRow('Domiciliary Hospitalization', 'Up to \$10,000'),
            _buildCoverageRow('Organ Donor', 'Up to \$200,000'),
          ],
        ),
      ),
    );
  }

  Widget _buildCoverageRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(title, style: TextStyle(color: AppColors.textLight)),
          Text(
            value,
            style: TextStyle(
              fontWeight: FontWeight.bold,
              color: AppColors.primary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildReviewsList() {
    return ListView.separated(
      shrinkWrap: true,
      physics: NeverScrollableScrollPhysics(),
      itemCount: plan.reviews.length,
      separatorBuilder: (context, index) => Divider(height: 24),
      itemBuilder: (context, index) {
        final review = plan.reviews[index];
        return AnimatedContainer(
          duration: Duration(milliseconds: 300 + (index * 100)),
          curve: Curves.easeInOut,
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              CircleAvatar(
                backgroundImage: NetworkImage(review.reviewerAvatarUrl),
                radius: 24,
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          review.reviewerName,
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                        Row(
                          children: [
                            Icon(
                              FontAwesomeIcons.solidStar,
                              color: AppColors.accent,
                              size: 14,
                            ),
                            const SizedBox(width: 4),
                            Text(
                              review.rating.toString(),
                              style: TextStyle(fontWeight: FontWeight.bold),
                            ),
                          ],
                        ),
                      ],
                    ),
                    const SizedBox(height: 4),
                    Text(
                      review.comment,
                      style: TextStyle(color: AppColors.textLight),
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildQuoteButton(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      color: AppColors.white,
      child: ElevatedButton.icon(
        icon: Icon(FontAwesomeIcons.fileInvoiceDollar, color: AppColors.white),
        label: Text(
          'Get Instant Quote',
          style: TextStyle(fontSize: 18, color: AppColors.white),
        ),
        onPressed: () {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Your quote request has been submitted!'),
              backgroundColor: AppColors.primary,
            ),
          );
        },
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.primary,
          padding: EdgeInsets.symmetric(vertical: 16),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
        ),
      ),
    );
  }
}

// ===========================================================================
// Screen 3: Comparison Screen
// ===========================================================================

class ComparisonScreen extends StatelessWidget {
  final List<InsurancePlan> plans;

  const ComparisonScreen({super.key, required this.plans});

  @override
  Widget build(BuildContext context) {
    final allFeatures = plans.expand((p) => p.keyFeatures).toSet().toList();

    return Scaffold(
      appBar: AppBar(
        title: Text('Compare Plans'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        child: SingleChildScrollView(
          scrollDirection: Axis.vertical,
          padding: const EdgeInsets.all(16.0),
          child: DataTable(
            headingRowHeight: 120,
            columnSpacing: 50.0,
            decoration: BoxDecoration(
              border: Border.all(color: Colors.grey.shade300, width: 1),
              borderRadius: BorderRadius.circular(12),
            ),
            columns: [
              DataColumn(
                label: Text(
                  'Feature',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                ),
              ),
              ...plans.map(
                (plan) => DataColumn(label: _buildPlanHeaderCell(plan)),
              ),
            ],
            rows: [
              _buildDataRow(
                'Premium',
                plans
                    .map((p) => '\$${p.monthlyPremium.toStringAsFixed(2)}/mo')
                    .toList(),
              ),
              _buildDataRow(
                'Coverage',
                plans
                    .map(
                      (p) =>
                          '\$${(p.coverageAmount / 1000).toStringAsFixed(0)}K',
                    )
                    .toList(),
              ),
              ...allFeatures.map((feature) {
                return _buildFeatureRow(feature, plans);
              }),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPlanHeaderCell(InsurancePlan plan) {
    return Column(
      children: [
        Image.network(plan.companyLogoUrl, width: 30, height: 30),
        SizedBox(height: 4),
        Text(
          plan.planName,
          style: TextStyle(fontWeight: FontWeight.bold),
          textAlign: TextAlign.center,
        ),
        SizedBox(height: 8),
        ElevatedButton(
          onPressed: () {},
          style: ElevatedButton.styleFrom(
            backgroundColor: AppColors.secondary,
            padding: EdgeInsets.symmetric(horizontal: 20),
          ),
          child: Text('Select', style: TextStyle(color: AppColors.white)),
        ),
      ],
    );
  }

  DataRow _buildDataRow(String title, List<String> values) {
    return DataRow(
      cells: [
        DataCell(
          Text(
            title,
            style: TextStyle(
              fontWeight: FontWeight.w600,
              color: AppColors.textLight,
            ),
          ),
        ),
        ...values.map(
          (value) => DataCell(
            Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.bold,
                color: AppColors.primary,
              ),
            ),
          ),
        ),
      ],
    );
  }

  DataRow _buildFeatureRow(String feature, List<InsurancePlan> plans) {
    return DataRow(
      cells: [
        DataCell(Text(feature, style: TextStyle(color: AppColors.textLight))),
        ...plans.map((plan) {
          final hasFeature = plan.keyFeatures.contains(feature);
          return DataCell(
            Center(
              child: hasFeature
                  ? Icon(
                      FontAwesomeIcons.solidCircleCheck,
                      color: Colors.green,
                      size: 20,
                    )
                  : Icon(
                      FontAwesomeIcons.solidCircleXmark,
                      color: Colors.red.shade300,
                      size: 20,
                    ),
            ),
          );
        }),
      ],
    );
  }
}

// ===========================================================================
// Screen 4: Claims Screen
// ===========================================================================

class ClaimsScreen extends StatelessWidget {
  const ClaimsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('My Claims'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
        actions: [
          IconButton(
            icon: Icon(FontAwesomeIcons.plus),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => NewClaimScreen()),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          _buildClaimsSummary(),
          Expanded(child: _buildClaimsList()),
        ],
      ),
    );
  }

  Widget _buildClaimsSummary() {
    int approved = dummyClaims.where((c) => c.status == 'Approved').length;
    int pending = dummyClaims.where((c) => c.status == 'Pending').length;
    int rejected = dummyClaims.where((c) => c.status == 'Rejected').length;

    return Container(
      padding: EdgeInsets.all(12),
      child: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceAround,
          children: [
            _buildSummaryCard(
              'Total',
              dummyClaims.length.toString(),
              AppColors.primary,
            ),
            _buildSummaryCard(
              'Approved',
              approved.toString(),
              AppColors.success,
            ),
            _buildSummaryCard('Pending', pending.toString(), AppColors.warning),
            _buildSummaryCard('Rejected', rejected.toString(), AppColors.error),
          ],
        ),
      ),
    );
  }

  Widget _buildSummaryCard(String title, String value, Color color) {
    return AnimatedContainer(
      margin: EdgeInsets.only(right: 7),

      duration: Duration(milliseconds: 500),
      curve: Curves.easeInOut,
      padding: EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 5,
            spreadRadius: 1,
          ),
        ],
      ),
      child: Column(
        children: [
          Text(
            title,
            style: TextStyle(fontSize: 14, color: AppColors.textLight),
          ),
          SizedBox(height: 8),
          Text(
            value,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildClaimsList() {
    return ListView.builder(
      padding: EdgeInsets.symmetric(horizontal: 20),
      itemCount: dummyClaims.length,
      itemBuilder: (context, index) {
        final claim = dummyClaims[index];
        return AnimatedContainer(
          duration: Duration(milliseconds: 300 + (index * 100)),
          curve: Curves.easeInOut,
          child: Padding(
            padding: const EdgeInsets.only(bottom: 16.0),
            child: ClaimCard(
              claim: claim,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (_) => ClaimDetailsScreen(claim: claim),
                  ),
                );
              },
            ),
          ),
        );
      },
    );
  }
}

// ===========================================================================
// Screen 5: Claim Details Screen
// ===========================================================================

class ClaimDetailsScreen extends StatelessWidget {
  final Claim claim;

  const ClaimDetailsScreen({super.key, required this.claim});

  @override
  Widget build(BuildContext context) {
    Color statusColor;
    IconData statusIcon;

    switch (claim.status) {
      case 'Approved':
        statusColor = AppColors.success;
        statusIcon = FontAwesomeIcons.checkCircle;
        break;
      case 'Pending':
        statusColor = AppColors.warning;
        statusIcon = FontAwesomeIcons.clock;
        break;
      case 'Rejected':
        statusColor = AppColors.error;
        statusIcon = FontAwesomeIcons.xmarkCircle;
        break;
      default:
        statusColor = AppColors.textLight;
        statusIcon = FontAwesomeIcons.questionCircle;
    }

    return Scaffold(
      appBar: AppBar(
        title: Text('Claim Details'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildClaimHeader(statusColor, statusIcon),
            const SizedBox(height: 24),
            _buildSectionTitle('Claim Information'),
            _buildClaimInfo(),
            const SizedBox(height: 24),
            _buildSectionTitle('Documents'),
            _buildDocumentsList(),
            const SizedBox(height: 24),
            _buildSectionTitle('Timeline'),
            _buildTimeline(),
          ],
        ),
      ),
      bottomNavigationBar: _buildActionButtons(context),
    );
  }

  Widget _buildClaimHeader(Color statusColor, IconData statusIcon) {
    return Card(
      color: AppColors.white,
      elevation: 4,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Row(
              children: [
                Container(
                  padding: EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: statusColor.withValues(alpha: 0.1),
                    shape: BoxShape.circle,
                  ),
                  child: FaIcon(statusIcon, color: statusColor, size: 24),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        claim.policyName,
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textDark,
                        ),
                      ),
                      Text(
                        'Claim ID: ${claim.id}',
                        style: TextStyle(
                          fontSize: 14,
                          color: AppColors.textLight,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                _buildHeaderInfo(
                  'Amount',
                  '\$${claim.amount.toStringAsFixed(2)}',
                ),
                _buildHeaderInfo('Status', claim.status, statusColor),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeaderInfo(String title, String value, [Color? color]) {
    return Column(
      children: [
        Text(title, style: TextStyle(color: AppColors.textLight, fontSize: 14)),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            color: color ?? AppColors.primary,
            fontSize: 18,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildClaimInfo() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow('Date Filed', claim.date),
            _buildInfoRow('Description', claim.description),
            _buildInfoRow('Policy', claim.policyName),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 100,
            child: Text(title, style: TextStyle(color: AppColors.textLight)),
          ),
          Expanded(
            child: Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDocumentsList() {
    List<String> documents = [
      'Medical Report.pdf',
      'Hospital Bill.pdf',
      'Claim Form.pdf',
      'ID Proof.pdf',
    ];

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: documents.map((doc) => _buildDocumentItem(doc)).toList(),
        ),
      ),
    );
  }

  Widget _buildDocumentItem(String document) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: AppColors.primary.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              FontAwesomeIcons.filePdf,
              color: AppColors.primary,
              size: 20,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              document,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
          Icon(FontAwesomeIcons.download, color: AppColors.textLight, size: 18),
        ],
      ),
    );
  }

  Widget _buildTimeline() {
    List<Map<String, dynamic>> timeline = [
      {'title': 'Claim Filed', 'date': claim.date, 'status': 'completed'},
      {
        'title': 'Under Review',
        'date': '2023-05-18',
        'status': claim.status == 'Approved' || claim.status == 'Rejected'
            ? 'completed'
            : 'in-progress',
      },
      {
        'title': 'Decision Made',
        'date': '2023-05-22',
        'status': claim.status == 'Approved' || claim.status == 'Rejected'
            ? 'completed'
            : 'pending',
      },
    ];

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: timeline.map((item) => _buildTimelineItem(item)).toList(),
        ),
      ),
    );
  }

  Widget _buildTimelineItem(Map<String, dynamic> item) {
    Color statusColor;
    IconData statusIcon;

    switch (item['status']) {
      case 'completed':
        statusColor = AppColors.success;
        statusIcon = FontAwesomeIcons.checkCircle;
        break;
      case 'in-progress':
        statusColor = AppColors.warning;
        statusIcon = FontAwesomeIcons.clock;
        break;
      case 'pending':
        statusColor = AppColors.textLight;
        statusIcon = FontAwesomeIcons.circle;
        break;
      default:
        statusColor = AppColors.textLight;
        statusIcon = FontAwesomeIcons.circle;
    }

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 12.0),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: statusColor.withValues(alpha: 0.1),
              shape: BoxShape.circle,
            ),
            child: FaIcon(statusIcon, color: statusColor, size: 16),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  item['title'],
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    color: AppColors.textDark,
                  ),
                ),
                Text(
                  item['date'],
                  style: TextStyle(color: AppColors.textLight, fontSize: 12),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildActionButtons(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      color: AppColors.white,
      child: Row(
        children: [
          Expanded(
            child: OutlinedButton(
              onPressed: () {
                Navigator.pop(context);
              },
              child: Text('Back to Claims'),
              style: OutlinedButton.styleFrom(
                padding: EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: ElevatedButton(
              onPressed: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Contact support initiated'),
                    backgroundColor: AppColors.primary,
                  ),
                );
              },
              child: Text('Contact Support'),
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.primary,
                padding: EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// ===========================================================================
// Screen 6: New Claim Screen
// ===========================================================================

class NewClaimScreen extends StatefulWidget {
  const NewClaimScreen({super.key});

  @override
  State<NewClaimScreen> createState() => _NewClaimScreenState();
}

class _NewClaimScreenState extends State<NewClaimScreen> {
  final _formKey = GlobalKey<FormState>();
  String? selectedPolicy;
  String claimType = 'Medical';
  DateTime incidentDate = DateTime.now();
  double claimAmount = 0.0;
  String description = '';

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('File New Claim'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildSectionTitle('Policy Information'),
              _buildPolicyDropdown(),
              const SizedBox(height: 24),
              _buildSectionTitle('Claim Details'),
              _buildClaimTypeSelector(),
              const SizedBox(height: 16),
              _buildIncidentDatePicker(),
              const SizedBox(height: 16),
              _buildAmountField(),
              const SizedBox(height: 16),
              _buildDescriptionField(),
              const SizedBox(height: 24),
              _buildSectionTitle('Supporting Documents'),
              _buildDocumentUpload(),
              const SizedBox(height: 24),
              _buildSubmitButton(),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildPolicyDropdown() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 4.0),
        child: DropdownButtonFormField<String>(
          decoration: InputDecoration(
            border: InputBorder.none,
            hintText: 'Select Policy',
          ),
          value: selectedPolicy,
          items: dummyPolicies.map((policy) {
            return DropdownMenuItem<String>(
              value: policy.id,
              child: Text(policy.name),
            );
          }).toList(),
          onChanged: (value) {
            setState(() {
              selectedPolicy = value;
            });
          },
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please select a policy';
            }
            return null;
          },
        ),
      ),
    );
  }

  Widget _buildClaimTypeSelector() {
    List<Map<String, dynamic>> claimTypes = [
      {'title': 'Medical', 'icon': FontAwesomeIcons.heartPulse},
      {'title': 'Accident', 'icon': FontAwesomeIcons.carBurst},
      {'title': 'Theft', 'icon': FontAwesomeIcons.lock},
      {'title': 'Other', 'icon': FontAwesomeIcons.ellipsis},
    ];

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            Text(
              'Claim Type',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            const SizedBox(height: 16),
            GridView.builder(
              shrinkWrap: true,
              physics: NeverScrollableScrollPhysics(),
              gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                crossAxisSpacing: 8,
                mainAxisSpacing: 8,
                childAspectRatio: 2.5,
              ),
              itemCount: claimTypes.length,
              itemBuilder: (context, index) {
                final type = claimTypes[index];
                final isSelected = claimType == type['title'];

                return GestureDetector(
                  onTap: () {
                    setState(() {
                      claimType = type['title'];
                    });
                  },
                  child: AnimatedContainer(
                    duration: Duration(milliseconds: 200),
                    curve: Curves.easeInOut,
                    padding: EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: isSelected
                          ? AppColors.primary.withValues(alpha: 0.1)
                          : AppColors.white,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(
                        color: isSelected
                            ? AppColors.primary
                            : Colors.grey.shade300,
                      ),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        FaIcon(
                          type['icon'],
                          color: isSelected
                              ? AppColors.primary
                              : AppColors.textLight,
                          size: 18,
                        ),
                        const SizedBox(width: 8),
                        Text(
                          type['title'],
                          style: TextStyle(
                            color: isSelected
                                ? AppColors.primary
                                : AppColors.textDark,
                            fontWeight: isSelected
                                ? FontWeight.bold
                                : FontWeight.normal,
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildIncidentDatePicker() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              'Incident Date',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            TextButton(
              onPressed: () async {
                final DateTime? picked = await showDatePicker(
                  context: context,
                  initialDate: incidentDate,
                  firstDate: DateTime(2020),
                  lastDate: DateTime.now(),
                );
                if (picked != null && picked != incidentDate) {
                  setState(() {
                    incidentDate = picked;
                  });
                }
              },
              child: Text(
                '${incidentDate.day}-${incidentDate.month}-${incidentDate.year}',
                style: TextStyle(color: AppColors.primary),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAmountField() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Claim Amount',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            const SizedBox(height: 8),
            TextFormField(
              decoration: InputDecoration(
                hintText: 'Enter amount',
                prefixText: '\$ ',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              keyboardType: TextInputType.numberWithOptions(decimal: true),
              validator: (value) {
                if (value == null || value.isEmpty) {
                  return 'Please enter claim amount';
                }
                if (double.tryParse(value) == null) {
                  return 'Please enter a valid amount';
                }
                return null;
              },
              onSaved: (value) {
                if (value != null) {
                  claimAmount = double.parse(value);
                }
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDescriptionField() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Description',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            const SizedBox(height: 8),
            TextFormField(
              decoration: InputDecoration(
                hintText: 'Describe the incident',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              maxLines: 4,
              validator: (value) {
                if (value == null || value.isEmpty) {
                  return 'Please provide a description';
                }
                return null;
              },
              onSaved: (value) {
                if (value != null) {
                  description = value;
                }
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDocumentUpload() {
    List<String> documents = [
      'Medical Report.pdf',
      'Hospital Bill.pdf',
      'Police Report.pdf',
    ];

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Upload Documents',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textDark,
                  ),
                ),
                ElevatedButton.icon(
                  onPressed: () {},
                  icon: Icon(FontAwesomeIcons.cloudArrowUp, size: 16),
                  label: Text('Upload'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.primary,
                    padding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            ...documents.map((doc) => _buildDocumentItem(doc)).toList(),
          ],
        ),
      ),
    );
  }

  Widget _buildDocumentItem(String document) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: AppColors.primary.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              FontAwesomeIcons.filePdf,
              color: AppColors.primary,
              size: 20,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              document,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
          IconButton(
            icon: Icon(FontAwesomeIcons.xmark, color: AppColors.error),
            onPressed: () {},
          ),
        ],
      ),
    );
  }

  Widget _buildSubmitButton() {
    return ElevatedButton(
      onPressed: () {
        if (_formKey.currentState!.validate()) {
          _formKey.currentState!.save();
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Claim submitted successfully!'),
              backgroundColor: AppColors.success,
            ),
          );
          Navigator.pop(context);
        }
      },
      child: Text(
        'Submit Claim',
        style: TextStyle(fontSize: 18, color: AppColors.white),
      ),
      style: ElevatedButton.styleFrom(
        backgroundColor: AppColors.primary,
        padding: EdgeInsets.symmetric(vertical: 16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      ),
    );
  }
}

// ===========================================================================
// Screen 7: Policies Screen
// ===========================================================================

class PoliciesScreen extends StatelessWidget {
  const PoliciesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('My Policies'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
        actions: [
          IconButton(
            icon: Icon(FontAwesomeIcons.plus),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => InsurancePurchaseScreen()),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          _buildPoliciesSummary(),
          Expanded(child: _buildPoliciesList()),
        ],
      ),
    );
  }

  Widget _buildPoliciesSummary() {
    int active = dummyPolicies.where((p) => p.isActive).length;
    int expired = dummyPolicies.where((p) => !p.isActive).length;

    return Container(
      padding: EdgeInsets.all(20),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          _buildSummaryCard(
            'Total',
            dummyPolicies.length.toString(),
            AppColors.primary,
          ),
          _buildSummaryCard('Active', active.toString(), AppColors.success),
          _buildSummaryCard('Expired', expired.toString(), AppColors.error),
        ],
      ),
    );
  }

  Widget _buildSummaryCard(String title, String value, Color color) {
    return AnimatedContainer(
      duration: Duration(milliseconds: 500),
      curve: Curves.easeInOut,
      padding: EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 5,
            spreadRadius: 1,
          ),
        ],
      ),
      child: Column(
        children: [
          Text(
            title,
            style: TextStyle(fontSize: 14, color: AppColors.textLight),
          ),
          SizedBox(height: 8),
          Text(
            value,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPoliciesList() {
    return ListView.builder(
      padding: EdgeInsets.symmetric(horizontal: 20),
      itemCount: dummyPolicies.length,
      itemBuilder: (context, index) {
        final policy = dummyPolicies[index];
        return AnimatedContainer(
          duration: Duration(milliseconds: 300 + (index * 100)),
          curve: Curves.easeInOut,
          child: Padding(
            padding: const EdgeInsets.only(bottom: 16.0),
            child: PolicyCard(
              policy: policy,
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (_) => PolicyDetailsScreen(policy: policy),
                  ),
                );
              },
            ),
          ),
        );
      },
    );
  }
}

// ===========================================================================
// Screen 8: Policy Details Screen
// ===========================================================================

class PolicyDetailsScreen extends StatelessWidget {
  final Policy policy;

  const PolicyDetailsScreen({super.key, required this.policy});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Policy Details'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildPolicyHeader(),
            const SizedBox(height: 24),
            _buildSectionTitle('Policy Information'),
            _buildPolicyInfo(),
            const SizedBox(height: 24),
            _buildSectionTitle('Coverage Details'),
            _buildCoverageDetails(),
            const SizedBox(height: 24),
            _buildSectionTitle('Premium Payment'),
            _buildPremiumPayment(),
            const SizedBox(height: 24),
            _buildSectionTitle('Related Claims'),
            _buildRelatedClaims(),
          ],
        ),
      ),
      bottomNavigationBar: _buildActionButtons(context),
    );
  }

  Widget _buildPolicyHeader() {
    return Card(
      color: AppColors.white,
      elevation: 4,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Row(
              children: [
                Container(
                  padding: EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: policy.isActive
                        ? AppColors.success.withValues(alpha: 0.1)
                        : AppColors.error.withValues(alpha: 0.1),
                    shape: BoxShape.circle,
                  ),
                  child: FaIcon(
                    policy.isActive
                        ? FontAwesomeIcons.check
                        : FontAwesomeIcons.xmark,
                    color: policy.isActive
                        ? AppColors.success
                        : AppColors.error,
                    size: 24,
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        policy.name,
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textDark,
                        ),
                      ),
                      Text(
                        policy.type,
                        style: TextStyle(
                          fontSize: 14,
                          color: AppColors.textLight,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                _buildHeaderInfo('Coverage', policy.coverageAmount),
                _buildHeaderInfo('Premium', policy.premium),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeaderInfo(String title, String value) {
    return Column(
      children: [
        Text(title, style: TextStyle(color: AppColors.textLight, fontSize: 14)),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            color: AppColors.primary,
            fontSize: 18,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildPolicyInfo() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow('Policy ID', policy.id),
            _buildInfoRow('Policy Type', policy.type),
            _buildInfoRow('Expiry Date', policy.expiryDate),
            _buildInfoRow('Status', policy.isActive ? 'Active' : 'Expired'),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 100,
            child: Text(title, style: TextStyle(color: AppColors.textLight)),
          ),
          Expanded(
            child: Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCoverageDetails() {
    List<Map<String, String>> coverage = [
      {'title': 'Hospitalization', 'value': 'Up to \$500,000'},
      {'title': 'Ambulance', 'value': 'Up to \$2,000'},
      {'title': 'Day Care Procedures', 'value': 'Up to \$50,000'},
      {'title': 'Domiciliary Hospitalization', 'value': 'Up to \$10,000'},
      {'title': 'Organ Donor', 'value': 'Up to \$200,000'},
    ];

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: coverage
              .map((item) => _buildCoverageRow(item['title']!, item['value']!))
              .toList(),
        ),
      ),
    );
  }

  Widget _buildCoverageRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(title, style: TextStyle(color: AppColors.textLight)),
          Text(
            value,
            style: TextStyle(
              fontWeight: FontWeight.bold,
              color: AppColors.primary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPremiumPayment() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Payment History',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            const SizedBox(height: 16),
            _buildPaymentRow('Jan 2023', '\$45.50', 'Paid'),
            _buildPaymentRow('Feb 2023', '\$45.50', 'Paid'),
            _buildPaymentRow('Mar 2023', '\$45.50', 'Paid'),
            _buildPaymentRow('Apr 2023', '\$45.50', 'Paid'),
            _buildPaymentRow('May 2023', '\$45.50', 'Pending'),
          ],
        ),
      ),
    );
  }

  Widget _buildPaymentRow(String month, String amount, String status) {
    Color statusColor = status == 'Paid'
        ? AppColors.success
        : AppColors.warning;

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(month, style: TextStyle(color: AppColors.textLight)),
          Text(
            amount,
            style: TextStyle(
              fontWeight: FontWeight.bold,
              color: AppColors.textDark,
            ),
          ),
          Container(
            padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
            decoration: BoxDecoration(
              color: statusColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Text(
              status,
              style: TextStyle(
                color: statusColor,
                fontSize: 12,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildRelatedClaims() {
    List<Claim> relatedClaims = dummyClaims
        .where((c) => c.policyName == policy.name)
        .toList();

    if (relatedClaims.isEmpty) {
      return Card(
        color: AppColors.white,
        elevation: 2,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Center(
            child: Text(
              'No claims filed for this policy',
              style: TextStyle(color: AppColors.textLight),
            ),
          ),
        ),
      );
    }

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: relatedClaims
              .map((claim) => _buildClaimItem(claim))
              .toList(),
        ),
      ),
    );
  }

  Widget _buildClaimItem(Claim claim) {
    Color statusColor;

    switch (claim.status) {
      case 'Approved':
        statusColor = AppColors.success;
        break;
      case 'Pending':
        statusColor = AppColors.warning;
        break;
      case 'Rejected':
        statusColor = AppColors.error;
        break;
      default:
        statusColor = AppColors.textLight;
    }

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: InkWell(
        onTap: () {
          // Navigate to claim details
        },
        borderRadius: BorderRadius.circular(8),
        child: Container(
          padding: EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: AppColors.background,
            borderRadius: BorderRadius.circular(8),
          ),
          child: Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      claim.id,
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        color: AppColors.textDark,
                      ),
                    ),
                    Text(
                      claim.date,
                      style: TextStyle(
                        color: AppColors.textLight,
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text(
                    '\$${claim.amount.toStringAsFixed(2)}',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      color: AppColors.primary,
                    ),
                  ),
                  Container(
                    padding: EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                      color: statusColor.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Text(
                      claim.status,
                      style: TextStyle(
                        color: statusColor,
                        fontSize: 10,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildActionButtons(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      color: AppColors.white,
      child: Row(
        children: [
          Expanded(
            child: OutlinedButton(
              onPressed: () {
                Navigator.pop(context);
              },
              child: Text('Back to Policies'),
              style: OutlinedButton.styleFrom(
                padding: EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: ElevatedButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => NewClaimScreen()),
                );
              },
              child: Text('File Claim'),
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.primary,
                padding: EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// ===========================================================================
// Screen 9: Profile Screen
// ===========================================================================

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('My Profile'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
        actions: [
          IconButton(
            icon: Icon(FontAwesomeIcons.penToSquare),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => EditProfileScreen()),
              );
            },
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildProfileHeader(),
            const SizedBox(height: 24),
            _buildSectionTitle('Personal Information'),
            _buildPersonalInfo(),
            const SizedBox(height: 24),
            _buildSectionTitle('Contact Information'),
            _buildContactInfo(),
            const SizedBox(height: 24),
            _buildSectionTitle('Account Information'),
            _buildAccountInfo(),
            const SizedBox(height: 24),
            _buildSectionTitle('Documents'),
            _buildDocumentsList(),
          ],
        ),
      ),
    );
  }

  Widget _buildProfileHeader() {
    return Card(
      color: AppColors.white,
      elevation: 4,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Hero(
              tag: 'profilePicture',
              child: CircleAvatar(
                radius: 50,
                backgroundImage: NetworkImage(
                  'https://randomuser.me/api/portraits/men/85.jpg',
                ),
              ),
            ),
            const SizedBox(height: 16),
            Text(
              userProfile.name,
              style: TextStyle(
                fontSize: 22,
                fontWeight: FontWeight.bold,
                color: AppColors.textDark,
              ),
            ),
            Text(
              'Member since ${userProfile.membershipDate}',
              style: TextStyle(fontSize: 14, color: AppColors.textLight),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildPersonalInfo() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow('Full Name', userProfile.name),
            _buildInfoRow('Membership Date', userProfile.membershipDate),
          ],
        ),
      ),
    );
  }

  Widget _buildContactInfo() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow('Email', userProfile.email),
            _buildInfoRow('Phone', userProfile.phone),
            _buildInfoRow('Address', userProfile.address),
          ],
        ),
      ),
    );
  }

  Widget _buildAccountInfo() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow('Account Status', 'Active'),
            _buildInfoRow('Two-Factor Authentication', 'Enabled'),
            _buildInfoRow('Email Notifications', 'Enabled'),
            _buildInfoRow('SMS Notifications', 'Disabled'),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 150,
            child: Text(title, style: TextStyle(color: AppColors.textLight)),
          ),
          Expanded(
            child: Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDocumentsList() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Uploaded Documents',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textDark,
                  ),
                ),
                ElevatedButton.icon(
                  onPressed: () {},
                  icon: Icon(FontAwesomeIcons.cloudArrowUp, size: 16),
                  label: Text('Upload'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.primary,
                    padding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            ...userProfile.documents
                .map((doc) => _buildDocumentItem(doc))
                .toList(),
          ],
        ),
      ),
    );
  }

  Widget _buildDocumentItem(String document) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: AppColors.primary.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              FontAwesomeIcons.filePdf,
              color: AppColors.primary,
              size: 20,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              document,
              style: TextStyle(
                fontWeight: FontWeight.w500,
                color: AppColors.textDark,
              ),
            ),
          ),
          Icon(FontAwesomeIcons.download, color: AppColors.textLight, size: 18),
        ],
      ),
    );
  }
}

// ===========================================================================
// Screen 10: Edit Profile Screen
// ===========================================================================

class EditProfileScreen extends StatefulWidget {
  const EditProfileScreen({super.key});

  @override
  State<EditProfileScreen> createState() => _EditProfileScreenState();
}

class _EditProfileScreenState extends State<EditProfileScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController nameController;
  late TextEditingController emailController;
  late TextEditingController phoneController;
  late TextEditingController addressController;
  bool emailNotifications = true;
  bool smsNotifications = false;
  bool twoFactorAuth = true;

  @override
  void initState() {
    super.initState();
    nameController = TextEditingController(text: userProfile.name);
    emailController = TextEditingController(text: userProfile.email);
    phoneController = TextEditingController(text: userProfile.phone);
    addressController = TextEditingController(text: userProfile.address);
  }

  @override
  void dispose() {
    nameController.dispose();
    emailController.dispose();
    phoneController.dispose();
    addressController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Edit Profile'),
        leading: IconButton(
          icon: Icon(Icons.arrow_back_ios_new_rounded),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildProfilePicture(),
              const SizedBox(height: 24),
              _buildSectionTitle('Personal Information'),
              _buildPersonalInfoForm(),
              const SizedBox(height: 24),
              _buildSectionTitle('Notification Preferences'),
              _buildNotificationPreferences(),
              const SizedBox(height: 24),
              _buildSectionTitle('Security Settings'),
              _buildSecuritySettings(),
              const SizedBox(height: 24),
              _buildSubmitButton(),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildProfilePicture() {
    return Center(
      child: Column(
        children: [
          Stack(
            children: [
              CircleAvatar(
                radius: 50,
                backgroundImage: NetworkImage(
                  'https://randomuser.me/api/portraits/men/85.jpg',
                ),
              ),
              Positioned(
                bottom: 0,
                right: 0,
                child: Container(
                  padding: EdgeInsets.all(4),
                  decoration: BoxDecoration(
                    color: AppColors.primary,
                    shape: BoxShape.circle,
                  ),
                  child: Icon(
                    FontAwesomeIcons.camera,
                    color: AppColors.white,
                    size: 16,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          TextButton(onPressed: () {}, child: Text('Change Photo')),
        ],
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.textDark,
        ),
      ),
    );
  }

  Widget _buildPersonalInfoForm() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildTextField(
              'Full Name',
              nameController,
              'Enter your full name',
            ),
            const SizedBox(height: 16),
            _buildTextField(
              'Email',
              emailController,
              'Enter your email',
              TextInputType.emailAddress,
            ),
            const SizedBox(height: 16),
            _buildTextField(
              'Phone',
              phoneController,
              'Enter your phone number',
              TextInputType.phone,
            ),
            const SizedBox(height: 16),
            _buildTextField('Address', addressController, 'Enter your address'),
          ],
        ),
      ),
    );
  }

  Widget _buildTextField(
    String label,
    TextEditingController controller,
    String hint, [
    TextInputType? keyboardType,
    int maxLines = 1,
  ]) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(
            fontWeight: FontWeight.bold,
            color: AppColors.textDark,
          ),
        ),
        const SizedBox(height: 8),
        TextFormField(
          controller: controller,
          decoration: InputDecoration(
            hintText: hint,
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
          ),
          keyboardType: keyboardType,
          maxLines: maxLines,
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please enter ${label.toLowerCase()}';
            }
            if (label == 'Email' && !value.contains('@')) {
              return 'Please enter a valid email';
            }
            return null;
          },
        ),
      ],
    );
  }

  Widget _buildNotificationPreferences() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildSwitchTile('Email Notifications', emailNotifications, (
              value,
            ) {
              setState(() {
                emailNotifications = value;
              });
            }),
            const SizedBox(height: 16),
            _buildSwitchTile('SMS Notifications', smsNotifications, (value) {
              setState(() {
                smsNotifications = value;
              });
            }),
          ],
        ),
      ),
    );
  }

  Widget _buildSwitchTile(String title, bool value, Function(bool) onChanged) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title,
          style: TextStyle(
            fontWeight: FontWeight.w500,
            color: AppColors.textDark,
          ),
        ),
        Switch(
          value: value,
          onChanged: onChanged,
          activeColor: AppColors.primary,
        ),
      ],
    );
  }

  Widget _buildSecuritySettings() {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildSwitchTile('Two-Factor Authentication', twoFactorAuth, (
              value,
            ) {
              setState(() {
                twoFactorAuth = value;
              });
            }),
            const SizedBox(height: 16),
            _buildPasswordChangeTile(),
          ],
        ),
      ),
    );
  }

  Widget _buildPasswordChangeTile() {
    return InkWell(
      onTap: () {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Password change initiated'),
            backgroundColor: AppColors.primary,
          ),
        );
      },
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: AppColors.background,
          borderRadius: BorderRadius.circular(8),
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Row(
              children: [
                Icon(FontAwesomeIcons.lock, color: AppColors.primary, size: 20),
                const SizedBox(width: 12),
                Text(
                  'Change Password',
                  style: TextStyle(
                    fontWeight: FontWeight.w500,
                    color: AppColors.textDark,
                  ),
                ),
              ],
            ),
            Icon(
              Icons.arrow_forward_ios_rounded,
              color: AppColors.textLight,
              size: 18,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSubmitButton() {
    return ElevatedButton(
      onPressed: () {
        if (_formKey.currentState!.validate()) {
          _formKey.currentState!.save();
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Profile updated successfully!'),
              backgroundColor: AppColors.success,
            ),
          );
          Navigator.pop(context);
        }
      },
      child: Text(
        'Save Changes',
        style: TextStyle(fontSize: 18, color: AppColors.white),
      ),
      style: ElevatedButton.styleFrom(
        backgroundColor: AppColors.primary,
        padding: EdgeInsets.symmetric(vertical: 16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      ),
    );
  }
}

// ===========================================================================
// Reusable Widgets
// ===========================================================================

class CategoryCard extends StatelessWidget {
  final InsuranceCategory category;

  const CategoryCard({super.key, required this.category});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (_) => ComparisonScreen(plans: dummyHealthPlans),
          ),
        );
      },
      borderRadius: BorderRadius.circular(16.0),
      child: Card(
        color: AppColors.white,
        elevation: 2,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16.0),
        ),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Container(
                  padding: EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: category.color,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: FaIcon(
                    category.icon,
                    color: category.color.withRed(100).withBlue(100),
                    size: 24,
                  ),
                ),
                SingleChildScrollView(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        category.title,
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textDark,
                        ),
                      ),
                      Text(
                        'View Plans',
                        style: TextStyle(
                          fontSize: 14,
                          color: AppColors.textLight,
                        ),
                      ),
                    ],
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

class PlanCard extends StatelessWidget {
  final InsurancePlan plan;
  final VoidCallback onTap;

  const PlanCard({super.key, required this.plan, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16.0)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(16.0),
        child: Padding(
          padding: const EdgeInsets.all(10.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Image.network(plan.companyLogoUrl, width: 35, height: 35),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      plan.planName,
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textDark,
                      ),
                    ),
                  ),
                  Icon(
                    Icons.arrow_forward_ios_rounded,
                    color: AppColors.textLight,
                    size: 18,
                  ),
                ],
              ),
              Divider(
                height: 24,
                thickness: 1,
                color: Colors.grey.withValues(alpha: 0.1),
              ),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildInfoColumn(
                    'Premium',
                    '\$${plan.monthlyPremium.toStringAsFixed(2)}/mo',
                    CrossAxisAlignment.start,
                  ),
                  _buildInfoColumn(
                    'Coverage',
                    '\$${(plan.coverageAmount / 1000).toStringAsFixed(0)}K',
                    CrossAxisAlignment.end,
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInfoColumn(
    String title,
    String value,
    CrossAxisAlignment alignment,
  ) {
    return Column(
      crossAxisAlignment: alignment,
      children: [
        Text(title, style: TextStyle(fontSize: 14, color: AppColors.textLight)),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.bold,
            color: AppColors.primary,
          ),
        ),
      ],
    );
  }
}

class ClaimCard extends StatelessWidget {
  final Claim claim;
  final VoidCallback onTap;

  const ClaimCard({super.key, required this.claim, required this.onTap});

  @override
  Widget build(BuildContext context) {
    Color statusColor;
    IconData statusIcon;

    switch (claim.status) {
      case 'Approved':
        statusColor = AppColors.success;
        statusIcon = FontAwesomeIcons.checkCircle;
        break;
      case 'Pending':
        statusColor = AppColors.warning;
        statusIcon = FontAwesomeIcons.clock;
        break;
      case 'Rejected':
        statusColor = AppColors.error;
        statusIcon = FontAwesomeIcons.xmarkCircle;
        break;
      default:
        statusColor = AppColors.textLight;
        statusIcon = FontAwesomeIcons.questionCircle;
    }

    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16.0)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(16.0),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              SingleChildScrollView(
                child: Row(
                  children: [
                    Container(
                      padding: EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: statusColor.withValues(alpha: 0.1),
                        shape: BoxShape.circle,
                      ),
                      child: FaIcon(statusIcon, color: statusColor, size: 20),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Text(
                        claim.policyName,
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textDark,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
              Text(
                claim.description,
                style: TextStyle(fontSize: 14, color: AppColors.textLight),
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    claim.date,
                    style: TextStyle(fontSize: 12, color: AppColors.textLight),
                  ),
                  Text(
                    '\$${claim.amount.toStringAsFixed(2)}',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: AppColors.primary,
                    ),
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

class PolicyCard extends StatelessWidget {
  final Policy policy;
  final VoidCallback onTap;

  const PolicyCard({super.key, required this.policy, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return Card(
      color: AppColors.white,
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16.0)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(16.0),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: policy.isActive
                          ? AppColors.success.withValues(alpha: 0.1)
                          : AppColors.error.withValues(alpha: 0.1),
                      shape: BoxShape.circle,
                    ),
                    child: FaIcon(
                      policy.isActive
                          ? FontAwesomeIcons.check
                          : FontAwesomeIcons.xmark,
                      color: policy.isActive
                          ? AppColors.success
                          : AppColors.error,
                      size: 20,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      policy.name,
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textDark,
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    policy.type,
                    style: TextStyle(fontSize: 14, color: AppColors.textLight),
                  ),
                  Text(
                    policy.expiryDate,
                    style: TextStyle(
                      fontSize: 12,
                      color: policy.isActive
                          ? AppColors.textLight
                          : AppColors.error,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    'Coverage: ${policy.coverageAmount}',
                    style: TextStyle(fontSize: 14, color: AppColors.textDark),
                  ),
                  Text(
                    policy.premium,
                    style: TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.bold,
                      color: AppColors.primary,
                    ),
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
