import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';

// Helper function to convert opacity to an alpha value for colors.
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// --- Data Models (for structured data) ---
class Policy {
  final String id;
  final String name;
  final String date;
  final String type;
  final String status;
  final double coverageAmount;
  final String premium;
  final String description;

  Policy({
    required this.id,
    required this.name,
    required this.date,
    required this.type,
    required this.status,
    required this.coverageAmount,
    required this.premium,
    required this.description,
  });
}

// --- Main Screen Widget ---
class ClaimAssistanceScreen extends StatefulWidget {
  const ClaimAssistanceScreen({super.key});

  @override
  State<ClaimAssistanceScreen> createState() => ClaimAssistanceScreenState();
}

class ClaimAssistanceScreenState extends State<ClaimAssistanceScreen> with TickerProviderStateMixin {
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

  // Mock data for policies
  final List<Policy> policies = [
    Policy(
      id: '1',
      name: 'Similique sunt in culpa insurance',
      date: '14 March 2021',
      type: 'Health Insurance',
      status: 'Active',
      coverageAmount: 500000,
      premium: '\$120/month',
      description: 'Comprehensive health coverage for you and your family',
    ),
    Policy(
      id: '2',
      name: 'Deserunt mollitia animi insurance',
      date: '18 March 2021',
      type: 'Vehicle Insurance',
      status: 'Active',
      coverageAmount: 100000,
      premium: '\$85/month',
      description: 'Complete vehicle protection with roadside assistance',
    ),
    Policy(
      id: '3',
      name: 'Corporis suscipit laboriosam plan',
      date: '25 April 2021',
      type: 'Home Insurance',
      status: 'Active',
      coverageAmount: 750000,
      premium: '\$95/month',
      description: 'Protect your home and belongings from unexpected events',
    ),
    Policy(
      id: '4',
      name: 'Voluptatem quia voluptas coverage',
      date: '02 June 2021',
      type: 'Life Insurance',
      status: 'Pending',
      coverageAmount: 1000000,
      premium: '\$150/month',
      description: 'Secure your family\'s financial future with life coverage',
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        leading:                       BackButton(),
        title: Text(
          'Claim Assistance',
          style: GoogleFonts.poppins(
            fontSize: 28,
            fontWeight: FontWeight.bold,
            color: const Color(0xFF2C3E50),
          ),
        ),

      ),
      body: SafeArea(
        bottom: false,
        child: Column(
          children: [
            // Header
            Padding(
              padding: const EdgeInsets.fromLTRB(24, 20, 24, 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [

                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Let\'s figure out how we can still help you.',
                    style: GoogleFonts.poppins(
                      fontSize: 16,
                      color: Colors.blueGrey[600],
                    ),
                  ),
                ],
              ),
            ),
            // Main Content Area
            Expanded(
              child: Container(
                decoration: BoxDecoration(
                  color: Colors.grey[50],
                  borderRadius: const BorderRadius.vertical(top: Radius.circular(30)),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.05),
                      blurRadius: 20,
                      spreadRadius: -10,
                      offset: const Offset(0, -10),
                    )
                  ],
                ),
                child: FadeTransition(
                  opacity: _fadeAnimation,
                  child: SingleChildScrollView(
                    child: Padding(
                      padding: const EdgeInsets.all(24.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const PlanToggleButtons(),
                          const SizedBox(height: 24),
                          SectionTitle(title: 'All Policy Details'),
                          PolicyDetailsList(policies: policies),
                          const SizedBox(height: 24),
                          const ActionLinks(),
                          const SizedBox(height: 30),
                          SectionTitle(title: 'Reviews'),
                          const ReviewsCard(),
                          const SizedBox(height: 24),
                          SectionTitle(title: 'Claim Process'),
                          const ClaimProcessCard(),
                          const SizedBox(height: 24),
                        ],
                      ),
                    ),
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

// --- Sectional and Reusable Widgets ---

class PlanToggleButtons extends StatefulWidget {
  const PlanToggleButtons({super.key});

  @override
  State<PlanToggleButtons> createState() => PlanToggleButtonsState();
}

class PlanToggleButtonsState extends State<PlanToggleButtons> with TickerProviderStateMixin {
  int _selectedIndex = 0;
  late AnimationController _controller;
  late Animation<double> _animation;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 300),
      vsync: this,
    );
    _animation = CurvedAnimation(parent: _controller, curve: Curves.easeInOut);
    _controller.forward();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: const Color(0xFF007BFF),
        borderRadius: BorderRadius.circular(30),
      ),
      child: Row(
        children: [
          Expanded(
            child: ToggleButton(
              text: 'Your plans',
              isSelected: _selectedIndex == 0,
              onTap: () {
                setState(() => _selectedIndex = 0);
                _controller.reset();
                _controller.forward();
              },
            ),
          ),
          Expanded(
            child: ToggleButton(
              text: 'Track Claims',
              isSelected: _selectedIndex == 1,
              onTap: () {
                setState(() => _selectedIndex = 1);
                _controller.reset();
                _controller.forward();
              },
            ),
          ),
        ],
      ),
    );
  }
}

