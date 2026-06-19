import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

import '../../widgets/drawer_widget.dart';

// As requested, a helper function to convert opacity (0.0-1.0) to an alpha value (0-255).
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// Define colors for the app
class AppColors {
  static const primaryColor = Color(0xFF6A5AE0);
  static const secondaryColor = Color(0xFF5A5A5A);
  static const tertiaryColor = Color(0xFFB0B0B0);
  static const backgroundColor = Color(0xFFF7F7F7);
  static const bgColor = Color(0xFFFFFFFF);
  static const successColor = Color(0xFF00BFA6);
  static const warningColor = Color(0xFFF7B15C);
  static const dangerColor = Color(0xFFE5396B);
  static const infoColor = Color(0xFF4AC4F3);
}

// Home Screen
class HomePagebb extends StatelessWidget {
  const HomePagebb({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      drawer: DrawerWidget(),
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        leading: Builder(
          builder: (context) => IconButton(
            icon: const Icon(FontAwesomeIcons.bars),
            onPressed: () {
              Scaffold.of(context).openDrawer();
            },
          ),
        ),
        centerTitle: true,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Text(
              'Hello Thomson!',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: Colors.black87,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              'Complete your profile easily',
              style: TextStyle(
                fontSize: 13,
                color: Colors.grey.withValues(alpha: 0.7),
              ),
            ),
          ],
        ),
        actions: [
          GestureDetector(
            onTap: () {
              Navigator.push(context, MaterialPageRoute(builder: (_) => const NotificationScreen()));
            },
            child: Stack(
              children: [
                Container(
                  width: 45,
                  height: 45,
                  decoration: BoxDecoration(
                    color: Colors.white,
                    shape: BoxShape.circle,
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.05),
                        spreadRadius: 1,
                        blurRadius: 10,
                      ),
                    ],
                  ),
                  child: const Icon(FontAwesomeIcons.bell, color: Colors.black54),
                ),
                Positioned(
                  right: 12,
                  top: 12,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: const BoxDecoration(
                      color: Colors.redAccent,
                      shape: BoxShape.circle,
                    ),
                  ),
                )
              ],
            ),
          ),
          const SizedBox(width: 10),
        ],
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [

                const SizedBox(height: 8),
                // Car Insurance Card
                CarInsuranceCard(primaryColor: AppColors.primaryColor),
                const SizedBox(height: 3),
                // Health & Wellness Section
                SectionTitle(
                  title: 'Health & Wellness',
                  onSeeAll: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const PolicyDetailsScreen()));
                  },
                ),
                const SizedBox(height: 1),
                const HealthWellnessCategories(),
                const SizedBox(height: 1),
                // Quick Actions Section
                SectionTitle(
                  title: 'Quick Actions',
                  onSeeAll: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimsScreen()));
                  },
                ),
                const SizedBox(height: 1),
                const QuickActionsList(),
                const SizedBox(height: 25),
                // Recent Activity Section
                SectionTitle(title: 'Recent Activity', onSeeAll: () {}),
                const SizedBox(height: 15),
                const RecentActivityList(),
                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Car Insurance Card Widget
class CarInsuranceCard extends StatelessWidget {
  final Color primaryColor;

  const CarInsuranceCard({super.key, required this.primaryColor});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: () {
        Navigator.push(context, MaterialPageRoute(builder: (_) => const PolicyDetailsScreen()));
      },
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 300),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(25),
          gradient: LinearGradient(
            colors: [primaryColor, primaryColor.withValues(alpha: 0.7)],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
          boxShadow: [
            BoxShadow(
              color: primaryColor.withValues(alpha: 0.3),
              blurRadius: 15,
              offset: const Offset(0, 10),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.2),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: const Icon(FontAwesomeIcons.car, color: Colors.white, size: 20),
                ),
                const SizedBox(width: 15),
                const Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Car Insurance',
                      style: TextStyle(
                          color: Colors.white,
                          fontSize: 20,
                          fontWeight: FontWeight.bold),
                    ),
                    Text(
                      'Comprehensive',
                      style: TextStyle(color: Colors.white70, fontSize: 14),
                    ),
                  ],
                ),
                const Spacer(),
                Container(
                    padding: const EdgeInsets.all(6),
                    decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.2),
                        shape: BoxShape.circle
                    ),
                    child: const Icon(FontAwesomeIcons.arrowRight, color: Colors.white, size: 14)
                ),
              ],
            ),
            const SizedBox(height: 1),
            Image.network(
              'https://www.hyundai.com/content/dam/hyundai/in/en/data/find-a-car/i20/Highlights/pc/i20_Modelpc.png',
              height: 120,
              fit: BoxFit.contain,
            ),
            const SizedBox(height: 1),
            const Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                InfoColumn(title: 'Policy holder', value: 'Rahul Sharma'),
                InfoColumn(title: 'Tata Altroz', value: 'MP04CY9999', crossAxisAlignment: CrossAxisAlignment.end),
              ],
            ),
            const SizedBox(height: 4),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                const InfoColumn(title: 'Third party validity', value: '10/02/25'),
                ElevatedButton(
                  onPressed: () {},
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.black,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    padding: const EdgeInsets.symmetric(horizontal: 25, vertical: 12),
                  ),
                  child: const Text('Renew Now', style: TextStyle(fontWeight: FontWeight.bold)),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

