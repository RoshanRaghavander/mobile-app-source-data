import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:url_launcher/url_launcher.dart';

// --- Helper Function for Opacity ---
int alphaFromOpacity(double opacity) => (opacity * 255).round();

// --- Data Model for an Emergency Contact ---
class EmergencyContact {
  final String title;
  final String description;
  final String phoneNumber;
  final IconData icon;
  final Color color;
  final String? additionalInfo;

  EmergencyContact({
    required this.title,
    required this.description,
    required this.phoneNumber,
    required this.icon,
    required this.color,
    this.additionalInfo,
  });
}

// --- The Emergency Services Screen ---
class EmergencyServicesScreen extends StatefulWidget {
  EmergencyServicesScreen({super.key});

  @override
  State<EmergencyServicesScreen> createState() => _EmergencyServicesScreenState();
}

class _EmergencyServicesScreenState extends State<EmergencyServicesScreen> with TickerProviderStateMixin {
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
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _fadeController, curve: Curves.easeIn),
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

  // Enhanced Dummy Data
  final List<EmergencyContact> emergencyContacts = [
    EmergencyContact(
      title: 'Roadside Assistance',
      description: 'For breakdowns, flat tires, or towing.',
      phoneNumber: '1800-209-5846',
      icon: FontAwesomeIcons.carBurst,
      color: const Color(0xFF007BFF),
      additionalInfo: 'Available 24/7 for all policy holders',
    ),
    EmergencyContact(
      title: 'File Emergency Claim',
      description: 'Initiate a claim immediately after an incident.',
      phoneNumber: '1800-266-3242',
      icon: FontAwesomeIcons.fileMedical,
      color: const Color(0xFF28A745),
      additionalInfo: 'Have your policy number ready',
    ),
    EmergencyContact(
      title: 'Ambulance Service',
      description: 'Request immediate medical transportation.',
      phoneNumber: '102',
      icon: FontAwesomeIcons.truckMedical,
      color: const Color(0xFFDC3545),
      additionalInfo: 'Covered under all health policies',
    ),
    EmergencyContact(
      title: 'Customer Support',
      description: 'For other queries and support.',
      phoneNumber: '1800-419-5555',
      icon: FontAwesomeIcons.headset,
      color: const Color(0xFF6C757D),
      additionalInfo: 'Available 8AM-8PM, Mon-Sat',
    ),
    EmergencyContact(
      title: 'Legal Assistance',
      description: 'For legal advice and representation.',
      phoneNumber: '1800-555-1234',
      icon: FontAwesomeIcons.scaleBalanced,
      color: const Color(0xFF6F42C1),
      additionalInfo: 'Free consultation for premium members',
    ),
    EmergencyContact(
      title: 'Fire Department',
      description: 'Report fire emergencies immediately.',
      phoneNumber: '101',
      icon: FontAwesomeIcons.fire,
      color: const Color(0xFFFD7E14),
      additionalInfo: '24/7 emergency service',
    ),
  ];

  // In a real app, this function would launch the dialer
  void _makePhoneCall(String phoneNumber, BuildContext context) async {
    final Uri phoneUri = Uri(scheme: 'tel', path: phoneNumber);
    if (await canLaunchUrl(phoneUri)) {
      await launchUrl(phoneUri);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Could not launch call to $phoneNumber'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Emergency Assistance', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        foregroundColor: Colors.black87,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.info_outline),
            onPressed: () {
              Navigator.push(
                context,
                PageRouteBuilder(
                  transitionDuration: const Duration(milliseconds: 500),
                  pageBuilder: (context, animation, secondaryAnimation) => const EmergencyInfoScreen(),
                  transitionsBuilder: (context, animation, secondaryAnimation, child) {
                    return FadeTransition(
                      opacity: animation,
                      child: child,
                    );
                  },
                ),
              );
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              _buildMainHelplineCard(context),
              const SizedBox(height: 10),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    'Emergency Services',
                    style: Theme.of(context)
                        .textTheme
                        .titleLarge
                        ?.copyWith(fontWeight: FontWeight.bold),
                  ),
                  TextButton(
                    onPressed: () {
                      Navigator.push(
                        context,
                        PageRouteBuilder(
                          transitionDuration: const Duration(milliseconds: 500),
                          pageBuilder: (context, animation, secondaryAnimation) => const AllEmergencyServicesScreen(),
                          transitionsBuilder: (context, animation, secondaryAnimation, child) {
                            return SlideTransition(
                              position: Tween<Offset>(
                                begin: const Offset(1.0, 0.0),
                                end: Offset.zero,
                              ).animate(CurvedAnimation(
                                parent: animation,
                                curve: Curves.easeInOut,
                              )),
                              child: child,
                            );
                          },
                        ),
                      );
                    },
                    child: const Text(
                      'View All',
                      style: TextStyle(color: Color(0xFFDC3545)),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 5),
              ...emergencyContacts.take(4).map((contact) {
                return _buildEmergencyContactCard(contact, context);
              }),
              const SizedBox(height: 24),
              _buildEmergencyTipsCard(context),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildMainHelplineCard(BuildContext context) {
    return ScaleTransition(
      scale: _scaleAnimation,
      child: Card(
        elevation: 8.0,
        color: Colors.white,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        shadowColor: Colors.red.withValues(alpha: 0.3),
        child: Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(16),
            gradient: LinearGradient(
              colors: [Colors.red.shade700, Colors.red.shade500],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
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
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(FontAwesomeIcons.triangleExclamation, color: Colors.white, size: 24),
                  ),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Text(
                      '24/7 General Helpline',
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8),
              const Text(
                'For any immediate emergency, call our main helpline.',
                style: TextStyle(color: Colors.white70, fontSize: 15),
              ),
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.call, color: Colors.red),
                  label: const Text(
                    'CALL 1800-123-4567',
                    style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        color: Colors.red),
                  ),
                  onPressed: () => _makePhoneCall('18001234567', context),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildEmergencyContactCard(EmergencyContact contact, BuildContext context) {
    return Card(
      color: Colors.white,
      elevation: 2.0,
      margin: const EdgeInsets.only(bottom: 10.0),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      shadowColor: Colors.black.withValues(alpha: 0.05),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            PageRouteBuilder(
              transitionDuration: const Duration(milliseconds: 500),
              pageBuilder: (context, animation, secondaryAnimation) =>
                  EmergencyContactDetailScreen(contact: contact),
              transitionsBuilder: (context, animation, secondaryAnimation, child) {
                return SlideTransition(
                  position: Tween<Offset>(
                    begin: const Offset(1.0, 0.0),
                    end: Offset.zero,
                  ).animate(CurvedAnimation(
                    parent: animation,
                    curve: Curves.easeInOut,
                  )),
                  child: child,
                );
              },
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(9.0),
          child: Row(
            children: [
              CircleAvatar(
                radius: 28,
                backgroundColor: contact.color.withValues(alpha: 0.15),
                child: FaIcon(contact.icon, size: 24, color: contact.color),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      contact.title,
                      style: const TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      contact.description,
                      style: TextStyle(fontSize: 14, color: Colors.grey.shade600),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              IconButton(
                icon: const Icon(Icons.call_outlined, size: 28),
                color: contact.color,
                onPressed: () => _makePhoneCall(contact.phoneNumber, context),
                tooltip: 'Call ${contact.phoneNumber}',
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildEmergencyTipsCard(BuildContext context) {
    return Card(
      color: Colors.white,
      elevation: 2.0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      shadowColor: Colors.black.withValues(alpha: 0.05),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            PageRouteBuilder(
              transitionDuration: const Duration(milliseconds: 500),
              pageBuilder: (context, animation, secondaryAnimation) => const EmergencyTipsScreen(),
              transitionsBuilder: (context, animation, secondaryAnimation, child) {
                return FadeTransition(
                  opacity: animation,
                  child: child,
                );
              },
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      color: Colors.amber.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(FontAwesomeIcons.lightbulb, color: Colors.amber, size: 24),
                  ),
                  const SizedBox(width: 16),
                  const Expanded(
                    child: Text(
                      'Emergency Tips',
                      style: TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
                    ),
                  ),
                  const Icon(Icons.chevron_right, color: Colors.grey),
                ],
              ),
              const SizedBox(height: 12),
              const Text(
                'Important tips and guidelines to follow during emergencies.',
                style: TextStyle(fontSize: 14, color: Colors.grey),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// --- New Screens ---

// Emergency Info Screen
class EmergencyInfoScreen extends StatefulWidget {
  const EmergencyInfoScreen({super.key});

  @override
  State<EmergencyInfoScreen> createState() => _EmergencyInfoScreenState();
}

class _EmergencyInfoScreenState extends State<EmergencyInfoScreen> with TickerProviderStateMixin {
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
      CurvedAnimation(parent: _animationController, curve: Curves.easeIn),
    );
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Emergency Information', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'What to Do in an Emergency',
                style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 20),
              _buildInfoCard(
                title: 'Stay Calm',
                description: 'Take a deep breath and try to remain calm. Panic can make the situation worse.',
                icon: FontAwesomeIcons.brain,
                color: Colors.blue,
              ),
              const SizedBox(height: 10),
              _buildInfoCard(
                title: 'Assess the Situation',
                description: 'Quickly evaluate what has happened and determine the level of danger.',
                icon: FontAwesomeIcons.magnifyingGlass,
                color: Colors.green,
              ),
              const SizedBox(height: 10),
              _buildInfoCard(
                title: 'Call for Help',
                description: 'Use this app to call the appropriate emergency service immediately.',
                icon: FontAwesomeIcons.phone,
                color: Colors.red,
              ),
              const SizedBox(height: 10),
              _buildInfoCard(
                title: 'Provide First Aid',
                description: 'If trained and safe to do so, provide basic first aid to those in need.',
                icon: FontAwesomeIcons.kitMedical,
                color: Colors.purple,
              ),
              const SizedBox(height: 10),
              _buildInfoCard(
                title: 'Follow Instructions',
                description: 'Listen carefully to emergency operators and follow their instructions.',
                icon: FontAwesomeIcons.headset,
                color: Colors.orange,
              ),
              const SizedBox(height: 15),
              const Text(
                'Important Emergency Numbers',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 10),
              _buildEmergencyNumberCard(
                title: 'Police',
                number: '100',
                description: 'For crimes, accidents, and public safety issues',
                color: Colors.blue,
              ),
              const SizedBox(height: 12),
              _buildEmergencyNumberCard(
                title: 'Fire Department',
                number: '101',
                description: 'For fires, rescues, and hazardous materials',
                color: Colors.red,
              ),
              const SizedBox(height: 12),
              _buildEmergencyNumberCard(
                title: 'Ambulance',
                number: '102',
                description: 'For medical emergencies and transportation',
                color: Colors.green,
              ),
              const SizedBox(height: 12),
              _buildEmergencyNumberCard(
                title: 'Disaster Management',
                number: '108',
                description: 'For natural disasters and large-scale emergencies',
                color: Colors.orange,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInfoCard({
    required String title,
    required String description,
    required IconData icon,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: FaIcon(icon, color: color, size: 24),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 8),
                Text(
                  description,
                  style: TextStyle(fontSize: 14, color: Colors.grey[600]),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmergencyNumberCard({
    required String title,
    required String number,
    required String description,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Text(
              number,
              style: TextStyle(
                color: color,
                fontSize: 18,
                fontWeight: FontWeight.bold,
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
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 4),
                Text(
                  description,
                  style: TextStyle(fontSize: 14, color: Colors.grey[600]),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

// Emergency Contact Detail Screen
class EmergencyContactDetailScreen extends StatefulWidget {
  final EmergencyContact contact;
  const EmergencyContactDetailScreen({super.key, required this.contact});

  @override
  State<EmergencyContactDetailScreen> createState() => _EmergencyContactDetailScreenState();
}

class _EmergencyContactDetailScreenState extends State<EmergencyContactDetailScreen> with TickerProviderStateMixin {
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
      CurvedAnimation(parent: _animationController, curve: Curves.easeIn),
    );
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.contact.title, style: const TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: widget.contact.color.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Column(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        shape: BoxShape.circle,
                        boxShadow: [
                          BoxShadow(
                            color: widget.contact.color.withValues(alpha: 0.2),
                            blurRadius: 15,
                          ),
                        ],
                      ),
                      child: FaIcon(widget.contact.icon, color: widget.contact.color, size: 40),
                    ),
                    const SizedBox(height: 10),
                    Text(
                      widget.contact.title,
                      style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 10),
                    Text(
                      widget.contact.description,
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey[600],
                      ),
                      textAlign: TextAlign.center,
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
              const Text(
                'Contact Information',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 9),
              _buildContactInfoCard(
                title: 'Phone Number',
                value: widget.contact.phoneNumber,
                icon: Icons.phone,
                color: Colors.blue,
              ),
              if (widget.contact.additionalInfo != null) ...[
                const SizedBox(height: 12),
                _buildContactInfoCard(
                  title: 'Additional Information',
                  value: widget.contact.additionalInfo!,
                  icon: Icons.info,
                  color: Colors.green,
                ),
              ],
              const SizedBox(height: 12),
              const Text(
                'When to Call',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              _buildWhenToCallCard(widget.contact.title),
              const SizedBox(height: 12),
              const Text(
                'What to Have Ready',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              _buildWhatToHaveReadyCard(),
              const SizedBox(height: 30),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.call, color: Colors.white),
                  label: Text(
                    'CALL ${widget.contact.phoneNumber}',
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.white,
                    ),
                  ),
                  onPressed: () async {
                    final Uri phoneUri = Uri(scheme: 'tel', path: widget.contact.phoneNumber);
                    if (await canLaunchUrl(phoneUri)) {
                      await launchUrl(phoneUri);
                    } else {
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(
                          content: Text('Could not launch call to ${widget.contact.phoneNumber}'),
                          backgroundColor: Colors.red,
                        ),
                      );
                    }
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: widget.contact.color,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildContactInfoCard({
    required String title,
    required String value,
    required IconData icon,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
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
                  style: const TextStyle(fontSize: 16, color: Colors.grey),
                ),
                const SizedBox(height: 4),
                Text(
                  value,
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildWhenToCallCard(String service) {
    String whenToCall = '';
    List<String> examples = [];

    switch (service) {
      case 'Roadside Assistance':
        whenToCall = 'Call when your vehicle breaks down or you need assistance on the road.';
        examples = [
          'Car won\'t start',
          'Flat tire',
          'Out of fuel',
          'Locked out of vehicle',
          'Need towing'
        ];
        break;
      case 'File Emergency Claim':
        whenToCall = 'Call immediately after an accident or incident to start the claims process.';
        examples = [
          'Vehicle accident',
          'Property damage',
          'Injury requiring medical attention',
          'Theft of insured property'
        ];
        break;
      case 'Ambulance Service':
        whenToCall = 'Call for immediate medical transportation in life-threatening situations.';
        examples = [
          'Difficulty breathing',
          'Chest pain',
          'Severe bleeding',
          'Loss of consciousness',
          'Major injuries'
        ];
        break;
      case 'Customer Support':
        whenToCall = 'Call for general inquiries and non-emergency support.';
        examples = [
          'Policy questions',
          'Billing inquiries',
          'Coverage questions',
          'Non-urgent claims'
        ];
        break;
      case 'Legal Assistance':
        whenToCall = 'Call for legal advice and representation related to your insurance.';
        examples = [
          'Legal questions about your policy',
          'Dispute resolution',
          'Legal representation for claims',
          'Contract review'
        ];
        break;
      case 'Fire Department':
        whenToCall = 'Call immediately for fires, rescues, and hazardous materials situations.';
        examples = [
          'Building fire',
          'Wildfire',
          'Vehicle fire',
          'Rescue from heights or confined spaces',
          'Hazardous material spill'
        ];
        break;
      default:
        whenToCall = 'Call when you need assistance related to this service.';
        examples = ['Example situation 1', 'Example situation 2', 'Example situation 3'];
    }

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            whenToCall,
            style: TextStyle(fontSize: 16, color: Colors.grey[700]),
          ),
          const SizedBox(height: 12),
          const Text(
            'Examples:',
            style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 8),
          ...examples.map((example) => Padding(
            padding: const EdgeInsets.only(bottom: 6),
            child: Row(
              children: [
                const Icon(Icons.circle, size: 8, color: Colors.grey),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    example,
                    style: TextStyle(fontSize: 14, color: Colors.grey[600]),
                  ),
                ),
              ],
            ),
          )),
        ],
      ),
    );
  }

  Widget _buildWhatToHaveReadyCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'When you call, have the following information ready:',
            style: TextStyle(fontSize: 16, color: Colors.grey[700]),
          ),
          const SizedBox(height: 12),
          ...[
            'Your policy number',
            'Your full name and contact information',
            'Location of the incident',
            'Description of what happened',
            'Names and contact information of anyone involved',
            'Police report number (if applicable)',
            'Photos or documentation (if available)'
          ].map((item) => Padding(
            padding: const EdgeInsets.only(bottom: 6),
            child: Row(
              children: [
                const Icon(Icons.check_circle, size: 18, color: Colors.green),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    item,
                    style: TextStyle(fontSize: 14, color: Colors.grey[600]),
                  ),
                ),
              ],
            ),
          )),
        ],
      ),
    );
  }
}

// All Emergency Services Screen
class AllEmergencyServicesScreen extends StatefulWidget {
  const AllEmergencyServicesScreen({super.key});

  @override
  State<AllEmergencyServicesScreen> createState() => _AllEmergencyServicesScreenState();
}

class _AllEmergencyServicesScreenState extends State<AllEmergencyServicesScreen> with TickerProviderStateMixin {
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
      CurvedAnimation(parent: _animationController, curve: Curves.easeIn),
    );
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  final List<EmergencyContact> allEmergencyContacts = [
    EmergencyContact(
      title: 'Roadside Assistance',
      description: 'For breakdowns, flat tires, or towing.',
      phoneNumber: '1800-209-5846',
      icon: FontAwesomeIcons.carBurst,
      color: const Color(0xFF007BFF),
      additionalInfo: 'Available 24/7 for all policy holders',
    ),
    EmergencyContact(
      title: 'File Emergency Claim',
      description: 'Initiate a claim immediately after an incident.',
      phoneNumber: '1800-266-3242',
      icon: FontAwesomeIcons.fileMedical,
      color: const Color(0xFF28A745),
      additionalInfo: 'Have your policy number ready',
    ),
    EmergencyContact(
      title: 'Ambulance Service',
      description: 'Request immediate medical transportation.',
      phoneNumber: '102',
      icon: FontAwesomeIcons.truckMedical,
      color: const Color(0xFFDC3545),
      additionalInfo: 'Covered under all health policies',
    ),
    EmergencyContact(
      title: 'Customer Support',
      description: 'For other queries and support.',
      phoneNumber: '1800-419-5555',
      icon: FontAwesomeIcons.headset,
      color: const Color(0xFF6C757D),
      additionalInfo: 'Available 8AM-8PM, Mon-Sat',
    ),
    EmergencyContact(
      title: 'Legal Assistance',
      description: 'For legal advice and representation.',
      phoneNumber: '1800-555-1234',
      icon: FontAwesomeIcons.scaleBalanced,
      color: const Color(0xFF6F42C1),
      additionalInfo: 'Free consultation for premium members',
    ),
    EmergencyContact(
      title: 'Fire Department',
      description: 'Report fire emergencies immediately.',
      phoneNumber: '101',
      icon: FontAwesomeIcons.fire,
      color: const Color(0xFFFD7E14),
      additionalInfo: '24/7 emergency service',
    ),
    EmergencyContact(
      title: 'Poison Control',
      description: 'For poisoning emergencies and information.',
      phoneNumber: '1800-222-1222',
      icon: FontAwesomeIcons.flask,
      color: const Color(0xFF20C997),
      additionalInfo: 'Available 24/7',
    ),
    EmergencyContact(
      title: 'Mental Health Crisis',
      description: 'For mental health emergencies and support.',
      phoneNumber: '1800-123-4567',
      icon: FontAwesomeIcons.brain,
      color: const Color(0xFFE83E8C),
      additionalInfo: 'Confidential support available',
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('All Emergency Services', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: Column(
          children: [
            Padding(
              padding: const EdgeInsets.all(16.0),
              child: TextField(
                decoration: InputDecoration(
                  hintText: 'Search emergency services...',
                  prefixIcon: const Icon(Icons.search),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
            ),
            Expanded(
              child: ListView.separated(
                padding: const EdgeInsets.symmetric(horizontal: 16.0),
                itemCount: allEmergencyContacts.length,
                separatorBuilder: (context, index) => const SizedBox(height: 12),
                itemBuilder: (context, index) {
                  final contact = allEmergencyContacts[index];
                  return _buildEmergencyContactCard(contact, context);
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmergencyContactCard(EmergencyContact contact, BuildContext context) {
    return Card(
      color: Colors.white,
      elevation: 2.0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      shadowColor: Colors.black.withValues(alpha: 0.05),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            PageRouteBuilder(
              transitionDuration: const Duration(milliseconds: 500),
              pageBuilder: (context, animation, secondaryAnimation) =>
                  EmergencyContactDetailScreen(contact: contact),
              transitionsBuilder: (context, animation, secondaryAnimation, child) {
                return SlideTransition(
                  position: Tween<Offset>(
                    begin: const Offset(1.0, 0.0),
                    end: Offset.zero,
                  ).animate(CurvedAnimation(
                    parent: animation,
                    curve: Curves.easeInOut,
                  )),
                  child: child,
                );
              },
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Row(
            children: [
              CircleAvatar(
                radius: 28,
                backgroundColor: contact.color.withValues(alpha: 0.15),
                child: FaIcon(contact.icon, size: 24, color: contact.color),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      contact.title,
                      style: const TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      contact.description,
                      style: TextStyle(fontSize: 14, color: Colors.grey.shade600),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              IconButton(
                icon: const Icon(Icons.call_outlined, size: 28),
                color: contact.color,
                onPressed: () async {
                  final Uri phoneUri = Uri(scheme: 'tel', path: contact.phoneNumber);
                  if (await canLaunchUrl(phoneUri)) {
                    await launchUrl(phoneUri);
                  } else {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Text('Could not launch call to ${contact.phoneNumber}'),
                        backgroundColor: Colors.red,
                      ),
                    );
                  }
                },
                tooltip: 'Call ${contact.phoneNumber}',
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// Emergency Tips Screen
class EmergencyTipsScreen extends StatefulWidget {
  const EmergencyTipsScreen({super.key});

  @override
  State<EmergencyTipsScreen> createState() => _EmergencyTipsScreenState();
}

class _EmergencyTipsScreenState extends State<EmergencyTipsScreen> with TickerProviderStateMixin {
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
      CurvedAnimation(parent: _animationController, curve: Curves.easeIn),
    );
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Emergency Tips', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Emergency Preparedness Tips',
                style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 20),
              _buildTipCard(
                title: 'Create an Emergency Plan',
                description: 'Develop a family emergency plan that includes evacuation routes and meeting places.',
                icon: FontAwesomeIcons.map,
                color: Colors.blue,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Build an Emergency Kit',
                description: 'Prepare a kit with water, food, medications, first aid supplies, and important documents.',
                icon: FontAwesomeIcons.box,
                color: Colors.green,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Stay Informed',
                description: 'Monitor weather alerts and emergency broadcasts in your area.',
                icon: FontAwesomeIcons.radio,
                color: Colors.orange,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Know Your Coverage',
                description: 'Understand what your insurance policy covers in different emergency scenarios.',
                icon: FontAwesomeIcons.fileShield,
                color: Colors.purple,
              ),
              const SizedBox(height: 24),
              const Text(
                'During an Emergency',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Stay Calm',
                description: 'Take deep breaths and try to remain calm. Clear thinking helps in emergencies.',
                icon: FontAwesomeIcons.brain,
                color: Colors.red,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Call for Help',
                description: 'Use this app to call the appropriate emergency service immediately.',
                icon: FontAwesomeIcons.phone,
                color: Colors.blue,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Follow Instructions',
                description: 'Listen carefully to emergency operators and follow their instructions.',
                icon: FontAwesomeIcons.headset,
                color: Colors.green,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Help Others',
                description: 'If safe to do so, help others who may need assistance, especially children, elderly, or people with disabilities.',
                icon: FontAwesomeIcons.handHoldingHeart,
                color: Colors.orange,
              ),
              const SizedBox(height: 24),
              const Text(
                'After an Emergency',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Assess Damage',
                description: 'Carefully check for damage to your property and belongings.',
                icon: FontAwesomeIcons.magnifyingGlass,
                color: Colors.purple,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Contact Your Insurance',
                description: 'Call your insurance company as soon as possible to start the claims process.',
                icon: FontAwesomeIcons.fileContract,
                color: Colors.blue,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Document Everything',
                description: 'Take photos and videos of all damage and keep receipts for any expenses.',
                icon: FontAwesomeIcons.camera,
                color: Colors.green,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Seek Support',
                description: 'Reach out to family, friends, and community resources for emotional and practical support.',
                icon: FontAwesomeIcons.peopleGroup,
                color: Colors.orange,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTipCard({
    required String title,
    required String description,
    required IconData icon,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: FaIcon(icon, color: color, size: 24),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 8),
                Text(
                  description,
                  style: TextStyle(fontSize: 14, color: Colors.grey[600]),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}