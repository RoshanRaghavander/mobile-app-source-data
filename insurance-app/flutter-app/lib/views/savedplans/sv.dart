import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

// Helper Function for Opacity
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// Data Model for an Insurance Plan
class InsurancePlan {
  final String id;
  final String name;
  final String category;
  final String imageUrl;
  final IconData icon;
  final Color color;
  final double monthlyPremium;
  final String shortDescription;
  final List<String> keyFeatures;
  final String coverageAmount;
  final String deductible;
  final String rating;

  InsurancePlan({
    required this.id,
    required this.name,
    required this.category,
    required this.imageUrl,
    required this.icon,
    required this.color,
    required this.monthlyPremium,
    required this.shortDescription,
    required this.keyFeatures,
    required this.coverageAmount,
    required this.deductible,
    required this.rating,
  });
}

// Data Model for Claim
class Claim {
  final String id;
  final String title;
  final String date;
  final String status;
  final double amount;
  final IconData icon;
  final Color color;

  Claim({
    required this.id,
    required this.title,
    required this.date,
    required this.status,
    required this.amount,
    required this.icon,
    required this.color,
  });
}

// SCREEN 1: List of Saved Plans
class SavedPlansScreen extends StatefulWidget {
  const SavedPlansScreen({super.key});

  @override
  State<SavedPlansScreen> createState() => SavedPlansScreenState();
}

class SavedPlansScreenState extends State<SavedPlansScreen> with TickerProviderStateMixin {
  late List<InsurancePlan> savedPlans;
  late AnimationController _animationController;
  late Animation<double> _fadeAnimation;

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
    _loadPlans();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  void _loadPlans() {
    savedPlans = [
      InsurancePlan(
        id: 'health_01',
        name: 'Family Health Guard',
        category: 'Health',
        imageUrl: 'https://picsum.photos/seed/health/800/600',
        icon: FontAwesomeIcons.heartPulse,
        color: Colors.red,
        monthlyPremium: 220.50,
        shortDescription: 'Complete health coverage for the entire family.',
        keyFeatures: [
          'Up to \$500,000 coverage',
          '24/7 doctor teleconsultation',
          'Covers pre-existing diseases',
          'Cashless hospitalization',
          'Free annual health checkup'
        ],
        coverageAmount: '\$500,000',
        deductible: '\$1,000',
        rating: '4.8',
      ),
      InsurancePlan(
        id: 'vehicle_01',
        name: 'Secure Drive Plus',
        category: 'Vehicle',
        imageUrl: 'https://picsum.photos/seed/car/800/600',
        icon: FontAwesomeIcons.carBurst,
        color: Colors.blue,
        monthlyPremium: 95.00,
        shortDescription: 'Comprehensive protection for your vehicle.',
        keyFeatures: [
          'Zero depreciation cover',
          '24/7 roadside assistance',
          'Engine and gearbox protection',
          'Theft and damage cover',
          'Personal accident coverage'
        ],
        coverageAmount: '\$100,000',
        deductible: '\$500',
        rating: '4.5',
      ),
      InsurancePlan(
        id: 'life_01',
        name: 'Future Secure Plan',
        category: 'Life',
        imageUrl: 'https://picsum.photos/seed/life/800/600',
        icon: FontAwesomeIcons.umbrella,
        color: Colors.purple,
        monthlyPremium: 150.00,
        shortDescription: 'Ensure your loved ones are financially secure.',
        keyFeatures: [
          'Life cover up to \$1 Million',
          'Tax benefits under Section 80C',
          'Accidental death benefit included',
          'Flexible payout options',
          'Critical illness coverage'
        ],
        coverageAmount: '\$1,000,000',
        deductible: 'N/A',
        rating: '4.9',
      ),
    ];
  }