// Info Column Widget
class InfoColumn extends StatelessWidget {
  final String title;
  final String value;
  final CrossAxisAlignment crossAxisAlignment;

  const InfoColumn({
    super.key,
    required this.title,
    required this.value,
    this.crossAxisAlignment = CrossAxisAlignment.start,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: crossAxisAlignment,
      children: [
        Text(
          title,
          style: const TextStyle(color: Colors.white70, fontSize: 13),
        ),
        const SizedBox(height: 5),
        Text(
          value,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 16,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }
}

// Section Title Widget
class SectionTitle extends StatelessWidget {
  final String title;
  final VoidCallback onSeeAll;

  const SectionTitle({super.key, required this.title, required this.onSeeAll});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title,
          style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
        ),
        TextButton(
          onPressed: onSeeAll,
          child: const Text(
            'View All',
            style: TextStyle(color: AppColors.primaryColor),
          ),
        ),
      ],
    );
  }
}

// Health Wellness Categories Widget
class HealthWellnessCategories extends StatelessWidget {
  const HealthWellnessCategories({super.key});

  @override
  Widget build(BuildContext context) {
    return const Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        CategoryCard(
          label: 'Health',
          icon: FontAwesomeIcons.heartPulse,
          color: Color(0xFFFEE8E8),
          iconColor: Color(0xFFF36A6A),
        ),
        CategoryCard(
          label: 'Bike',
          icon: FontAwesomeIcons.motorcycle,
          color: Color(0xFFFFF3E2),
          iconColor: Color(0xFFF7B15C),
        ),
        CategoryCard(
          label: 'Home',
          icon: FontAwesomeIcons.house,
          color: Color(0xFFE8E6FC),
          iconColor: Color(0xFF6A5AE0),
        ),
        CategoryCard(
          label: 'Travel',
          icon: FontAwesomeIcons.suitcase,
          color: Color(0xFFE2F6FE),
          iconColor: Color(0xFF4AC4F3),
        ),
      ],
    );
  }
}

// Category Card Widget
class CategoryCard extends StatelessWidget {
  final String label;
  final IconData icon;
  final Color color;
  final Color iconColor;

  const CategoryCard({
    super.key,
    required this.label,
    required this.icon,
    required this.color,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: () {
        Navigator.push(context, MaterialPageRoute(builder: (_) => const PolicyDetailsScreen()));
      },
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        width: 75,
        height: 90,
        padding: const EdgeInsets.symmetric(vertical: 12),
        decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(20),
            boxShadow: [
              BoxShadow(
                  color: Colors.black.withValues(alpha: 0.04),
                  blurRadius: 15,
                  spreadRadius: 1
              )
            ]
        ),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: color,
                borderRadius: BorderRadius.circular(15),
              ),
              child: FaIcon(icon, size: 20, color: iconColor),
            ),
            Text(
              label,
              style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w500),
            ),
          ],
        ),
      ),
    );
  }
}

// Quick Actions List Widget
class QuickActionsList extends StatelessWidget {
  const QuickActionsList({super.key});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        QuickActionItem(
          title: 'Register a Claim',
          subtitle: 'Track & submit insurance claims',
          amount: '+\$234.00',
          icon: FontAwesomeIcons.fileInvoice,
          iconBgColor: const Color(0xFFFFF3E2),
          iconColor: const Color(0xFFF7B15C),
          onTap: () {
            Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimsScreen()));
          },
        ),
        const SizedBox(height: 8),
        QuickActionItem(
          title: 'Find Local Services',
          subtitle: 'Nearby hospitals and garages',
          amount: '+\$134.00',
          icon: FontAwesomeIcons.locationDot,
          iconBgColor: const Color(0xFFE8E6FC),
          iconColor: const Color(0xFF6A5AE0),
          onTap: () {
            Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimsScreen()));
          },
        ),
        const SizedBox(height: 8),
        QuickActionItem(
          title: 'Renew Insurance',
          subtitle: 'Policy renewal reminders',
          amount: '\$0.00',
          icon: FontAwesomeIcons.clockRotateLeft,
          iconBgColor: const Color(0xFFE2F7F3),
          iconColor: const Color(0xFF00BFA6),
          onTap: () {
            Navigator.push(context, MaterialPageRoute(builder: (_) => const PolicyDetailsScreen()));
          },
        ),
        const SizedBox(height: 8),
        QuickActionItem(
          title: 'Contact Support',
          subtitle: '24/7 help & claim queries',
          amount: '',
          icon: FontAwesomeIcons.headset,
          iconBgColor: const Color(0xFFFFEBF0),
          iconColor: const Color(0xFFE5396B),
          onTap: () {
            Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimsScreen()));
          },
        ),
      ],
    );
  }
}

// Quick Action Item Widget
class QuickActionItem extends StatelessWidget {
  final String title;
  final String subtitle;
  final String amount;
  final IconData icon;
  final Color iconBgColor;
  final Color iconColor;
  final VoidCallback onTap;

