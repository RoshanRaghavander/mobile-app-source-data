import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:fl_chart/fl_chart.dart';

// Helper function to convert opacity (0.0-1.0) to an alpha value (0-255).
int alphaFromOpacity(double opacity) => (opacity * 255).round();

class BuyingInsurancePage extends StatelessWidget {
  const BuyingInsurancePage({super.key});

  @override
  Widget build(BuildContext context) {
    const primaryColor = Color(0xFF6A5AE0);
    const backgroundColor = Color(0xFFF7F8FC);
    const cardColor = Colors.white;

    return Scaffold(
      backgroundColor: backgroundColor,
      appBar: AppBar(
        // Common app bar style
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: Padding(
          padding: const EdgeInsets.all(8.0),
          child: CircleAvatar(
            backgroundColor: cardColor,
            child: IconButton(
              icon: const Icon(Icons.arrow_back, color: Colors.black),
              onPressed: () => Navigator.of(context).pop(),
            ),
          ),
        ),
        title: const Text(
          'Buying Insurance',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 16.0),
            child: CircleAvatar(
              backgroundColor: cardColor,
              child: Stack(
                alignment: Alignment.topRight,
                children: [
                  const Icon(FontAwesomeIcons.bell, color: Colors.black54, size: 22),
                  Container(
                    width: 8,
                    height: 8,
                    decoration: const BoxDecoration(color: Colors.redAccent, shape: BoxShape.circle),
                    margin: const EdgeInsets.only(top: 2, right: 3),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
      // Using a Stack to place the Floating Action Button precisely
      body: Stack(
        children: [
          SingleChildScrollView(
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const SizedBox(height: 20),
                  // The complex stacked profile and ID card section
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 500),
                    curve: Curves.easeInOut,
                    child: ProfileIdCardStack(primaryColor: primaryColor),
                  ),
                  const SizedBox(height: 30),
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 700),
                    curve: Curves.easeInOut,
                    child: SectionTitle(title: 'Buy Insurance', onSeeAll: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => const AllInsuranceOptionsPage()),
                      );
                    }),
                  ),
                  const SizedBox(height: 20),
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 900),
                    curve: Curves.easeInOut,
                    child: const BuyInsuranceOptions(),
                  ),
                  const SizedBox(height: 30),
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 1100),
                    curve: Curves.easeInOut,
                    child: SectionTitle(title: 'Recommended Plans', onSeeAll: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => const AllRecommendedPlansPage()),
                      );
                    }),
                  ),
                  const SizedBox(height: 20),
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 1300),
                    curve: Curves.easeInOut,
                    child: const RecommendedPlans(),
                  ),
                  const SizedBox(height: 100), // Space for FAB
                ],
              ),
            ),
          ),
          // Positioned Floating Action Button
          Positioned(
            bottom: 20,
            left: 0,
            right: 0,
            child: Center(
              child: FloatingActionButton(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => const InsuranceApplicationPage()),
                  );
                },
                backgroundColor: primaryColor,
                child: const Icon(Icons.add, size: 30),
              ),
            ),
          )
        ],
      ),
    );
  }
}

class ProfileIdCardStack extends StatelessWidget {
  final Color primaryColor;
  const ProfileIdCardStack({super.key, required this.primaryColor});

  @override
  Widget build(BuildContext context) {
    // Stack is used to create the overlapping effect
    return SizedBox(
      height: 440, // Adjust height to contain all elements
      child: Stack(
        clipBehavior: Clip.none, // Allow widgets to overflow
        children: [
          // Bottom Card (ID Card)
          AnimatedPositioned(
            duration: const Duration(milliseconds: 500),
            curve: Curves.easeInOut,
            top: 130,
            left: 0,
            right: 0,
            child: IdCard(primaryColor: primaryColor),
          ),
          // Top Card (Profile Info)
          AnimatedPositioned(
            duration: const Duration(milliseconds: 700),
            curve: Curves.easeInOut,
            top: 0,
            left: 0,
            right: 0,
            child: ProfileCard(),
          ),
          // Profile Image that overflows the top card
          AnimatedPositioned(
            duration: const Duration(milliseconds: 900),
            curve: Curves.easeInOut,
            top: 20,
            left: 0,
            right: 0,
            child: Center(
              child: SizedBox(
                height: 150,
                width: 150,
                child: CircleAvatar(
                  backgroundImage: NetworkImage(
                    'https://randomuser.me/api/portraits/men/11.jpg',
                  ),
                ),
              ),
            ),
          ),
          // Stacked Avatars at the intersection
          AnimatedPositioned(
            duration: const Duration(milliseconds: 1100),
            curve: Curves.easeInOut,
            top: 175,
            left: 20,
            child: ProfileAvatars(),
          ),
        ],
      ),
    );
  }
}