  void _removePlan(String planId) {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Remove Plan'),
          content: const Text('Are you sure you want to remove this plan from your favorites?'),
          actions: <Widget>[
            TextButton(
              child: const Text('Cancel'),
              onPressed: () {
                Navigator.of(context).pop();
              },
            ),
            TextButton(
              style: TextButton.styleFrom(foregroundColor: Colors.red),
              child: const Text('Remove'),
              onPressed: () {
                setState(() {
                  savedPlans.removeWhere((plan) => plan.id == planId);
                });
                Navigator.of(context).pop();
              },
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Saved Plans / Favorites'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const FaIcon(FontAwesomeIcons.user),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const ProfileScreen()),
              );
            },
          ),
        ],
      ),
      body: savedPlans.isEmpty
          ? _buildEmptyState()
          : FadeTransition(
        opacity: _fadeAnimation,
        child: ListView.builder(
          padding: const EdgeInsets.all(16.0),
          itemCount: savedPlans.length,
          itemBuilder: (context, index) {
            return AnimatedContainer(
              duration: const Duration(milliseconds: 300),
              curve: Curves.easeInOut,
              child: _buildPlanCard(savedPlans[index]),
            );
          },
        ),
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          FaIcon(FontAwesomeIcons.solidHeart, size: 80, color: Colors.grey.shade300),
          const SizedBox(height: 24),
          const Text(
            'No Saved Plans Yet',
            style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Colors.black54),
          ),
          const SizedBox(height: 8),
          Text(
            'Your favorite plans will appear here.',
            textAlign: TextAlign.center,
            style: TextStyle(fontSize: 16, color: Colors.grey.shade600),
          ),
        ],
      ),
    );
  }

  Widget _buildPlanCard(InsurancePlan plan) {
    return Card(
      elevation: 4.0,
      margin: const EdgeInsets.only(bottom: 20.0),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15.0)),
      clipBehavior: Clip.antiAlias,
      shadowColor: Colors.black.withValues(alpha: 0.1),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => PlanDetailScreen(plan: plan),
            ),
          );
        },
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Stack(
              children: [
                Image.network(
                  plan.imageUrl,
                  height: 150,
                  width: double.infinity,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stackTrace) =>
                      Container(height: 150, color: Colors.grey.shade200, child: const Icon(Icons.image_not_supported)),
                ),
                Container(
                  height: 150,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topCenter,
                      end: Alignment.bottomCenter,
                      colors: [Colors.transparent, Colors.black.withValues(alpha: 0.7)],
                    ),
                  ),
                ),
                Positioned(
                  bottom: 12,
                  left: 16,
                  child: Text(
                    plan.name,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                      shadows: [Shadow(blurRadius: 5.0, color: Colors.black54)],
                    ),
                  ),
                ),
                Positioned(
                  top: 12,
                  right: 12,
                  child: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.9),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const FaIcon(FontAwesomeIcons.star, color: Colors.amber, size: 14),
                        const SizedBox(width: 4),
                        Text(
                          plan.rating,
                          style: const TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
            Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                    decoration: BoxDecoration(
                      color: plan.color.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        FaIcon(plan.icon, color: plan.color, size: 14),
                        const SizedBox(width: 8),
                        Text(
                          plan.category,
                          style: TextStyle(color: plan.color, fontWeight: FontWeight.bold),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 12),
                  Text(plan.shortDescription, style: TextStyle(fontSize: 15, color: Colors.grey.shade700)),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      _buildInfoChip(Icons.shield, plan.coverageAmount),
                      const SizedBox(width: 8),
                      _buildInfoChip(Icons.money_off, plan.deductible),
                    ],
                  ),
                ],
              ),
            ),
            const Divider(height: 1, indent: 16, endIndent: 16),
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 12.0),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  RichText(
                    text: TextSpan(
                      style: DefaultTextStyle.of(context).style.copyWith(fontSize: 16),
                      children: [
                        TextSpan(
                          text: '\$${plan.monthlyPremium.toStringAsFixed(2)}',
                          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18),
                        ),
                        const TextSpan(text: ' / month', style: TextStyle(color: Colors.grey)),
                      ],
                    ),
                  ),
                  Row(
                    children: [
                      IconButton(
                        icon: FaIcon(FontAwesomeIcons.fileLines, color: Colors.grey.shade600, size: 20),
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (context) => ClaimsScreen()),
                          );
                        },
                      ),
                      IconButton(
                        icon: FaIcon(FontAwesomeIcons.trashCan, color: Colors.grey.shade600, size: 20),
                        onPressed: () => _removePlan(plan.id),
                      )
                    ],
                  )
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoChip(IconData icon, String text) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.grey.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 14, color: Colors.grey.shade700),
          const SizedBox(width: 4),
          Text(
            text,
            style: TextStyle(color: Colors.grey.shade700, fontSize: 12),
          ),
        ],
      ),
    );
  }
}

// SCREEN 2: Detail view of a saved plan
class PlanDetailScreen extends StatefulWidget {
  final InsurancePlan plan;

  const PlanDetailScreen({super.key, required this.plan});

  @override
  State<PlanDetailScreen> createState() => PlanDetailScreenState();
}