class ToggleButton extends StatelessWidget {
  final String text;
  final bool isSelected;
  final VoidCallback onTap;

  const ToggleButton({
    super.key,
    required this.text,
    required this.isSelected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 300),
        curve: Curves.easeInOut,
        padding: const EdgeInsets.symmetric(vertical: 14),
        decoration: BoxDecoration(
          color: isSelected ? Colors.white : Colors.transparent,
          borderRadius: BorderRadius.circular(30),
          boxShadow: isSelected
              ? [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.1),
              blurRadius: 10,
              offset: const Offset(0, 4),
            )
          ]
              : [],
        ),
        child: Text(
          text,
          textAlign: TextAlign.center,
          style: GoogleFonts.poppins(
            fontWeight: FontWeight.w600,
            color: isSelected ? const Color(0xFF007BFF) : Colors.white,
          ),
        ),
      ),
    );
  }
}

class SectionTitle extends StatelessWidget {
  final String title;
  const SectionTitle({super.key, required this.title});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 16.0),
      child: Text(
        title,
        style: GoogleFonts.poppins(
          fontSize: 18,
          fontWeight: FontWeight.bold,
          color: const Color(0xFF2C3E50),
        ),
      ),
    );
  }
}

class PolicyDetailsList extends StatelessWidget {
  final List<Policy> policies;
  const PolicyDetailsList({super.key, required this.policies});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: policies.map((policy) {
        return Column(
          children: [
            PolicyListItem(policy: policy),
            if (policies.last != policy)
              Divider(color: Colors.grey[200], height: 1),
          ],
        );
      }).toList(),
    );
  }
}

class PolicyListItem extends StatelessWidget {
  final Policy policy;
  const PolicyListItem({super.key, required this.policy});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (context) => PolicyDetailScreen(policy: policy)),
        );
      },
      borderRadius: BorderRadius.circular(12),
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 16.0),
        child: Row(
          children: [
            Container(
              width: 12,
              height: 12,
              decoration: BoxDecoration(
                color: policy.status == 'Active' ? Colors.green : Colors.orange,
                shape: BoxShape.circle,
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    policy.name,
                    style: GoogleFonts.poppins(
                      fontWeight: FontWeight.w500,
                      color: const Color(0xFF2C3E50),
                      fontSize: 15,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    policy.type,
                    style: GoogleFonts.poppins(
                      color: Colors.grey[600],
                      fontSize: 13,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    policy.date,
                    style: GoogleFonts.poppins(
                      color: Colors.grey[600],
                      fontSize: 13,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 16),
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(
                  policy.premium,
                  style: GoogleFonts.poppins(
                    fontWeight: FontWeight.bold,
                    color: const Color(0xFF007BFF),
                    fontSize: 14,
                  ),
                ),
                const SizedBox(height: 4),
                FaIcon(
                  FontAwesomeIcons.download,
                  size: 18,
                  color: Colors.grey[500],
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

class ActionLinks extends StatelessWidget {
  const ActionLinks({super.key});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        ActionLinkCard(
          icon: FontAwesomeIcons.solidUser,
          text: 'Contact an insurer',
          iconColor: const Color(0xFF8E44AD),
          backgroundColor: const Color(0xFFF3E5F5),
          onTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (context) => const ContactInsurerScreen()),
            );
          },
        ),
        const SizedBox(height: 12),
        ActionLinkCard(
          icon: FontAwesomeIcons.fileInvoice,
          text: 'Know how to file a claim',
          iconColor: const Color(0xFF27AE60),
          backgroundColor: const Color(0xFFE8F5E9),
          onTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (context) => const FileClaimGuideScreen()),
            );
          },
        ),
      ],
    );
  }
}