  const QuickActionItem({
    super.key,
    required this.title,
    required this.subtitle,
    required this.amount,
    required this.icon,
    required this.iconBgColor,
    required this.iconColor,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.all(10),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(20),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 10,
            ),
          ],
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: iconBgColor,
                borderRadius: BorderRadius.circular(15),
              ),
              child: FaIcon(icon, color: iconColor, size: 20),
            ),
            const SizedBox(width: 15),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 16
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    subtitle,
                    style: TextStyle(
                        color: Colors.grey.withValues(alpha: 0.7),
                        fontSize: 13
                    ),
                  ),
                ],
              ),
            ),
            Text(
              amount,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
                color: AppColors.primaryColor,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Recent Activity List Widget
class RecentActivityList extends StatelessWidget {
  const RecentActivityList({super.key});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        ActivityItem(
          title: 'Premium Payment',
          subtitle: 'Car Insurance - Tata Altroz',
          date: 'Today, 10:30 AM',
          amount: '\$120.00',
          status: 'Completed',
          statusColor: AppColors.successColor,
          icon: FontAwesomeIcons.creditCard,
          iconBgColor: const Color(0xFFE2F7F3),
          iconColor: AppColors.successColor,
        ),
        const SizedBox(height: 15),
        ActivityItem(
          title: 'Claim Submission',
          subtitle: 'Bike Insurance - Claim #CLM2023456',
          date: 'Yesterday, 2:45 PM',
          amount: '\$0.00',
          status: 'In Review',
          statusColor: AppColors.warningColor,
          icon: FontAwesomeIcons.fileLines,
          iconBgColor: const Color(0xFFFFF3E2),
          iconColor: AppColors.warningColor,
        ),
        const SizedBox(height: 15),
        ActivityItem(
          title: 'Policy Renewal',
          subtitle: 'Health Insurance - Family Plan',
          date: 'Oct 12, 2023',
          amount: '\$350.00',
          status: 'Pending',
          statusColor: AppColors.infoColor,
          icon: FontAwesomeIcons.arrowsRotate,
          iconBgColor: const Color(0xFFE8E6FC),
          iconColor: AppColors.primaryColor,
        ),
      ],
    );
  }
}

// Activity Item Widget
class ActivityItem extends StatelessWidget {
  final String title;
  final String subtitle;
  final String date;
  final String amount;
  final String status;
  final Color statusColor;
  final IconData icon;
  final Color iconBgColor;
  final Color iconColor;

  const ActivityItem({
    super.key,
    required this.title,
    required this.subtitle,
    required this.date,
    required this.amount,
    required this.status,
    required this.statusColor,
    required this.icon,
    required this.iconBgColor,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return AnimatedContainer(
      duration: const Duration(milliseconds: 200),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: iconBgColor,
              borderRadius: BorderRadius.circular(15),
            ),
            child: FaIcon(icon, color: iconColor, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  subtitle,
                  style: TextStyle(
                      color: Colors.grey.withValues(alpha: 0.7),
                      fontSize: 13
                  ),
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Text(
                      date,
                      style: TextStyle(
                          color: Colors.grey.withValues(alpha: 0.7),
                          fontSize: 12
                      ),
                    ),
                    const SizedBox(width: 10),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(
                        color: statusColor.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Text(
                        status,
                        style: TextStyle(
                            color: statusColor,
                            fontSize: 10,
                            fontWeight: FontWeight.bold
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                amount,
                style: const TextStyle(
                  fontWeight: FontWeight.bold,
                  fontSize: 16,
                  color: AppColors.primaryColor,
                ),
              ),
              const SizedBox(height: 20),
            ],
          ),
        ],
      ),
    );
  }
}