class PlanDetailScreenState extends State<PlanDetailScreen> with TickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _animation;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 800),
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
    return Scaffold(
      body: CustomScrollView(
        slivers: [
          SliverAppBar(
            expandedHeight: 220.0,
            pinned: true,
            stretch: true,
            backgroundColor: widget.plan.color,
            flexibleSpace: FlexibleSpaceBar(
              title: Text(
                widget.plan.name,
                style: const TextStyle(
                  fontWeight: FontWeight.bold,
                  shadows: [Shadow(blurRadius: 3.0, color: Colors.black45)],
                ),
              ),
              background: Stack(
                fit: StackFit.expand,
                children: [
                  Image.network(
                    widget.plan.imageUrl,
                    fit: BoxFit.cover,
                    color: Colors.black.withValues(alpha: 0.4),
                    colorBlendMode: BlendMode.darken,
                  ),
                  FadeTransition(
                    opacity: _animation,
                    child: Container(
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topCenter,
                          end: Alignment.bottomCenter,
                          colors: [
                            Colors.transparent,
                            Colors.black.withValues(alpha: 0.7),
                          ],
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
            actions: [
              Padding(
                padding: const EdgeInsets.only(right: 16.0),
                child: CircleAvatar(
                  backgroundColor: Colors.white.withValues(alpha: 0.2),
                  child: FaIcon(widget.plan.icon, size: 20, color: Colors.white),
                ),
              ),
            ],
          ),
          SliverToBoxAdapter(
            child: FadeTransition(
              opacity: _animation,
              child: Padding(
                padding: const EdgeInsets.all(24.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            color: widget.plan.color.withValues(alpha: 0.15),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              FaIcon(widget.plan.icon, color: widget.plan.color, size: 14),
                              const SizedBox(width: 8),
                              Text(
                                widget.plan.category,
                                style: TextStyle(color: widget.plan.color, fontWeight: FontWeight.bold),
                              ),
                            ],
                          ),
                        ),
                        const Spacer(),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: Colors.amber.withValues(alpha: 0.2),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              const FaIcon(FontAwesomeIcons.star, color: Colors.amber, size: 14),
                              const SizedBox(width: 4),
                              Text(
                                widget.plan.rating,
                                style: const TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    Text('Key Features', style: Theme.of(context).textTheme.headlineSmall?.copyWith(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 16),
                    ...widget.plan.keyFeatures.map((feature) => _buildFeatureRow(feature, context)),
                    const SizedBox(height: 24),
                    _buildPricingCard(context),
                    const SizedBox(height: 24),
                    _buildCoverageDetails(context),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
      bottomNavigationBar: _buildPurchaseButton(context),
    );
  }

  Widget _buildFeatureRow(String feature, BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        children: [
          FaIcon(FontAwesomeIcons.solidCircleCheck, size: 20, color: Theme.of(context).primaryColor),
          const SizedBox(width: 16),
          Expanded(child: Text(feature, style: const TextStyle(fontSize: 16))),
        ],
      ),
    );
  }

  Widget _buildPricingCard(BuildContext context) {
    return Card(
      elevation: 2.0,
      color: widget.plan.color.withValues(alpha: 0.1),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Monthly Premium', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w500)),
                Text(
                  '\$${widget.plan.monthlyPremium.toStringAsFixed(2)}',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: widget.plan.color),
                ),
              ],
            ),
            const SizedBox(height: 12),
            const Divider(),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Annual Premium', style: TextStyle(fontSize: 16)),
                Text(
                  '\$${(widget.plan.monthlyPremium * 12).toStringAsFixed(2)}',
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: widget.plan.color),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCoverageDetails(BuildContext context) {
    return Card(
      elevation: 2.0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Coverage Details', style: Theme.of(context).textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Row(
              children: [
                Expanded(
                  child: _buildCoverageItem(
                    context,
                    'Coverage Amount',
                    widget.plan.coverageAmount,
                    FontAwesomeIcons.shield,
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: _buildCoverageItem(
                    context,
                    'Deductible',
                    widget.plan.deductible,
                    FontAwesomeIcons.moneyBill,
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCoverageItem(BuildContext context, String title, String value, IconData icon) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.grey.withValues(alpha: 0.05),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: [
                FaIcon(icon, size: 16, color: Colors.grey.shade700),
                const SizedBox(width: 8),
                Text(
                  title,
                  style: TextStyle(fontSize: 14, color: Colors.grey.shade700),
                ),
              ],
            ),
          ),
          const SizedBox(height: 8),
          Text(
            value,
            style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          ),
        ],
      ),
    );
  }

  Widget _buildPurchaseButton(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: ElevatedButton.icon(
        icon: const Icon(Icons.shopping_cart_checkout),
        label: const Text('Proceed to Purchase'),
        onPressed: () {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Navigating to purchase flow... (Demo)'),
              backgroundColor: Color(0xFF004D40),
            ),
          );
        },
        style: ElevatedButton.styleFrom(
          backgroundColor: Theme.of(context).primaryColor,
          padding: const EdgeInsets.symmetric(vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
        ),
      ),
    );
  }
}

// SCREEN 3: Profile Screen
class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});

  @override
  State<ProfileScreen> createState() => ProfileScreenState();
}