class ProfileCard extends StatelessWidget {
  const ProfileCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      height: 220,
      margin: const EdgeInsets.symmetric(horizontal: 5),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(25),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.08),
            blurRadius: 20,
          )
        ],
      ),
      child: Stack(
        children: [
          Padding(
            padding: const EdgeInsets.all(20.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Alex\nMandes',
                    style: TextStyle(fontSize: 32, fontWeight: FontWeight.bold, height: 1.2)),
                const SizedBox(height: 8),
                Text('24 Feb 2001', style: TextStyle(color: Colors.grey[600], fontSize: 14)),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Icon(Icons.location_on, color: Colors.grey[600], size: 16),
                    const SizedBox(width: 4),
                    Text('California, USA', style: TextStyle(color: Colors.grey[600], fontSize: 14)),
                  ],
                ),
              ],
            ),
          ),
          Positioned(
            top: 20,
            right: 20,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                OverlappingCircles(),
                const SizedBox(height: 10),
                Text('11.12.22 (3 yr)', style: TextStyle(color: Colors.grey[600], fontSize: 14)),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class OverlappingCircles extends StatelessWidget {
  const OverlappingCircles({super.key});

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: 50,
      height: 30,
      child: Stack(
        children: [
          Positioned(
            left: 0,
            child: CircleAvatar(
              radius: 15,
              backgroundColor: Colors.transparent,
              child: Container(
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(color: Colors.grey.withValues(alpha: 0.3), width: 1.5),
                ),
              ),
            ),
          ),
          Positioned(
            right: 0,
            child: CircleAvatar(
              radius: 15,
              backgroundColor: Colors.transparent,
              child: Container(
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(color: Colors.grey.withValues(alpha: 0.3), width: 1.5),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class ProfileAvatars extends StatelessWidget {
  const ProfileAvatars({super.key});

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 40,
      child: Row(
        children: [
          const CircleAvatar(backgroundImage: NetworkImage('https://randomuser.me/api/portraits/men/32.jpg')),
          const SizedBox(width: 8),
          const CircleAvatar(backgroundImage: NetworkImage('https://randomuser.me/api/portraits/women/44.jpg')),
          const SizedBox(width: 8),
          const CircleAvatar(backgroundImage: NetworkImage('https://randomuser.me/api/portraits/women/68.jpg')),
          const SizedBox(width: 8),
          CircleAvatar(
            backgroundColor: Colors.white,
            child: Icon(Icons.add, color: Colors.grey[700]),
          ),
        ],
      ),
    );
  }
}

class IdCard extends StatelessWidget {
  final Color primaryColor;
  const IdCard({super.key, required this.primaryColor});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: primaryColor,
        borderRadius: BorderRadius.circular(25),
      ),
      child: Column(
        children: [
          const SizedBox(height: 40), // Space for avatars
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Row(
                children: [
                  IdCardIconButton(icon: FontAwesomeIcons.check),
                  const SizedBox(width: 10),
                  IdCardIconButton(icon: FontAwesomeIcons.arrowUpFromBracket),
                  const SizedBox(width: 10),
                  IdCardIconButton(icon: FontAwesomeIcons.ellipsis),
                ],
              ),
              const Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text('Personality Data', style: TextStyle(color: Colors.white70, fontSize: 13)),
                  Text('ID Card', style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.bold)),
                ],
              )
            ],
          ),
          const SizedBox(height: 25),
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    InfoRow(label: 'ID Number', value: '326547624'),
                    SizedBox(height: 15),
                    InfoRow(label: 'Policy Number', value: 'CA326547624'),
                    SizedBox(height: 15),
                    InfoRow(label: 'Residence', value: 'California, USA'),
                    SizedBox(height: 15),
                    InfoRow(label: 'Blood Type', value: 'O+'),
                  ],
                ),
              ),
              const SizedBox(width: 20),
              SizedBox(
                height: 160,
                width: 160,
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(10),
                  child: Image.network(
                    'https://img.freepik.com/premium-vector/quar-code-line-icon-scan-me-product-link-application-pattern-recognition-chip-information-marking-multicolored-icon-white-background_661108-11235.jpg?semt=ais_hybrid&w=740',
                    fit: BoxFit.cover,
                  ),
                ),
              )
            ],
          ),
        ],
      ),
    );
  }
}

class IdCardIconButton extends StatelessWidget {
  final IconData icon;
  const IdCardIconButton({super.key, required this.icon});

  @override
  Widget build(BuildContext context) {
    return CircleAvatar(
      radius: 18,
      backgroundColor: Colors.white.withValues(alpha: 0.2),
      child: FaIcon(icon, color: Colors.white, size: 16),
    );
  }
}

class InfoRow extends StatelessWidget {
  final String label;
  final String value;
  const InfoRow({super.key, required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: const TextStyle(color: Colors.white70, fontSize: 12)),
        const SizedBox(height: 4),
        Text(value, style: const TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
      ],
    );
  }
}

class SectionTitle extends StatelessWidget {
  final String title;
  final VoidCallback onSeeAll;
  const SectionTitle({super.key, required this.title, required this.onSeeAll});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(title, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
        TextButton(onPressed: onSeeAll, child: const Text('View All', style: TextStyle(color: Color(0xFF6A5AE0)))),
      ],
    );
  }
}

class BuyInsuranceOptions extends StatelessWidget {
  const BuyInsuranceOptions({super.key});

  @override
  Widget build(BuildContext context) {
    return const Row(
      children: [
        Expanded(
          child: InsuranceOptionCard(
            title: 'Health Insurance',
            subtitle: '\$45/m',
            icon: FontAwesomeIcons.heartPulse,
            bgColor: Color(0xFF1E1E2D),
            iconColor: Colors.white,
            textColor: Colors.white,
          ),
        ),
        SizedBox(width: 15),
        Expanded(
          child: InsuranceOptionCard(
            title: 'Bike Insurance',
            subtitle: '\$15/m',
            icon: FontAwesomeIcons.motorcycle,
            bgColor: Colors.white,
            iconColor: Colors.black,
            textColor: Colors.black,
          ),
        ),
      ],
    );
  }
}

class InsuranceOptionCard extends StatelessWidget {
  final String title, subtitle;
  final IconData icon;
  final Color bgColor, iconColor, textColor;

  const InsuranceOptionCard({
    super.key,
    required this.title,
    required this.subtitle,
    required this.icon,
    required this.bgColor,
    required this.iconColor,
    required this.textColor,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      height: 160,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(25),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              FaIcon(icon, color: iconColor, size: 24),
              CircleAvatar(
                radius: 12,
                backgroundColor: textColor.withValues(alpha: 0.2),
                child: Icon(FontAwesomeIcons.arrowRight, size: 10, color: textColor),
              ),
            ],
          ),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(title, style: TextStyle(color: textColor, fontWeight: FontWeight.bold, fontSize: 16)),
              const SizedBox(height: 4),
              Text(subtitle, style: TextStyle(color: textColor.withValues(alpha: 0.7), fontSize: 14)),
            ],
          ),
        ],
      ),
    );
  }
}