// Policy Details Screen
class PolicyDetailsScreen extends StatelessWidget {
  const PolicyDetailsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        title: const Text('Policy Details'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(FontAwesomeIcons.arrowLeft),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Policy Header Card
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    color: AppColors.primaryColor,
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: AppColors.primaryColor.withValues(alpha: 0.3),
                        blurRadius: 15,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(10),
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.2),
                              borderRadius: BorderRadius.circular(10),
                            ),
                            child: const Icon(FontAwesomeIcons.car, color: Colors.white, size: 24),
                          ),
                          const SizedBox(width: 15),
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  'Car Insurance',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 22,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                Text(
                                  'Comprehensive Plan',
                                  style: TextStyle(color: Colors.white70, fontSize: 14),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 20),
                      const Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          PolicyInfoItem(title: 'Policy Number', value: 'CAR/2023/45678'),
                          PolicyInfoItem(title: 'Insured', value: 'Rahul Sharma'),
                        ],
                      ),
                      const SizedBox(height: 15),
                      const Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          PolicyInfoItem(title: 'Vehicle', value: 'Tata Altroz'),
                          PolicyInfoItem(title: 'Registration', value: 'MP04CY9999'),
                        ],
                      ),
                      const SizedBox(height: 15),
                      const Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          PolicyInfoItem(title: 'Start Date', value: '10/02/2023'),
                          PolicyInfoItem(title: 'Expiry Date', value: '09/02/2024'),
                        ],
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 25),

                // Coverage Details
                const Text(
                  'Coverage Details',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                CoverageItem(
                  title: 'Own Damage',
                  value: 'Up to \$5,000',
                  icon: FontAwesomeIcons.shieldHalved,
                  iconColor: AppColors.primaryColor,
                ),

                CoverageItem(
                  title: 'Third Party Liability',
                  value: 'Up to \$1,000,000',
                  icon: FontAwesomeIcons.peopleGroup,
                  iconColor: AppColors.successColor,
                ),

                CoverageItem(
                  title: 'Personal Accident',
                  value: 'Up to \$200,000',
                  icon: FontAwesomeIcons.person,
                  iconColor: AppColors.warningColor,
                ),

                CoverageItem(
                  title: 'Accessories',
                  value: 'Up to \$500',
                  icon: FontAwesomeIcons.gear,
                  iconColor: AppColors.infoColor,
                ),

                const SizedBox(height: 25),

                // Premium Details
                const Text(
                  'Premium Details',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(15),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.04),
                        blurRadius: 10,
                      ),
                    ],
                  ),
                  child: Column(
                    children: [
                      PremiumDetailRow(
                        title: 'Basic Premium',
                        value: '\$450.00',
                      ),
                      const Divider(height: 20),
                      PremiumDetailRow(
                        title: 'NCB Discount',
                        value: '-\$90.00',
                        valueColor: AppColors.successColor,
                      ),
                      const Divider(height: 20),
                      PremiumDetailRow(
                        title: 'Add-ons',
                        value: '\$120.00',
                      ),
                      const Divider(height: 20),
                      PremiumDetailRow(
                        title: 'GST (18%)',
                        value: '\$86.40',
                      ),
                      const Divider(height: 20),
                      PremiumDetailRow(
                        title: 'Total Premium',
                        value: '\$566.40',
                        isBold: true,
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 25),

                // Action Buttons
                Row(
                  children: [
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () {},
                        style: ElevatedButton.styleFrom(
                          backgroundColor: AppColors.primaryColor,
                          foregroundColor: Colors.white,
                          padding: const EdgeInsets.symmetric(vertical: 15),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(15),
                          ),
                        ),
                        child: const Text('Download Policy'),
                      ),
                    ),
                    const SizedBox(width: 15),
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () {},
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.white,
                          foregroundColor: AppColors.primaryColor,
                          side: BorderSide(color: AppColors.primaryColor),
                          padding: const EdgeInsets.symmetric(vertical: 15),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(15),
                          ),
                        ),
                        child: const Text('Renew Policy'),
                      ),
                    ),
                  ],
                ),

                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Policy Info Item Widget
class PolicyInfoItem extends StatelessWidget {
  final String title;
  final String value;

  const PolicyInfoItem({
    super.key,
    required this.title,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            color: Colors.white70,
            fontSize: 12,
          ),
        ),
        const SizedBox(height: 5),
        Text(
          value,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 14,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }
}

// Coverage Item Widget
class CoverageItem extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color iconColor;

  const CoverageItem({
    super.key,
    required this.title,
    required this.value,
    required this.icon,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: iconColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(10),
            ),
            child: FaIcon(icon, color: iconColor, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  value,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.7),
                    fontSize: 14,
                  ),
                ),
              ],
            ),
          ),
          const Icon(
            FontAwesomeIcons.circleCheck,
            color: AppColors.successColor,
          ),
        ],
      ),
    );
  }
}

// Premium Detail Row Widget
class PremiumDetailRow extends StatelessWidget {
  final String title;
  final String value;
  final Color? valueColor;
  final bool isBold;

  const PremiumDetailRow({
    super.key,
    required this.title,
    required this.value,
    this.valueColor,
    this.isBold = false,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title,
          style: TextStyle(
            fontSize: 16,
            fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
          ),
        ),
        Text(
          value,
          style: TextStyle(
            fontSize: 16,
            fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
            color: valueColor,
          ),
        ),
      ],
    );
  }
}