class ActionLinkCard extends StatelessWidget {
  final IconData icon;
  final String text;
  final Color iconColor;
  final Color backgroundColor;
  final VoidCallback onTap;

  const ActionLinkCard({
    super.key,
    required this.icon,
    required this.text,
    required this.iconColor,
    required this.backgroundColor,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.grey.shade200),
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: backgroundColor,
                borderRadius: BorderRadius.circular(12),
              ),
              child: FaIcon(icon, color: iconColor, size: 20),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Text(
                text,
                style: GoogleFonts.poppins(
                  fontWeight: FontWeight.w600,
                  fontSize: 15,
                  color: const Color(0xFF2C3E50),
                ),
              ),
            ),
            Icon(Icons.chevron_right, color: Colors.grey[500]),
          ],
        ),
      ),
    );
  }
}

class ReviewsCard extends StatelessWidget {
  const ReviewsCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: Colors.grey.shade200),
      ),
      child: Column(
        children: [
          const Row(
            children: [
              Expanded(
                child: ReviewDetail(
                  icon: FontAwesomeIcons.google,
                  iconColor: Colors.red,
                  rating: '4.7 / 5',
                  starCount: 4.7,
                  reviewCount: '15,000+ Reviews',
                ),
              ),
              SizedBox(
                height: 60,
                child: VerticalDivider(
                  color: Color(0xFFE0E0E0),
                  thickness: 1,
                ),
              ),
              Expanded(
                child: ReviewDetail(
                  icon: FontAwesomeIcons.facebookF,
                  iconColor: Colors.blue,
                  rating: '4.9 / 5',
                  starCount: 4.9,
                  reviewCount: '16,300+ Reviews',
                ),
              ),
            ],
          ),
          Divider(height: 30, color: Colors.grey[200]),
          Row(
            children: [
              FaIcon(FontAwesomeIcons.award, color: Colors.blue[700], size: 28),
              const SizedBox(width: 16),
              Expanded(
                child: Text(
                  'Awarded Asia\'s General Insurance Company 2020, 2021, 2022.',
                  style: GoogleFonts.poppins(
                    color: Colors.blueGrey[700],
                    fontSize: 13,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ),
            ],
          )
        ],
      ),
    );
  }
}

class ReviewDetail extends StatelessWidget {
  final IconData icon;
  final Color iconColor;
  final String rating;
  final double starCount;
  final String reviewCount;

  const ReviewDetail({
    super.key,
    required this.icon,
    required this.iconColor,
    required this.rating,
    required this.starCount,
    required this.reviewCount,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            FaIcon(icon, color: iconColor, size: 22),
            const SizedBox(width: 12),
            Text(
              rating,
              style: GoogleFonts.poppins(
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
          ],
        ),
        const SizedBox(height: 8),
        StarRating(rating: starCount),
        const SizedBox(height: 8),
        Text(
          reviewCount,
          style: GoogleFonts.poppins(color: Colors.grey[600], fontSize: 13),
        ),
      ],
    );
  }
}

class StarRating extends StatelessWidget {
  final double rating;
  final int starCount;
  final Color color;

  const StarRating({
    super.key,
    this.rating = 0.0,
    this.starCount = 5,
    this.color = Colors.amber,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: List.generate(starCount, (index) {
        Icon icon;
        if (index >= rating) {
          icon = Icon(Icons.star_border, color: color, size: 18);
        } else if (index > rating - 1 && index < rating) {
          icon = Icon(Icons.star_half, color: color, size: 18);
        } else {
          icon = Icon(Icons.star, color: color, size: 18);
        }
        return icon;
      }),
    );
  }
}