class RecommendedPlans extends StatelessWidget {
  const RecommendedPlans({super.key});

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 220,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        itemCount: 4,
        itemBuilder: (context, index) {
          final plans = [
            {
              'title': 'Premium Health',
              'subtitle': 'Complete coverage',
              'price': '\$85/m',
              'color': const Color(0xFF6A5AE0),
              'features': ['Dental & Vision', 'Hospitalization', 'Prescription Drugs']
            },
            {
              'title': 'Auto Plus',
              'subtitle': 'Full protection',
              'price': '\$65/m',
              'color': const Color(0xFF4CAF50),
              'features': ['Collision', 'Liability', 'Roadside Assist']
            },
            {
              'title': 'Home Secure',
              'subtitle': 'Property protection',
              'price': '\$55/m',
              'color': const Color(0xFF2196F3),
              'features': ['Natural Disasters', 'Theft', 'Liability']
            },
            {
              'title': 'Life Shield',
              'subtitle': 'Family security',
              'price': '\$35/m',
              'color': const Color(0xFFFF9800),
              'features': ['Term Life', 'Accidental Death', 'Critical Illness']
            },
          ];

          final plan = plans[index];

          return AnimatedContainer(
            duration: Duration(milliseconds: 300 + (index * 100)),
            curve: Curves.easeInOut,
            width: 160,
            margin: const EdgeInsets.only(right: 15),
            child: Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: plan['color'] as Color,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    plan['title'] as String,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    plan['subtitle'] as String,
                    style: TextStyle(
                      color: Colors.white.withValues(alpha: 0.8),
                      fontSize: 14,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Text(
                    plan['price'] as String,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Expanded(
                    child: SingleChildScrollView(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: (plan['features'] as List<String>).map((feature) {
                          return Padding(
                            padding: const EdgeInsets.only(bottom: 4),
                            child: Row(
                              children: [
                                const Icon(
                                  Icons.check_circle,
                                  color: Colors.white,
                                  size: 14,
                                ),
                                const SizedBox(width: 6),
                                Expanded(
                                  child: Text(
                                    feature,
                                    style: TextStyle(
                                      color: Colors.white.withValues(alpha: 0.9),
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          );
                        }).toList(),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}

// All Insurance Options Page
class AllInsuranceOptionsPage extends StatelessWidget {
  const AllInsuranceOptionsPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('All Insurance Options'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Search Bar
            TextField(
              decoration: InputDecoration(
                hintText: 'Search insurance types...',
                prefixIcon: const Icon(Icons.search),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: BorderSide.none,
                ),
                filled: true,
                fillColor: Colors.grey[100],
              ),
            ),
            const SizedBox(height: 20),

            // Insurance Categories
            GridView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                crossAxisSpacing: 16,
                mainAxisSpacing: 16,
                childAspectRatio: 1.1,
              ),
              itemCount: 8,
              itemBuilder: (context, index) {
                final categories = [
                  {'title': 'Health', 'icon': FontAwesomeIcons.heartPulse, 'color': Colors.red},
                  {'title': 'Auto', 'icon': FontAwesomeIcons.car, 'color': Colors.blue},
                  {'title': 'Home', 'icon': FontAwesomeIcons.house, 'color': Colors.green},
                  {'title': 'Life', 'icon': FontAwesomeIcons.shieldHalved, 'color': Colors.purple},
                  {'title': 'Travel', 'icon': FontAwesomeIcons.plane, 'color': Colors.orange},
                  {'title': 'Pet', 'icon': FontAwesomeIcons.paw, 'color': Colors.teal},
                  {'title': 'Business', 'icon': FontAwesomeIcons.briefcase, 'color': Colors.indigo},
                  {'title': 'Bike', 'icon': FontAwesomeIcons.motorcycle, 'color': Colors.amber},
                ];

                final category = categories[index];

                return AnimatedContainer(
                  duration: Duration(milliseconds: 300 + (index * 100)),
                  curve: Curves.easeInOut,
                  child: Card(
                    elevation: 2,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: InkWell(
                      onTap: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(builder: (context) => InsuranceDetailPage(
                            title: category['title'] as String,
                            icon: category['icon'] as IconData,
                            color: category['color'] as Color,
                          )),
                        );
                      },
                      borderRadius: BorderRadius.circular(16),
                      child: Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            FaIcon(
                              category['icon'] as IconData,
                              color: category['color'] as Color,
                              size: 40,
                            ),
                            const SizedBox(height: 12),
                            Text(
                              category['title'] as String,
                              style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                );
              },
            ),
            const SizedBox(height: 20),

            // Popular Insurance Types
            const Text(
              'Popular Insurance Types',
              style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),
            ListView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: 3,
              itemBuilder: (context, index) {
                final popularInsurances = [
                  {
                    'title': 'Comprehensive Health Insurance',
                    'description': 'Complete medical coverage for you and your family',
                    'icon': FontAwesomeIcons.heartPulse,
                    'color': Colors.red,
                    'price': 'Starting from \$45/month',
                  },
                  {
                    'title': 'Auto Insurance Plus',
                    'description': 'Full coverage for your vehicle with additional benefits',
                    'icon': FontAwesomeIcons.car,
                    'color': Colors.blue,
                    'price': 'Starting from \$35/month',
                  },
                  {
                    'title': 'Homeowners Insurance',
                    'description': 'Protect your home and belongings from unexpected events',
                    'icon': FontAwesomeIcons.house,
                    'color': Colors.green,
                    'price': 'Starting from \$25/month',
                  },
                ];

                final insurance = popularInsurances[index];

                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  elevation: 2,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: InkWell(
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => InsuranceDetailPage(
                          title: insurance['title'] as String,
                          icon: insurance['icon'] as IconData,
                          color: insurance['color'] as Color,
                        )),
                      );
                    },
                    borderRadius: BorderRadius.circular(12),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(12),
                            decoration: BoxDecoration(
                              color: (insurance['color'] as Color).withValues(alpha: 0.1),
                              shape: BoxShape.circle,
                            ),
                            child: FaIcon(
                              insurance['icon'] as IconData,
                              color: insurance['color'] as Color,
                              size: 24,
                            ),
                          ),
                          const SizedBox(width: 16),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  insurance['title'] as String,
                                  style: const TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  insurance['description'] as String,
                                  style: TextStyle(
                                    color: Colors.grey[600],
                                    fontSize: 14,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              Text(
                                insurance['price'] as String,
                                style: TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.bold,
                                  color: insurance['color'] as Color,
                                ),
                              ),
                              const SizedBox(height: 4),
                              const Icon(
                                Icons.arrow_forward_ios,
                                size: 16,
                                color: Colors.grey,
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
          ],
        ),
      ),
    );
  }
}

// All Recommended Plans Page
class AllRecommendedPlansPage extends StatelessWidget {
  const AllRecommendedPlansPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('All Recommended Plans'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Filter Options
            const Text(
              'Filter by Category',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 12),
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  FilterChip(
                    label: const Text('All'),
                    selected: true,
                    onSelected: (value) {},
                    backgroundColor: Colors.grey[100],
                    selectedColor: const Color(0xFF6A5AE0).withValues(alpha: 0.2),
                    checkmarkColor: const Color(0xFF6A5AE0),
                  ),
                  const SizedBox(width: 8),
                  FilterChip(
                    label: const Text('Health'),
                    selected: false,
                    onSelected: (value) {},
                    backgroundColor: Colors.grey[100],
                    selectedColor: const Color(0xFF6A5AE0).withValues(alpha: 0.2),
                    checkmarkColor: const Color(0xFF6A5AE0),
                  ),
                  const SizedBox(width: 8),
                  FilterChip(
                    label: const Text('Auto'),
                    selected: false,
                    onSelected: (value) {},
                    backgroundColor: Colors.grey[100],
                    selectedColor: const Color(0xFF6A5AE0).withValues(alpha: 0.2),
                    checkmarkColor: const Color(0xFF6A5AE0),
                  ),
                  const SizedBox(width: 8),
                  FilterChip(
                    label: const Text('Home'),
                    selected: false,
                    onSelected: (value) {},
                    backgroundColor: Colors.grey[100],
                    selectedColor: const Color(0xFF6A5AE0).withValues(alpha: 0.2),
                    checkmarkColor: const Color(0xFF6A5AE0),
                  ),
                  const SizedBox(width: 8),
                  FilterChip(
                    label: const Text('Life'),
                    selected: false,
                    onSelected: (value) {},
                    backgroundColor: Colors.grey[100],
                    selectedColor: const Color(0xFF6A5AE0).withValues(alpha: 0.2),
                    checkmarkColor: const Color(0xFF6A5AE0),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 10),

            // Recommended Plans List
            ListView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: 6,
              itemBuilder: (context, index) {
                final plans = [
                  {
                    'title': 'Premium Health Insurance',
                    'subtitle': 'Complete medical coverage for you and your family',
                    'price': '\$85/month',
                    'color': const Color(0xFF6A5AE0),
                    'features': ['Dental & Vision', 'Hospitalization', 'Prescription Drugs', 'Emergency Care'],
                    'rating': 4.8,
                    'customers': '12,450+',
                  },
                  {
                    'title': 'Auto Plus Insurance',
                    'subtitle': 'Full coverage for your vehicle with additional benefits',
                    'price': '\$65/month',
                    'color': const Color(0xFF4CAF50),
                    'features': ['Collision', 'Liability', 'Roadside Assist', 'Rental Car'],
                    'rating': 4.6,
                    'customers': '8,320+',
                  },
                  {
                    'title': 'Home Secure Insurance',
                    'subtitle': 'Protect your home and belongings from unexpected events',
                    'price': '\$55/month',
                    'color': const Color(0xFF2196F3),
                    'features': ['Natural Disasters', 'Theft', 'Liability', 'Temporary Housing'],
                    'rating': 4.7,
                    'customers': '9,750+',
                  },
                  {
                    'title': 'Life Shield Insurance',
                    'subtitle': 'Financial security for your loved ones',
                    'price': '\$35/month',
                    'color': const Color(0xFFFF9800),
                    'features': ['Term Life', 'Accidental Death', 'Critical Illness', 'Disability'],
                    'rating': 4.5,
                    'customers': '6,890+',
                  },
                  {
                    'title': 'Travel Guard Insurance',
                    'subtitle': 'Comprehensive coverage for your travels',
                    'price': '\$25/month',
                    'color': const Color(0xFF9C27B0),
                    'features': ['Trip Cancellation', 'Medical Emergencies', 'Lost Luggage', 'Flight Delays'],
                    'rating': 4.4,
                    'customers': '5,210+',
                  },
                  {
                    'title': 'Pet Care Insurance',
                    'subtitle': 'Keep your furry friends healthy and protected',
                    'price': '\$20/month',
                    'color': const Color(0xFF009688),
                    'features': ['Accident Coverage', 'Illness Coverage', 'Routine Care', 'Emergency Care'],
                    'rating': 4.3,
                    'customers': '4,560+',
                  },
                ];

                final plan = plans[index];

                return AnimatedContainer(
                  duration: Duration(milliseconds: 300 + (index * 100)),
                  curve: Curves.easeInOut,
                  margin: const EdgeInsets.only(bottom: 6),
                  child: Card(
                    color: Colors.white,
                    elevation: 3,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: InkWell(
                      onTap: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(builder: (context) => InsuranceDetailPage(
                            title: plan['title'] as String,
                            icon: FontAwesomeIcons.shieldHalved,
                            color: plan['color'] as Color,
                          )),
                        );
                      },
                      borderRadius: BorderRadius.circular(16),
                      child: Padding(
                        padding: const EdgeInsets.all(20.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(8),
                                  decoration: BoxDecoration(
                                    color: (plan['color'] as Color).withValues(alpha: 0.1),
                                    shape: BoxShape.circle,
                                  ),
                                  child: Icon(
                                    FontAwesomeIcons.shieldHalved,
                                    color: plan['color'] as Color,
                                    size: 24,
                                  ),
                                ),
                                const SizedBox(width: 16),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        plan['title'] as String,
                                        style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                      const SizedBox(height: 4),
                                      Text(
                                        plan['subtitle'] as String,
                                        style: TextStyle(
                                          color: Colors.grey[600],
                                          fontSize: 14,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                Column(
                                  crossAxisAlignment: CrossAxisAlignment.end,
                                  children: [
                                    Text(
                                      plan['price'] as String,
                                      style: TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.bold,
                                        color: plan['color'] as Color,
                                      ),
                                    ),
                                    const SizedBox(height: 4),
                                    Row(
                                      children: [
                                        Icon(
                                          Icons.star,
                                          color: Colors.amber,
                                          size: 14,
                                        ),
                                        const SizedBox(width: 2),
                                        Text(
                                          '${plan['rating']}',
                                          style: TextStyle(
                                            fontSize: 12,
                                            color: Colors.grey[600],
                                          ),
                                        ),
                                        const SizedBox(width: 4),
                                        Text(
                                          '(${plan['customers']})',
                                          style: TextStyle(
                                            fontSize: 12,
                                            color: Colors.grey[500],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              ],
                            ),
                            const SizedBox(height: 16),
                            Wrap(
                              spacing: 8,
                              runSpacing: 8,
                              children: (plan['features'] as List<String>).map((feature) {
                                return Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                  decoration: BoxDecoration(
                                    color: (plan['color'] as Color).withValues(alpha: 0.1),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: Text(
                                    feature,
                                    style: TextStyle(
                                      fontSize: 12,
                                      color: plan['color'] as Color,
                                    ),
                                  ),
                                );
                              }).toList(),
                            ),
                            const SizedBox(height: 16),
                            SizedBox(
                              width: double.infinity,
                              child: ElevatedButton(
                                onPressed: () {
                                  Navigator.push(
                                    context,
                                    MaterialPageRoute(builder: (context) => const InsuranceApplicationPage()),
                                  );
                                },
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: plan['color'] as Color,
                                  foregroundColor: Colors.white,
                                  elevation: 0,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                ),
                                child: const Text('Apply Now'),
                              ),
                            ),
                          ],
                        ),
                      ),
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
}

// Insurance Detail Page
class InsuranceDetailPage extends StatelessWidget {
  final String title;
  final IconData icon;
  final Color color;

  const InsuranceDetailPage({
    super.key,
    required this.title,
    required this.icon,
    required this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('$title Insurance'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header Card
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: color,
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        FaIcon(
                          icon,
                          color: Colors.white,
                          size: 30,
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Text(
                            '$title Insurance',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 24,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 20),
                    Text(
                      'Comprehensive protection for your needs',
                      style: TextStyle(
                        color: Colors.white.withValues(alpha: 0.9),
                        fontSize: 16,
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Overview Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: const Text(
                'Overview',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: Card(
                color: Colors.white,
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'About $title Insurance',
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 8),
                      Text(
                        getInsuranceDescription(title),
                        style: TextStyle(
                          color: Colors.grey[600],
                          fontSize: 14,
                        ),
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(
                            child: Column(
                              children: [
                                Text(
                                  '4.8/5',
                                  style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.bold,
                                    color: color,
                                  ),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  'Customer Rating',
                                  style: TextStyle(
                                    color: Colors.grey[600],
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Expanded(
                            child: Column(
                              children: [
                                Text(
                                  '98%',
                                  style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.bold,
                                    color: color,
                                  ),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  'Claim Approval',
                                  style: TextStyle(
                                    color: Colors.grey[600],
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Expanded(
                            child: Column(
                              children: [
                                Text(
                                  '24h',
                                  style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.bold,
                                    color: color,
                                  ),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  'Claim Processing',
                                  style: TextStyle(
                                    color: Colors.grey[600],
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Coverage Options
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: const Text(
                'Coverage Options',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1300),
              curve: Curves.easeInOut,
              child: ListView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                itemCount: 3,
                itemBuilder: (context, index) {
                  final plans = [
                    {
                      'title': 'Basic Plan',
                      'price': '\$25/m',
                      'coverage': 'Essential coverage for basic needs',
                      'features': ['Basic Protection', '24/7 Support', 'Online Claims'],
                      'popular': false,
                    },
                    {
                      'title': 'Standard Plan',
                      'price': '\$45/m',
                      'coverage': 'Enhanced coverage with additional benefits',
                      'features': ['Enhanced Protection', 'Priority Support', 'Faster Claims', 'Deductible Reduction'],
                      'popular': true,
                    },
                    {
                      'title': 'Premium Plan',
                      'price': '\$75/m',
                      'coverage': 'Complete coverage with maximum benefits',
                      'features': ['Complete Protection', 'VIP Support', 'Instant Claims', 'No Deductible', 'Additional Services'],
                      'popular': false,
                    },
                  ];

                  final plan = plans[index];

                  return Card(
                    color: Colors.white,
                    margin: const EdgeInsets.only(bottom: 16),
                    elevation: plan['popular'] as bool ? 4 : 2,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                      side: plan['popular'] as bool
                          ? BorderSide(color: color, width: 2)
                          : BorderSide.none,
                    ),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Row(
                                children: [
                                  Text(
                                    plan['title'] as String,
                                    style: const TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                  if (plan['popular'] as bool) ...[
                                    const SizedBox(width: 8),
                                    Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                      decoration: BoxDecoration(
                                        color: color,
                                        borderRadius: BorderRadius.circular(10),
                                      ),
                                      child: const Text(
                                        'POPULAR',
                                        style: TextStyle(
                                          color: Colors.white,
                                          fontSize: 10,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                    ),
                                  ],
                                ],
                              ),
                              Text(
                                plan['price'] as String,
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                  color: color,
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 8),
                          Text(
                            plan['coverage'] as String,
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                          const SizedBox(height: 12),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: (plan['features'] as List<String>).map((feature) {
                              return Padding(
                                padding: const EdgeInsets.only(bottom: 4),
                                child: Row(
                                  children: [
                                    Icon(
                                      Icons.check_circle,
                                      color: color,
                                      size: 16,
                                    ),
                                    const SizedBox(width: 8),
                                    Text(
                                      feature,
                                      style: const TextStyle(fontSize: 14),
                                    ),
                                  ],
                                ),
                              );
                            }).toList(),
                          ),
                          const SizedBox(height: 12),
                          SizedBox(
                            width: double.infinity,
                            child: ElevatedButton(
                              onPressed: () {
                                Navigator.push(
                                  context,
                                  MaterialPageRoute(builder: (context) => const InsuranceApplicationPage()),
                                );
                              },
                              style: ElevatedButton.styleFrom(
                                backgroundColor: color,
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                              ),
                              child: const Text('Select Plan'),
                            ),
                          ),
                        ],
                      ),
                    ),
                  );
                },
              ),
            ),
            const SizedBox(height: 24),

            // Benefits Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 1500),
              curve: Curves.easeInOut,
              child: const Text(
                'Key Benefits',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1700),
              curve: Curves.easeInOut,
              child: GridView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 16,
                  mainAxisSpacing: 16,
                  childAspectRatio: 1.2,
                ),
                itemCount: 4,
                itemBuilder: (context, index) {
                  final benefits = [
                    {'title': 'Fast Claims', 'icon': Icons.speed, 'description': 'Quick processing within 24 hours'},
                    {'title': '24/7 Support', 'icon': Icons.support_agent, 'description': 'Round the clock assistance'},
                    {'title': 'Flexible Plans', 'icon': Icons.sync, 'description': 'Customizable to your needs'},
                    {'title': 'Cashless', 'icon': Icons.credit_card, 'description': 'No upfront payments required'},
                  ];

                  final benefit = benefits[index];

                  return Card(
                    elevation: 2,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(
                            benefit['icon'] as IconData,
                            color: color,
                            size: 30,
                          ),
                          const SizedBox(height: 8),
                          Text(
                            benefit['title'] as String,
                            style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            benefit['description'] as String,
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 12,
                            ),
                            textAlign: TextAlign.center,
                          ),
                        ],
                      ),
                    ),
                  );
                },
              ),
            ),
            const SizedBox(height: 24),

            // Customer Reviews Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 1900),
              curve: Curves.easeInOut,
              child: const Text(
                'Customer Reviews',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 2100),
              curve: Curves.easeInOut,
              child: ListView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                itemCount: 3,
                itemBuilder: (context, index) {
                  final reviews = [
                    {
                      'name': 'Sarah Johnson',
                      'rating': 5.0,
                      'date': '2 days ago',
                      'comment': 'I had a great experience with this insurance. The claim process was smooth and the customer service was excellent.',
                    },
                    {
                      'name': 'Michael Brown',
                      'rating': 4.5,
                      'date': '1 week ago',
                      'comment': 'Good coverage options and reasonable prices. The only issue was the initial setup took a bit longer than expected.',
                    },
                    {
                      'name': 'Emily Davis',
                      'rating': 4.0,
                      'date': '2 weeks ago',
                      'comment': 'Overall satisfied with the service. The app makes it easy to manage my policy and file claims.',
                    },
                  ];

                  final review = reviews[index];

                  return Card(
                    margin: const EdgeInsets.only(bottom: 16),
                    elevation: 2,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(
                                review['name'] as String,
                                style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              Row(
                                children: [
                                  Row(
                                    children: List.generate(5, (starIndex) {
                                      return Icon(
                                        starIndex < (review['rating'] as double)
                                            ? Icons.star
                                            : Icons.star_border,
                                        color: Colors.amber,
                                        size: 16,
                                      );
                                    }),
                                  ),
                                  const SizedBox(width: 8),
                                  Text(
                                    review['date'] as String,
                                    style: TextStyle(
                                      color: Colors.grey[500],
                                      fontSize: 12,
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                          const SizedBox(height: 8),
                          Text(
                            review['comment'] as String,
                            style: TextStyle(
                              color: Colors.grey[700],
                              fontSize: 14,
                            ),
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
      ),
    );
  }

  String getInsuranceDescription(String type) {
    switch (type.toLowerCase()) {
      case 'health':
        return 'Our health insurance plans provide comprehensive medical coverage including hospitalization, doctor visits, prescription drugs, and preventive care. With our extensive network of healthcare providers, you get access to quality healthcare when you need it most.';
      case 'auto':
        return 'Protect your vehicle with our auto insurance plans that offer coverage for collision, liability, comprehensive damage, and more. We provide flexible options to suit your needs and budget, along with 24/7 roadside assistance.';
      case 'home':
        return 'Safeguard your home and belongings with our homeowners insurance. Our plans cover damage from natural disasters, theft, and liability. Additional options include flood insurance and personal property coverage.';
      case 'life':
        return 'Secure your family\'s financial future with our life insurance policies. We offer term life, whole life, and universal life options with flexible premiums and coverage amounts to meet your specific needs.';
      case 'travel':
        return 'Travel with peace of mind with our travel insurance plans. We cover trip cancellations, medical emergencies, lost luggage, and more. Our plans are designed to protect you from unexpected events during your travels.';
      case 'pet':
        return 'Keep your furry friends healthy with our pet insurance plans. We cover accidents, illnesses, routine care, and emergency treatments. Choose from a range of options to find the perfect coverage for your pet.';
      case 'business':
        return 'Protect your business with our comprehensive business insurance plans. We offer coverage for property damage, liability, business interruption, and more. Our plans are tailored to meet the unique needs of your business.';
      case 'bike':
        return 'Ride with confidence knowing your bike is protected. Our motorcycle insurance plans cover collision, liability, theft, and custom parts. We also offer roadside assistance specifically for motorcycle riders.';
      default:
        return 'Our insurance plans provide comprehensive protection tailored to your needs. With flexible options and excellent customer service, we ensure you have the coverage you need when you need it most.';
    }
  }
}

// Insurance Application Page
class InsuranceApplicationPage extends StatelessWidget {
  const InsuranceApplicationPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Insurance Application'),
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Progress Indicator
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Application Progress',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 8),
                  LinearProgressIndicator(
                    value: 0.4,
                    backgroundColor: Colors.grey[200],
                    valueColor: const AlwaysStoppedAnimation<Color>(Color(0xFF6A5AE0)),
                  ),
                  const SizedBox(height: 4),
                  const Text(
                    'Step 2 of 5',
                    style: TextStyle(
                      color: Colors.grey,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 11),

            // Personal Information Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: const Text(
                'Personal Information',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 8),
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: Card(
                color: Colors.white,
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Full Name',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.person),
                        ),
                      ),
                      const SizedBox(height: 10),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Date of Birth',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.calendar_today),
                        ),
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: DateTime.now(),
                            firstDate: DateTime(1900),
                            lastDate: DateTime.now(),
                          );
                        },
                      ),
                      const SizedBox(height: 10),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Email Address',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.email),
                        ),
                      ),
                      const SizedBox(height: 10),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Phone Number',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.phone),
                        ),
                      ),
                      const SizedBox(height: 10),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Address',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.location_on),
                        ),
                      ),
                      const SizedBox(height: 10),
                      DropdownButtonFormField<String>(
                        decoration: const InputDecoration(
                          labelText: 'Occupation',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.work),
                        ),
                        items: const [
                          DropdownMenuItem(value: 'employed', child: Text('Employed')),
                          DropdownMenuItem(value: 'self-employed', child: Text('Self-Employed')),
                          DropdownMenuItem(value: 'student', child: Text('Student')),
                          DropdownMenuItem(value: 'retired', child: Text('Retired')),
                          DropdownMenuItem(value: 'unemployed', child: Text('Unemployed')),
                        ],
                        onChanged: (value) {},
                      ),
                      const SizedBox(height: 10),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Annual Income',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.money),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 10),

            // Insurance Details Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: const Text(
                'Insurance Details',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 4),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1300),
              curve: Curves.easeInOut,
              child: Card(
                color: Colors.white,
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      DropdownButtonFormField<String>(
                        decoration: const InputDecoration(
                          labelText: 'Insurance Type',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.policy),
                        ),
                        items: const [
                          DropdownMenuItem(value: 'health', child: Text('Health Insurance')),
                          DropdownMenuItem(value: 'auto', child: Text('Auto Insurance')),
                          DropdownMenuItem(value: 'home', child: Text('Home Insurance')),
                          DropdownMenuItem(value: 'life', child: Text('Life Insurance')),
                        ],
                        onChanged: (value) {},
                      ),
                      const SizedBox(height: 16),
                      DropdownButtonFormField<String>(
                        decoration: const InputDecoration(
                          labelText: 'Coverage Plan',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.shield),
                        ),
                        items: const [
                          DropdownMenuItem(value: 'basic', child: Text('Basic Plan')),
                          DropdownMenuItem(value: 'standard', child: Text('Standard Plan')),
                          DropdownMenuItem(value: 'premium', child: Text('Premium Plan')),
                        ],
                        onChanged: (value) {},
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Coverage Amount',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.money),
                        ),
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Effective Date',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.event),
                        ),
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: DateTime.now(),
                            firstDate: DateTime.now(),
                            lastDate: DateTime.now().add(const Duration(days: 365)),
                          );
                        },
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Policy Term',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.date_range),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 7),

            // Additional Information Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 1500),
              curve: Curves.easeInOut,
              child: const Text(
                'Additional Information',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 6),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1700),
              curve: Curves.easeInOut,
              child: Card(
                color: Colors.white,
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Existing Medical Conditions (if any)',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.medical_information),
                        ),
                        maxLines: 3,
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Previous Insurance History',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.history),
                        ),
                        maxLines: 3,
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Nominee Details',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.person_add),
                        ),
                      ),
                      const SizedBox(height: 16),
                      TextFormField(
                        decoration: const InputDecoration(
                          labelText: 'Additional Notes',
                          border: OutlineInputBorder(),
                          prefixIcon: Icon(Icons.note),
                        ),
                        maxLines: 3,
                      ),
                      const SizedBox(height: 16),
                      CheckboxListTile(
                        title: const Text('I agree to the terms and conditions'),
                        value: false,
                        onChanged: (value) {},
                      ),
                      const SizedBox(height: 8),
                      CheckboxListTile(
                        title: const Text('I consent to the privacy policy'),
                        value: false,
                        onChanged: (value) {},
                      ),
                      const SizedBox(height: 8),
                      CheckboxListTile(
                        title: const Text('I authorize the company to verify my information'),
                        value: false,
                        onChanged: (value) {},
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Document Upload Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 1900),
              curve: Curves.easeInOut,
              child: const Text(
                'Document Upload',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 2100),
              curve: Curves.easeInOut,
              child: Card(
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      buildDocumentUploadCard(
                        title: 'Identity Proof',
                        description: 'Upload your ID card, passport, or driver\'s license',
                        icon: Icons.badge,
                      ),
                      const SizedBox(height: 16),
                      buildDocumentUploadCard(
                        title: 'Address Proof',
                        description: 'Upload utility bill, rental agreement, or bank statement',
                        icon: Icons.home,
                      ),
                      const SizedBox(height: 16),
                      buildDocumentUploadCard(
                        title: 'Income Proof',
                        description: 'Upload salary slips, tax returns, or bank statements',
                        icon: Icons.receipt_long,
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Action Buttons
            AnimatedContainer(
              duration: const Duration(milliseconds: 2300),
              curve: Curves.easeInOut,
              child: Row(
                children: [
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.pop(context);
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.white,
                        foregroundColor: Colors.grey,
                        side: BorderSide(color: Colors.grey[300]!),
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Previous'),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(builder: (context) => const ApplicationConfirmationPage()),
                        );
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF6A5AE0),
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Continue'),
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

  Widget buildDocumentUploadCard({
    required String title,
    required String description,
    required IconData icon,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.grey[100],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: Colors.grey[300]!,
          style: BorderStyle.solid,
          width: 1,
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(
                icon,
                color: const Color(0xFF6A5AE0),
                size: 24,
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Text(
                  title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          Text(
            description,
            style: TextStyle(
              color: Colors.grey[600],
              fontSize: 14,
            ),
          ),
          const SizedBox(height: 12),
          SizedBox(
            width: double.infinity,
            child: OutlinedButton(
              onPressed: () {},
              style: OutlinedButton.styleFrom(
                foregroundColor: const Color(0xFF6A5AE0),
                side: const BorderSide(color: Color(0xFF6A5AE0)),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              child: const Text('Upload Document'),
            ),
          ),
        ],
      ),
    );
  }
}

// Application Confirmation Page
class ApplicationConfirmationPage extends StatelessWidget {
  const ApplicationConfirmationPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Application Confirmation'),
        centerTitle: true,
        automaticallyImplyLeading: false,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Success Icon
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.elasticOut,
              child: Container(
                width: 120,
                height: 120,
                decoration: BoxDecoration(
                  color: Colors.green.withValues(alpha: 0.1),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.check_circle,
                  color: Colors.green,
                  size: 80,
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Success Message
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: const Text(
                'Application Submitted Successfully!',
                style: TextStyle(
                  fontSize: 24,
                  fontWeight: FontWeight.bold,
                ),
                textAlign: TextAlign.center,
              ),
            ),
            const SizedBox(height: 16),

            // Reference Number
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.grey[100],
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Column(
                  children: [
                    const Text(
                      'Your Application Reference Number',
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.grey,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'INS-${DateTime.now().millisecondsSinceEpoch.toString().substring(0, 8)}',
                      style: const TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Next Steps
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: const Text(
                'What happens next?',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1300),
              curve: Curves.easeInOut,
              child: Card(
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      buildTimelineStep(
                        icon: Icons.receipt_long,
                        title: 'Application Review',
                        description: 'Our team will review your application within 24 hours',
                        isActive: true,
                      ),
                      const SizedBox(height: 16),
                      buildTimelineStep(
                        icon: Icons.verified_user,
                        title: 'Verification',
                        description: 'We may contact you for additional information if needed',
                        isActive: false,
                      ),
                      const SizedBox(height: 16),
                      buildTimelineStep(
                        icon: Icons.policy,
                        title: 'Policy Issuance',
                        description: 'Once approved, your policy will be issued and activated',
                        isActive: false,
                      ),
                      const SizedBox(height: 16),
                      buildTimelineStep(
                        icon: Icons.credit_card,
                        title: 'Payment Setup',
                        description: 'Set up your payment method for premium payments',
                        isActive: false,
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Contact Information
            AnimatedContainer(
              duration: const Duration(milliseconds: 1500),
              curve: Curves.easeInOut,
              child: const Text(
                'Need help?',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
            const SizedBox(height: 16),
            AnimatedContainer(
              duration: const Duration(milliseconds: 1700),
              curve: Curves.easeInOut,
              child: Card(
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(8),
                            decoration: BoxDecoration(
                              color: Colors.blue.withValues(alpha: 0.1),
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(
                              Icons.phone,
                              color: Colors.blue,
                            ),
                          ),
                          const SizedBox(width: 16),
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  'Call Us',
                                  style: TextStyle(
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                Text(
                                  '(555) 123-4567',
                                  style: TextStyle(
                                    color: Colors.grey,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.all(8),
                            decoration: BoxDecoration(
                              color: Colors.green.withValues(alpha: 0.1),
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(
                              Icons.email,
                              color: Colors.green,
                            ),
                          ),
                          const SizedBox(width: 16),
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  'Email Us',
                                  style: TextStyle(
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                Text(
                                  'support@insurance.com',
                                  style: TextStyle(
                                    color: Colors.grey,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Action Buttons
            AnimatedContainer(
              duration: const Duration(milliseconds: 1900),
              curve: Curves.easeInOut,
              child: Column(
                children: [
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.pushAndRemoveUntil(
                          context,
                          MaterialPageRoute(builder: (context) => const BuyingInsurancePage()),
                              (route) => false,
                        );
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF6A5AE0),
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Back to Home'),
                    ),
                  ),
                  const SizedBox(height: 16),
                  TextButton(
                    onPressed: () {},
                    child: const Text('Download Application Summary'),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildTimelineStep({
    required IconData icon,
    required String title,
    required String description,
    required bool isActive,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          padding: const EdgeInsets.all(8),
          decoration: BoxDecoration(
            color: isActive ? const Color(0xFF6A5AE0).withValues(alpha: 0.1) : Colors.grey[200],
            shape: BoxShape.circle,
          ),
          child: Icon(
            icon,
            color: isActive ? const Color(0xFF6A5AE0) : Colors.grey,
          ),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                title,
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: isActive ? Colors.black : Colors.grey,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                description,
                style: TextStyle(
                  color: isActive ? Colors.grey[700] : Colors.grey,
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }
}