// Claims Screen
class ClaimsScreen extends StatelessWidget {
  const ClaimsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        title: const Text('Claims Management'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(FontAwesomeIcons.arrowLeft),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
        actions: [
          IconButton(
            icon: const Icon(FontAwesomeIcons.plus),
            onPressed: () {
              Navigator.push(context, MaterialPageRoute(builder: (_) => const NewClaimScreen()));
            },
          ),
        ],
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Claims Summary
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    color: AppColors.primaryColor,
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: AppColors.primaryColor.withValues(alpha: 0.3),
                        blurRadius: 15,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: Column(
                    children: [
                      const Text(
                        'Claims Summary',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 20),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          ClaimsSummaryItem(
                            count: '3',
                            label: 'Total Claims',
                            icon: FontAwesomeIcons.fileLines,
                          ),
                          ClaimsSummaryItem(
                            count: '1',
                            label: 'Pending',
                            icon: FontAwesomeIcons.hourglassHalf,
                          ),
                          ClaimsSummaryItem(
                            count: '2',
                            label: 'Approved',
                            icon: FontAwesomeIcons.circleCheck,
                          ),
                        ],
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 25),

                // Claims List
                const Text(
                  'Your Claims',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                ClaimCard(
                  claimNumber: 'CLM2023456',
                  policyType: 'Car Insurance',
                  date: 'Oct 15, 2023',
                  amount: '\$1,200.00',
                  status: 'In Review',
                  statusColor: AppColors.warningColor,
                  icon: FontAwesomeIcons.car,
                  iconColor: AppColors.primaryColor,
                  onTap: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimDetailScreen()));
                  },
                ),

                ClaimCard(
                  claimNumber: 'CLM2023789',
                  policyType: 'Health Insurance',
                  date: 'Sep 28, 2023',
                  amount: '\$450.00',
                  status: 'Approved',
                  statusColor: AppColors.successColor,
                  icon: FontAwesomeIcons.heartPulse,
                  iconColor: AppColors.successColor,
                  onTap: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimDetailScreen()));
                  },
                ),

                ClaimCard(
                  claimNumber: 'CLM2023123',
                  policyType: 'Bike Insurance',
                  date: 'Aug 12, 2023',
                  amount: '\$320.00',
                  status: 'Approved',
                  statusColor: AppColors.successColor,
                  icon: FontAwesomeIcons.motorcycle,
                  iconColor: AppColors.warningColor,
                  onTap: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimDetailScreen()));
                  },
                ),

                const SizedBox(height: 25),

                // Claim Process Steps
                const Text(
                  'How to File a Claim',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                ClaimProcessStep(
                  stepNumber: '1',
                  title: 'Report Incident',
                  description: 'Inform us about the incident within 24 hours',
                  icon: FontAwesomeIcons.phone,
                ),

                ClaimProcessStep(
                  stepNumber: '2',
                  title: 'Submit Documents',
                  description: 'Upload required documents and photos',
                  icon: FontAwesomeIcons.fileUpload,
                ),

                ClaimProcessStep(
                  stepNumber: '3',
                  title: 'Assessment',
                  description: 'Our team will assess your claim',
                  icon: FontAwesomeIcons.magnifyingGlass,
                ),

                ClaimProcessStep(
                  stepNumber: '4',
                  title: 'Settlement',
                  description: 'Receive claim settlement in your account',
                  icon: FontAwesomeIcons.handHoldingDollar,
                ),

                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Claims Summary Item Widget
class ClaimsSummaryItem extends StatelessWidget {
  final String count;
  final String label;
  final IconData icon;

  const ClaimsSummaryItem({
    super.key,
    required this.count,
    required this.label,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white.withValues(alpha: 0.2),
            borderRadius: BorderRadius.circular(15),
          ),
          child: FaIcon(icon, color: Colors.white, size: 24),
        ),
        const SizedBox(height: 10),
        Text(
          count,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 24,
            fontWeight: FontWeight.bold,
          ),
        ),
        Text(
          label,
          style: const TextStyle(
            color: Colors.white70,
            fontSize: 14,
          ),
        ),
      ],
    );
  }
}

// Claim Card Widget
class ClaimCard extends StatelessWidget {
  final String claimNumber;
  final String policyType;
  final String date;
  final String amount;
  final String status;
  final Color statusColor;
  final IconData icon;
  final Color iconColor;
  final VoidCallback onTap;

  const ClaimCard({
    super.key,
    required this.claimNumber,
    required this.policyType,
    required this.date,
    required this.amount,
    required this.status,
    required this.statusColor,
    required this.icon,
    required this.iconColor,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        margin: const EdgeInsets.only(bottom: 15),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(15),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 10,
            ),
          ],
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: iconColor.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(15),
              ),
              child: FaIcon(icon, color: iconColor, size: 24),
            ),
            const SizedBox(width: 15),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    claimNumber,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    policyType,
                    style: TextStyle(
                      color: Colors.grey.withValues(alpha: 0.7),
                      fontSize: 14,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Text(
                        date,
                        style: TextStyle(
                          color: Colors.grey.withValues(alpha: 0.7),
                          fontSize: 12,
                        ),
                      ),
                      const SizedBox(width: 10),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: statusColor.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Text(
                          status,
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
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(
                  amount,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: AppColors.primaryColor,
                  ),
                ),
                const SizedBox(height: 20),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

// Claim Process Step Widget
class ClaimProcessStep extends StatelessWidget {
  final String stepNumber;
  final String title;
  final String description;
  final IconData icon;

  const ClaimProcessStep({
    super.key,
    required this.stepNumber,
    required this.title,
    required this.description,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            width: 40,
            height: 40,
            decoration: BoxDecoration(
              color: AppColors.primaryColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Center(
              child: Text(
                stepNumber,
                style: const TextStyle(
                  color: AppColors.primaryColor,
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  description,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.7),
                    fontSize: 14,
                  ),
                ),
              ],
            ),
          ),
          FaIcon(icon, color: AppColors.primaryColor, size: 20),
        ],
      ),
    );
  }
}