class ClaimProcessCard extends StatelessWidget {
  const ClaimProcessCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: Colors.grey.shade200),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'How to File a Claim',
            style: GoogleFonts.poppins(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: const Color(0xFF2C3E50),
            ),
          ),
          const SizedBox(height: 16),
          Row(
            children: [
              _buildProcessStep('1', 'Report Incident', 'Notify us immediately after the incident'),
              _buildProcessStep('2', 'Submit Documents', 'Provide all necessary documents and evidence'),
              _buildProcessStep('3', 'Assessment', 'Our team will assess your claim'),
              _buildProcessStep('4', 'Settlement', 'Receive your claim settlement'),
            ],
          ),
          const SizedBox(height: 16),
          ElevatedButton(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const FileClaimScreen()),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xFF007BFF),
              padding: const EdgeInsets.symmetric(vertical: 12),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            child: const Text(
              'File a Claim Now',
              style: TextStyle(color: Colors.white),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildProcessStep(String number, String title, String description) {
    return Expanded(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 8.0),
        child: Column(
          children: [
            Container(
              width: 40,
              height: 40,
              decoration: BoxDecoration(
                color: const Color(0xFF007BFF),
                shape: BoxShape.circle,
              ),
              child: Center(
                child: Text(
                  number,
                  style: GoogleFonts.poppins(
                    color: Colors.white,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 8),
            Text(
              title,
              style: GoogleFonts.poppins(
                fontWeight: FontWeight.bold,
                fontSize: 14,
                color: const Color(0xFF2C3E50),
              ),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 4),
            Text(
              description,
              style: GoogleFonts.poppins(
                fontSize: 12,
                color: Colors.grey[600],
              ),
              textAlign: TextAlign.center,
            ),
          ],
        ),
      ),
    );
  }
}

// New screens for navigation
class PolicyDetailScreen extends StatelessWidget {
  final Policy policy;
  const PolicyDetailScreen({super.key, required this.policy});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(policy.name),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Policy Details',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            _buildDetailRow('Policy Name', policy.name),
            _buildDetailRow('Policy Type', policy.type),
            _buildDetailRow('Status', policy.status),
            _buildDetailRow('Coverage Amount', '\$${policy.coverageAmount.toString()}'),
            _buildDetailRow('Premium', policy.premium),
            _buildDetailRow('Effective Date', policy.date),
            const SizedBox(height: 16),
            Text(
              'Description',
              style: GoogleFonts.poppins(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              policy.description,
              style: GoogleFonts.poppins(
                fontSize: 16,
                height: 1.5,
              ),
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (context) => const FileClaimScreen()),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: const Color(0xFF007BFF),
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Center(
                child: Text(
                  'File a Claim',
                  style: TextStyle(color: Colors.white, fontSize: 16),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        children: [
          Text(
            '$label:',
            style: GoogleFonts.poppins(
              fontWeight: FontWeight.w600,
              fontSize: 16,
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

class ContactInsurerScreen extends StatelessWidget {
  const ContactInsurerScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Contact Insurer'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Contact Options',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            _buildContactCard(
              icon: Icons.phone,
              title: 'Call Us',
              subtitle: '1-800-INSURANCE',
              description: 'Available 24/7 for emergency assistance',
              color: Colors.blue,
            ),
            const SizedBox(height: 12),
            _buildContactCard(
              icon: Icons.email,
              title: 'Email Us',
              subtitle: 'support@insurance.com',
              description: 'Response within 24 hours',
              color: Colors.red,
            ),
            const SizedBox(height: 12),
            _buildContactCard(
              icon: Icons.chat,
              title: 'Live Chat',
              subtitle: 'Chat with our agents',
              description: 'Available 9 AM - 6 PM, Mon-Fri',
              color: Colors.green,
            ),
            const SizedBox(height: 24),
            Text(
              'Office Locations',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            _buildLocationCard(
              'Main Office',
              '123 Insurance Street, Business District',
              'Mon-Fri: 9 AM - 6 PM',
            ),
            const SizedBox(height: 12),
            _buildLocationCard(
              'Branch Office',
              '456 Policy Avenue, Downtown',
              'Mon-Fri: 9 AM - 5 PM',
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildContactCard({
    required IconData icon,
    required String title,
    required String subtitle,
    required String description,
    required Color color,
  }) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: InkWell(
        onTap: () {

        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.1),
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, color: color, size: 24),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: GoogleFonts.poppins(
                        fontWeight: FontWeight.bold,
                        fontSize: 16,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      subtitle,
                      style: GoogleFonts.poppins(
                        fontSize: 14,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      description,
                      style: GoogleFonts.poppins(
                        fontSize: 12,
                        color: Colors.grey[600],
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildLocationCard(String name, String address, String hours) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              name,
              style: GoogleFonts.poppins(
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                const Icon(Icons.location_on, color: Colors.grey, size: 16),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    address,
                    style: GoogleFonts.poppins(
                      fontSize: 14,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                const Icon(Icons.access_time, color: Colors.grey, size: 16),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    hours,
                    style: GoogleFonts.poppins(
                      fontSize: 14,
                    ),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

class FileClaimGuideScreen extends StatelessWidget {
  const FileClaimGuideScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('How to File a Claim'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Claim Filing Guide',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            const Text(
              'Follow these steps to file your claim quickly and efficiently:',
              style: TextStyle(fontSize: 16),
            ),
            const SizedBox(height: 24),
            _buildGuideStep(
              '1',
              'Report the Incident',
              'Notify us as soon as possible after the incident occurs. The sooner you report, the faster we can process your claim.',
            ),
            const SizedBox(height: 16),
            _buildGuideStep(
              '2',
              'Gather Documentation',
              'Collect all necessary documents including police reports, medical records, photos, and any other relevant evidence.',
            ),
            const SizedBox(height: 16),
            _buildGuideStep(
              '3',
              'Complete Claim Form',
              'Fill out the claim form with accurate and detailed information. Incomplete forms may delay processing.',
            ),
            const SizedBox(height: 16),
            _buildGuideStep(
              '4',
              'Submit Your Claim',
              'Submit your claim form and all supporting documents through our online portal, mobile app, or in person at any of our offices.',
            ),
            const SizedBox(height: 16),
            _buildGuideStep(
              '5',
              'Claim Assessment',
              'Our claims team will review your case, assess the damage, and determine coverage based on your policy.',
            ),
            const SizedBox(height: 16),
            _buildGuideStep(
              '6',
              'Receive Settlement',
              'Once approved, you will receive your claim settlement according to your policy terms.',
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (context) => const FileClaimScreen()),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: const Color(0xFF007BFF),
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Center(
                child: Text(
                  'File a Claim Now',
                  style: TextStyle(color: Colors.white, fontSize: 16),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildGuideStep(String number, String title, String description) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          width: 30,
          height: 30,
          decoration: BoxDecoration(
            color: const Color(0xFF007BFF),
            shape: BoxShape.circle,
          ),
          child: Center(
            child: Text(
              number,
              style: GoogleFonts.poppins(
                color: Colors.white,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                title,
                style: GoogleFonts.poppins(
                  fontWeight: FontWeight.bold,
                  fontSize: 16,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                description,
                style: GoogleFonts.poppins(
                  fontSize: 14,
                  color: Colors.grey[600],
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }
}

class FileClaimScreen extends StatelessWidget {
  const FileClaimScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('File a Claim'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Claim Information',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            TextFormField(
              decoration: InputDecoration(
                labelText: 'Policy Number',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
            const SizedBox(height: 16),
            TextFormField(
              decoration: InputDecoration(
                labelText: 'Incident Date',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                suffixIcon: const Icon(Icons.calendar_today),
              ),
            ),
            const SizedBox(height: 16),
            TextFormField(
              decoration: InputDecoration(
                labelText: 'Incident Type',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
            const SizedBox(height: 16),
            TextFormField(
              maxLines: 3,
              decoration: InputDecoration(
                labelText: 'Incident Description',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
            const SizedBox(height: 24),
            Text(
              'Supporting Documents',
              style: GoogleFonts.poppins(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            OutlinedButton.icon(
              onPressed: () {},
              icon: const Icon(Icons.upload_file),
              label: const Text('Upload Documents'),
              style: OutlinedButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: () {
                Navigator.pushReplacement(
                  context,
                  MaterialPageRoute(builder: (context) => const ClaimSubmittedScreen()),
                );
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: const Color(0xFF007BFF),
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Center(
                child: Text(
                  'Submit Claim',
                  style: TextStyle(color: Colors.white, fontSize: 16),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class ClaimSubmittedScreen extends StatelessWidget {
  const ClaimSubmittedScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                width: 100,
                height: 100,
                decoration: BoxDecoration(
                  color: Colors.green.withValues(alpha: 0.1),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.check_circle,
                  color: Colors.green,
                  size: 60,
                ),
              ),
              const SizedBox(height: 24),
              Text(
                'Claim Submitted Successfully!',
                style: GoogleFonts.poppins(
                  fontSize: 24,
                  fontWeight: FontWeight.bold,
                ),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 16),
              Text(
                'Your claim has been received and is now being processed. You will receive a confirmation email shortly.',
                style: GoogleFonts.poppins(
                  fontSize: 16,
                  color: Colors.grey[600],
                ),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 32),
              ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF007BFF),
                  padding: const EdgeInsets.symmetric(horizontal: 40, vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: const Text(
                  'Back to Home',
                  style: TextStyle(color: Colors.white),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}