class ProfileScreenState extends State<ProfileScreen> with TickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _animation;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 800),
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
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Profile'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: FadeTransition(
        opacity: _animation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            children: [
              _buildProfileHeader(),
              const SizedBox(height: 24),
              _buildProfileStats(),
              const SizedBox(height: 24),
              _buildProfileOptions(),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildProfileHeader() {
    return Column(
      children: [
        Stack(
          alignment: Alignment.center,
          children: [
            Container(
              width: 120,
              height: 120,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: LinearGradient(
                  colors: [Colors.blue.shade300, Colors.purple.shade300],
                ),
              ),
            ),
            Container(
              width: 110,
              height: 110,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(color: Colors.white, width: 4),
              ),
              child: ClipOval(
                child: Image.network(
                  'https://randomuser.me/api/portraits/men/11.jpg',
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stackTrace) =>
                  const Icon(Icons.person, size: 60, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 16),
        const Text(
          'Michael Anderson',
          style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 4),
        Text(
          'michael.anderson@example.com',
          style: TextStyle(fontSize: 16, color: Colors.grey.shade600),
        ),
        const SizedBox(height: 16),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
          decoration: BoxDecoration(
            color: Colors.green.withValues(alpha: 0.15),
            borderRadius: BorderRadius.circular(20),
          ),
          child: const Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              FaIcon(FontAwesomeIcons.checkCircle, color: Colors.green, size: 16),
              SizedBox(width: 8),
              Text(
                'Verified Account',
                style: TextStyle(color: Colors.green, fontWeight: FontWeight.bold),
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildProfileStats() {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceAround,
      children: [
        _buildStatCard('3', 'Active Plans', FontAwesomeIcons.fileLines, Colors.blue),
        _buildStatCard('5', 'Claims Filed', FontAwesomeIcons.fileInvoice, Colors.purple),
        _buildStatCard('2', 'Years', FontAwesomeIcons.calendar, Colors.orange),
      ],
    );
  }

  Widget _buildStatCard(String value, String label, IconData icon, Color color) {
    return Expanded(
      child: Card(
        elevation: 2,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            children: [
              FaIcon(icon, size: 24, color: color),
              const SizedBox(height: 8),
              Text(
                value,
                style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: color),
              ),
              const SizedBox(height: 4),
              Text(
                label,
                style: TextStyle(fontSize: 14, color: Colors.grey.shade600),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildProfileOptions() {
    return Column(
      children: [
        _buildProfileOption(
          'Personal Information',
          FontAwesomeIcons.user,
              () {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Personal Information screen would open here')),
            );
          },
        ),
        _buildProfileOption(
          'Payment Methods',
          FontAwesomeIcons.creditCard,
              () {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Payment Methods screen would open here')),
            );
          },
        ),
        _buildProfileOption(
          'Documents',
          FontAwesomeIcons.file,
              () {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Documents screen would open here')),
            );
          },
        ),
        _buildProfileOption(
          'Settings',
          FontAwesomeIcons.gear,
              () {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Settings screen would open here')),
            );
          },
        ),
      ],
    );
  }

  Widget _buildProfileOption(String title, IconData icon, VoidCallback onTap) {
    return Card(
      elevation: 1,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: ListTile(
        leading: FaIcon(icon, color: Theme.of(context).primaryColor),
        title: Text(title, style: const TextStyle(fontWeight: FontWeight.w500)),
        trailing: const FaIcon(FontAwesomeIcons.chevronRight, color: Colors.grey),
        onTap: onTap,
      ),
    );
  }
}

// SCREEN 4: Claims Screen
class ClaimsScreen extends StatefulWidget {
  const ClaimsScreen({super.key});

  @override
  State<ClaimsScreen> createState() => ClaimsScreenState();
}

class ClaimsScreenState extends State<ClaimsScreen> with TickerProviderStateMixin {
  late List<Claim> claims;
  late AnimationController _controller;
  late Animation<double> _animation;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );
    _animation = CurvedAnimation(parent: _controller, curve: Curves.easeInOut);
    _controller.forward();
    _loadClaims();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  void _loadClaims() {
    claims = [
      Claim(
        id: 'claim_01',
        title: 'Car Accident - Rear End Collision',
        date: 'May 15, 2023',
        status: 'Approved',
        amount: 2450.75,
        icon: FontAwesomeIcons.carBurst,
        color: Colors.blue,
      ),
      Claim(
        id: 'claim_02',
        title: 'Medical Treatment - Knee Surgery',
        date: 'Apr 2, 2023',
        status: 'Pending',
        amount: 8750.00,
        icon: FontAwesomeIcons.heartPulse,
        color: Colors.red,
      ),
      Claim(
        id: 'claim_03',
        title: 'Home Damage - Water Leakage',
        date: 'Feb 28, 2023',
        status: 'Rejected',
        amount: 3200.50,
        icon: FontAwesomeIcons.houseFloodWater,
        color: Colors.orange,
      ),
      Claim(
        id: 'claim_04',
        title: 'Travel Insurance - Flight Cancellation',
        date: 'Jan 10, 2023',
        status: 'Approved',
        amount: 1250.00,
        icon: FontAwesomeIcons.plane,
        color: Colors.green,
      ),
    ];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Claims'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: const FaIcon(FontAwesomeIcons.plus),
            onPressed: () {
              _showNewClaimDialog();
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _animation,
        child: Column(
          children: [
            _buildClaimsSummary(),
            const SizedBox(height: 16),
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.symmetric(horizontal: 16.0),
                itemCount: claims.length,
                itemBuilder: (context, index) {
                  return _buildClaimCard(claims[index]);
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildClaimsSummary() {
    int approved = claims.where((c) => c.status == 'Approved').length;
    int pending = claims.where((c) => c.status == 'Pending').length;
    int rejected = claims.where((c) => c.status == 'Rejected').length;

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
            'Claims Summary',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: Colors.white,
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _buildSummaryStat('Approved', approved, Colors.green),
              _buildSummaryStat('Pending', pending, Colors.orange),
              _buildSummaryStat('Rejected', rejected, Colors.red),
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
          style: TextStyle(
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

  Widget _buildClaimCard(Claim claim) {
    Color statusColor;
    switch (claim.status) {
      case 'Approved':
        statusColor = Colors.green;
        break;
      case 'Pending':
        statusColor = Colors.orange;
        break;
      case 'Rejected':
        statusColor = Colors.red;
        break;
      default:
        statusColor = Colors.grey;
    }

    return Card(
      elevation: 2.0,
      margin: const EdgeInsets.only(bottom: 16.0),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: claim.color.withValues(alpha: 0.15),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: FaIcon(claim.icon, color: claim.color, size: 20),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        claim.title,
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      const SizedBox(height: 4),
                      Text(
                        claim.date,
                        style: TextStyle(
                          fontSize: 14,
                          color: Colors.grey.shade600,
                        ),
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                  decoration: BoxDecoration(
                    color: statusColor.withValues(alpha: 0.15),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    claim.status,
                    style: TextStyle(
                      color: statusColor,
                      fontWeight: FontWeight.bold,
                      fontSize: 12,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Claim Amount',
                  style: TextStyle(
                    fontSize: 14,
                    color: Colors.grey.shade600,
                  ),
                ),
                Text(
                  '\$${claim.amount.toStringAsFixed(2)}',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                    color: Theme.of(context).primaryColor,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                TextButton(
                  onPressed: () {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(content: Text('Viewing details for claim: ${claim.id}')),
                    );
                  },
                  child: const Text('View Details'),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  void _showNewClaimDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('File New Claim'),
          content: const Text('Select the type of claim you want to file:'),
          actions: <Widget>[
            TextButton(
              child: const Text('Cancel'),
              onPressed: () {
                Navigator.of(context).pop();
              },
            ),
            TextButton(
              child: const Text('Continue'),
              onPressed: () {
                Navigator.of(context).pop();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text('New claim form would open here'),
                    backgroundColor: Color(0xFF004D40),
                  ),
                );
              },
            ),
          ],
        );
      },
    );
  }
}