// New Claim Screen
class NewClaimScreen extends StatelessWidget {
  const NewClaimScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        title: const Text('File New Claim'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(FontAwesomeIcons.arrowLeft),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Select Policy Type',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    PolicyTypeCard(
                      label: 'Car',
                      icon: FontAwesomeIcons.car,
                      color: const Color(0xFFE8E6FC),
                      iconColor: AppColors.primaryColor,
                      isSelected: true,
                    ),
                    PolicyTypeCard(
                      label: 'Health',
                      icon: FontAwesomeIcons.heartPulse,
                      color: const Color(0xFFFEE8E8),
                      iconColor: const Color(0xFFF36A6A),
                    ),
                    PolicyTypeCard(
                      label: 'Bike',
                      icon: FontAwesomeIcons.motorcycle,
                      color: const Color(0xFFFFF3E2),
                      iconColor: const Color(0xFFF7B15C),
                    ),
                    PolicyTypeCard(
                      label: 'Home',
                      icon: FontAwesomeIcons.house,
                      color: const Color(0xFFE2F6FE),
                      iconColor: const Color(0xFF4AC4F3),
                    ),
                  ],
                ),

                const SizedBox(height: 25),

                const Text(
                  'Incident Details',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                TextFormField(
                  decoration: InputDecoration(
                    labelText: 'Date of Incident',
                    hintText: 'Select date',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    prefixIcon: const Icon(FontAwesomeIcons.calendar),
                  ),
                ),

                const SizedBox(height: 15),

                TextFormField(
                  decoration: InputDecoration(
                    labelText: 'Location',
                    hintText: 'Enter incident location',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    prefixIcon: const Icon(FontAwesomeIcons.locationDot),
                  ),
                ),

                const SizedBox(height: 15),

                TextFormField(
                  maxLines: 4,
                  decoration: InputDecoration(
                    labelText: 'Description',
                    hintText: 'Describe what happened',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    prefixIcon: const Icon(FontAwesomeIcons.fileLines),
                  ),
                ),

                const SizedBox(height: 25),

                const Text(
                  'Upload Documents',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                DocumentUploadCard(
                  title: 'Police Report',
                  description: 'Upload FIR or police report',
                  icon: FontAwesomeIcons.file,
                  iconColor: AppColors.primaryColor,
                ),

                const SizedBox(height: 15),

                DocumentUploadCard(
                  title: 'Photos',
                  description: 'Upload incident photos',
                  icon: FontAwesomeIcons.image,
                  iconColor: AppColors.infoColor,
                ),

                const SizedBox(height: 15),

                DocumentUploadCard(
                  title: 'Other Documents',
                  description: 'Any other relevant documents',
                  icon: FontAwesomeIcons.fileLines,
                  iconColor: AppColors.warningColor,
                ),

                const SizedBox(height: 25),

                const Text(
                  'Contact Information',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                TextFormField(
                  decoration: InputDecoration(
                    labelText: 'Phone Number',
                    hintText: 'Enter your phone number',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    prefixIcon: const Icon(FontAwesomeIcons.phone),
                  ),
                ),

                const SizedBox(height: 15),

                TextFormField(
                  decoration: InputDecoration(
                    labelText: 'Email Address',
                    hintText: 'Enter your email address',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                    prefixIcon: const Icon(FontAwesomeIcons.envelope),
                  ),
                ),

                const SizedBox(height: 30),

                ElevatedButton(
                  onPressed: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ClaimDetailScreen()));
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.primaryColor,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 18),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                  ),
                  child: const Text(
                    'Submit Claim',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                  ),
                ),

                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Policy Type Card Widget
class PolicyTypeCard extends StatelessWidget {
  final String label;
  final IconData icon;
  final Color color;
  final Color iconColor;
  final bool isSelected;

  const PolicyTypeCard({
    super.key,
    required this.label,
    required this.icon,
    required this.color,
    required this.iconColor,
    this.isSelected = false,
  });

  @override
  Widget build(BuildContext context) {
    return AnimatedContainer(
      duration: const Duration(milliseconds: 200),
      width: 75,
      height: 90,
      padding: const EdgeInsets.symmetric(vertical: 12),
      decoration: BoxDecoration(
        color: isSelected ? AppColors.primaryColor : Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 15,
              spreadRadius: 1
          )
        ],
        border: isSelected ? Border.all(color: AppColors.primaryColor, width: 2) : null,
      ),
      child: SingleChildScrollView(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: isSelected ? Colors.white : color,
                borderRadius: BorderRadius.circular(15),
              ),
              child: FaIcon(icon, size: 20, color: isSelected ? AppColors.primaryColor : iconColor),
            ),
            Text(
              label,
              style: TextStyle(
                fontSize: 13,
                fontWeight: FontWeight.w500,
                color: isSelected ? Colors.white : Colors.black,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Document Upload Card Widget
class DocumentUploadCard extends StatelessWidget {
  final String title;
  final String description;
  final IconData icon;
  final Color iconColor;

  const DocumentUploadCard({
    super.key,
    required this.title,
    required this.description,
    required this.icon,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: iconColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(15),
            ),
            child: FaIcon(icon, color: iconColor, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  description,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.7),
                    fontSize: 14,
                  ),
                ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: AppColors.primaryColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(10),
            ),
            child: const Icon(
              FontAwesomeIcons.plus,
              color: AppColors.primaryColor,
            ),
          ),
        ],
      ),
    );
  }
}

// Claim Detail Screen
class ClaimDetailScreen extends StatelessWidget {
  const ClaimDetailScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        title: const Text('Claim Details'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(FontAwesomeIcons.arrowLeft),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Claim Header
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    color: AppColors.primaryColor,
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: AppColors.primaryColor.withValues(alpha: 0.3),
                        blurRadius: 15,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(10),
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.2),
                              borderRadius: BorderRadius.circular(10),
                            ),
                            child: const Icon(FontAwesomeIcons.car, color: Colors.white, size: 24),
                          ),
                          const SizedBox(width: 15),
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  'Car Insurance Claim',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 20,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                Text(
                                  'CLM2023456',
                                  style: TextStyle(color: Colors.white70, fontSize: 14),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 20),
                      const Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          ClaimInfoItem(title: 'Date Filed', value: 'Oct 15, 2023'),
                          ClaimInfoItem(title: 'Status', value: 'In Review'),
                        ],
                      ),
                      const SizedBox(height: 15),
                      const Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          ClaimInfoItem(title: 'Estimated Amount', value: '\$1,200.00'),
                          ClaimInfoItem(title: 'Policy', value: 'CAR/2023/45678'),
                        ],
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 25),

                // Claim Timeline
                const Text(
                  'Claim Timeline',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                ClaimTimelineItem(
                  title: 'Claim Filed',
                  date: 'Oct 15, 2023 - 10:30 AM',
                  description: 'Claim submitted successfully',
                  status: 'Completed',
                  statusColor: AppColors.successColor,
                  isActive: true,
                ),

                ClaimTimelineItem(
                  title: 'Documents Verification',
                  date: 'Oct 16, 2023 - 02:15 PM',
                  description: 'All documents verified',
                  status: 'Completed',
                  statusColor: AppColors.successColor,
                ),

                ClaimTimelineItem(
                  title: 'Surveyor Assigned',
                  date: 'Oct 17, 2023 - 09:45 AM',
                  description: 'Surveyor assigned to your claim',
                  status: 'In Progress',
                  statusColor: AppColors.warningColor,
                  isActive: true,
                ),

                ClaimTimelineItem(
                  title: 'Assessment',
                  date: 'Pending',
                  description: 'Claim assessment in progress',
                  status: 'Pending',
                  statusColor: Colors.grey,
                ),

                ClaimTimelineItem(
                  title: 'Settlement',
                  date: 'Pending',
                  description: 'Claim settlement to be processed',
                  status: 'Pending',
                  statusColor: Colors.grey,
                ),

                const SizedBox(height: 25),

                // Claim Details
                const Text(
                  'Claim Details',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(15),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.04),
                        blurRadius: 10,
                      ),
                    ],
                  ),
                  child: Column(
                    children: [
                      ClaimDetailRow(
                        title: 'Incident Date',
                        value: 'Oct 14, 2023',
                      ),
                      const Divider(height: 20),
                      ClaimDetailRow(
                        title: 'Incident Location',
                        value: 'Mumbai, Maharashtra',
                      ),
                      const Divider(height: 20),
                      ClaimDetailRow(
                        title: 'Vehicle',
                        value: 'Tata Altroz (MP04CY9999)',
                      ),
                      const Divider(height: 20),
                      ClaimDetailRow(
                        title: 'Description',
                        value: 'Rear-end collision at traffic signal',
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 25),

                // Uploaded Documents
                const Text(
                  'Uploaded Documents',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                DocumentItem(
                  title: 'FIR Copy',
                  date: 'Oct 15, 2023',
                  icon: FontAwesomeIcons.file,
                  iconColor: AppColors.primaryColor,
                ),

                DocumentItem(
                  title: 'Damage Photos',
                  date: 'Oct 15, 2023',
                  icon: FontAwesomeIcons.image,
                  iconColor: AppColors.infoColor,
                ),

                DocumentItem(
                  title: 'Insurance Policy',
                  date: 'Oct 15, 2023',
                  icon: FontAwesomeIcons.fileLines,
                  iconColor: AppColors.warningColor,
                ),

                const SizedBox(height: 25),

                // Contact Support
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(15),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.04),
                        blurRadius: 10,
                      ),
                    ],
                  ),
                  child: Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: AppColors.primaryColor.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(15),
                        ),
                        child: const FaIcon(FontAwesomeIcons.headset, color: AppColors.primaryColor, size: 24),
                      ),
                      const SizedBox(width: 15),
                      const Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Need Help?',
                              style: TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 16,
                              ),
                            ),
                            Text(
                              'Contact our support team',
                              style: TextStyle(
                                color: Colors.grey,
                                fontSize: 14,
                              ),
                            ),
                          ],
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: AppColors.primaryColor.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: const Icon(
                          FontAwesomeIcons.phone,
                          color: AppColors.primaryColor,
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Claim Info Item Widget
class ClaimInfoItem extends StatelessWidget {
  final String title;
  final String value;

  const ClaimInfoItem({
    super.key,
    required this.title,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            color: Colors.white70,
            fontSize: 12,
          ),
        ),
        const SizedBox(height: 5),
        Text(
          value,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 14,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }
}

// Claim Timeline Item Widget
class ClaimTimelineItem extends StatelessWidget {
  final String title;
  final String date;
  final String description;
  final String status;
  final Color statusColor;
  final bool isActive;

  const ClaimTimelineItem({
    super.key,
    required this.title,
    required this.date,
    required this.description,
    required this.status,
    required this.statusColor,
    this.isActive = false,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 20),
      child: IntrinsicHeight(
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Column(
              children: [
                Container(
                  width: 20,
                  height: 20,
                  decoration: BoxDecoration(
                    color: isActive ? AppColors.primaryColor : Colors.white,
                    border: Border.all(
                      color: isActive ? AppColors.primaryColor : Colors.grey,
                      width: 2,
                    ),
                    shape: BoxShape.circle,
                  ),
                  child: isActive
                      ? const Icon(
                    Icons.check,
                    color: Colors.white,
                    size: 12,
                  )
                      : null,
                ),
                if (isActive)
                  Expanded(
                    child: Container(
                      width: 2,
                      color: AppColors.primaryColor.withValues(alpha: 0.3),
                    ),
                  ),
              ],
            ),
            const SizedBox(width: 15),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        title,
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: statusColor.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Text(
                          status,
                          style: TextStyle(
                            color: statusColor,
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 5),
                  Text(
                    date,
                    style: TextStyle(
                      color: Colors.grey.withValues(alpha: 0.7),
                      fontSize: 12,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    description,
                    style: TextStyle(
                      color: Colors.grey.withValues(alpha: 0.7),
                      fontSize: 14,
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
}

// Claim Detail Row Widget
class ClaimDetailRow extends StatelessWidget {
  final String title;
  final String value;

  const ClaimDetailRow({
    super.key,
    required this.title,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 100,
          child: Text(
            title,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
        Expanded(
          child: Text(
            value,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.withValues(alpha: 0.8),
            ),
          ),
        ),
      ],
    );
  }
}

// Document Item Widget
class DocumentItem extends StatelessWidget {
  final String title;
  final String date;
  final IconData icon;
  final Color iconColor;

  const DocumentItem({
    super.key,
    required this.title,
    required this.date,
    required this.icon,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: iconColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(15),
            ),
            child: FaIcon(icon, color: iconColor, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  date,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.7),
                    fontSize: 14,
                  ),
                ),
              ],
            ),
          ),
          const Icon(
            FontAwesomeIcons.download,
            color: AppColors.primaryColor,
          ),
        ],
      ),
    );
  }
}

// Notification Screen
class NotificationScreen extends StatelessWidget {
  const NotificationScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        backgroundColor: AppColors.bgColor,
        title: const Text('Notifications'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(FontAwesomeIcons.arrowLeft),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
      ),
      backgroundColor: AppColors.backgroundColor,
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Today',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                NotificationItem(
                  title: 'Premium Payment Reminder',
                  description: 'Your car insurance premium is due in 3 days',
                  time: '10:30 AM',
                  isRead: false,
                  icon: FontAwesomeIcons.creditCard,
                  iconColor: AppColors.warningColor,
                ),

                NotificationItem(
                  title: 'Claim Update',
                  description: 'Your claim CLM2023456 is now under review',
                  time: '09:15 AM',
                  isRead: true,
                  icon: FontAwesomeIcons.fileLines,
                  iconColor: AppColors.primaryColor,
                ),

                const SizedBox(height: 25),

                const Text(
                  'Yesterday',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                NotificationItem(
                  title: 'Policy Renewed',
                  description: 'Your health insurance policy has been renewed successfully',
                  time: 'Yesterday',
                  isRead: true,
                  icon: FontAwesomeIcons.arrowsRotate,
                  iconColor: AppColors.successColor,
                ),

                NotificationItem(
                  title: 'New Document Available',
                  description: 'Your updated insurance policy document is now available',
                  time: 'Yesterday',
                  isRead: true,
                  icon: FontAwesomeIcons.file,
                  iconColor: AppColors.infoColor,
                ),

                const SizedBox(height: 25),

                const Text(
                  'Oct 12, 2023',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 15),

                NotificationItem(
                  title: 'Claim Approved',
                  description: 'Your bike insurance claim has been approved',
                  time: 'Oct 12, 2023',
                  isRead: true,
                  icon: FontAwesomeIcons.circleCheck,
                  iconColor: AppColors.successColor,
                ),

                NotificationItem(
                  title: 'Special Offer',
                  description: 'Get 20% discount on home insurance renewal',
                  time: 'Oct 12, 2023',
                  isRead: true,
                  icon: FontAwesomeIcons.tag,
                  iconColor: AppColors.dangerColor,
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// Notification Item Widget
class NotificationItem extends StatelessWidget {
  final String title;
  final String description;
  final String time;
  final bool isRead;
  final IconData icon;
  final Color iconColor;

  const NotificationItem({
    super.key,
    required this.title,
    required this.description,
    required this.time,
    required this.isRead,
    required this.icon,
    required this.iconColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: isRead ? Colors.white : AppColors.primaryColor.withValues(alpha: 0.05),
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: iconColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(15),
            ),
            child: FaIcon(icon, color: iconColor, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: TextStyle(
                    fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  description,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.7),
                    fontSize: 14,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  time,
                  style: TextStyle(
                    color: Colors.grey.withValues(alpha: 0.5),
                    fontSize: 12,
                  ),
                ),
              ],
            ),
          ),
          if (!isRead)
            Container(
              width: 8,
              height: 8,
              decoration: const BoxDecoration(
                color: AppColors.primaryColor,
                shape: BoxShape.circle,
              ),
            ),
        ],
      ),
    );
  }
}

// Drawer Widget
