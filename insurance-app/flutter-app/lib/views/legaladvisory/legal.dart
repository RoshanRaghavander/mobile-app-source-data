import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';

// --- MAIN APP ENTRY POINT ---
void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Insurance App - Legal Advisory',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        primarySwatch: Colors.deepPurple,
        scaffoldBackgroundColor: const Color(0xFFF4F6F8),
        textTheme: GoogleFonts.poppinsTextTheme(Theme.of(context).textTheme),
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF3B3E5B)),
        useMaterial3: true,
      ),
      home: const LegalAdvisoryScreen(),
    );
  }
}

// --- HELPER FUNCTION FOR OPACITY ---
int alphaFromOpacity(double opacity) {
  final clampedOpacity = opacity.clamp(0.0, 1.0);
  return (clampedOpacity * 255).round();
}

// --- DATA MODEL for Legal Advisors ---
class LegalAdvisor {
  final String id;
  final String name;
  final String specialization;
  final String imageUrl;
  final double rating;
  final int experience;
  final String bio;
  final List<String> expertise;
  final String availability;
  final String responseTime;
  final int casesHandled;
  final double successRate;

  LegalAdvisor({
    required this.id,
    required this.name,
    required this.specialization,
    required this.imageUrl,
    required this.rating,
    required this.experience,
    required this.bio,
    required this.expertise,
    required this.availability,
    required this.responseTime,
    required this.casesHandled,
    required this.successRate,
  });
}

// --- SCREEN 1: LEGAL ADVISORY MAIN SCREEN ---

class LegalAdvisoryScreen extends StatefulWidget {
  const LegalAdvisoryScreen({super.key});

  @override
  State<LegalAdvisoryScreen> createState() => LegalAdvisoryScreenState();
}

class LegalAdvisoryScreenState extends State<LegalAdvisoryScreen> with TickerProviderStateMixin {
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

  @override
  Widget build(BuildContext context) {
    final List<LegalAdvisor> dummyAdvisors = [
      LegalAdvisor(
        id: '1',
        name: 'Michael Chen',
        specialization: 'Claim Dispute Law',
        imageUrl: 'https://randomuser.me/api/portraits/men/55.jpg',
        rating: 4.9,
        experience: 12,
        bio: 'Specializes in insurance claim disputes with over 12 years of experience. Has successfully resolved over 500 cases.',
        expertise: ['Claim Denials', 'Policy Interpretation', 'Negotiation', 'Litigation'],
        availability: 'Available Today',
        responseTime: '1 hour',
        casesHandled: 524,
        successRate: 96.5,
      ),
      LegalAdvisor(
        id: '2',
        name: 'Sophia Rodriguez',
        specialization: 'Insurance Contract Law',
        imageUrl: 'https://randomuser.me/api/portraits/women/58.jpg',
        rating: 4.8,
        experience: 10,
        bio: 'Expert in insurance contract law with a focus on policy interpretation and coverage disputes.',
        expertise: ['Contract Review', 'Coverage Analysis', 'Bad Faith', 'Policy Language'],
        availability: 'Available Tomorrow',
        responseTime: '2 hours',
        casesHandled: 412,
        successRate: 94.2,
      ),
      LegalAdvisor(
        id: '3',
        name: 'David Carter',
        specialization: 'Accident & Liability',
        imageUrl: 'https://randomuser.me/api/portraits/men/61.jpg',
        rating: 4.7,
        experience: 15,
        bio: 'Specializes in accident and liability cases, helping clients get fair compensation for their claims.',
        expertise: ['Auto Accidents', 'Personal Injury', 'Liability Claims', 'Settlement Negotiation'],
        availability: 'Available Now',
        responseTime: '30 minutes',
        casesHandled: 687,
        successRate: 97.8,
      ),
      LegalAdvisor(
        id: '4',
        name: 'Emma Thompson',
        specialization: 'Health Insurance Law',
        imageUrl: 'https://randomuser.me/api/portraits/women/32.jpg',
        rating: 4.9,
        experience: 8,
        bio: 'Focuses on health insurance disputes, including coverage denials and medical billing issues.',
        expertise: ['Medical Billing', 'Coverage Denials', 'Pre-authorization', 'Appeals Process'],
        availability: 'Available Today',
        responseTime: '1 hour',
        casesHandled: 325,
        successRate: 95.7,
      ),
      LegalAdvisor(
        id: '5',
        name: 'Robert Wilson',
        specialization: 'Property Insurance Law',
        imageUrl: 'https://randomuser.me/api/portraits/men/42.jpg',
        rating: 4.6,
        experience: 11,
        bio: 'Handles property insurance claims, including damage from natural disasters and theft.',
        expertise: ['Property Damage', 'Natural Disasters', 'Theft Claims', 'Underinsurance'],
        availability: 'Available Tomorrow',
        responseTime: '3 hours',
        casesHandled: 456,
        successRate: 93.4,
      ),
      LegalAdvisor(
        id: '6',
        name: 'Jennifer Lee',
        specialization: 'Life Insurance Law',
        imageUrl: 'https://randomuser.me/api/portraits/women/28.jpg',
        rating: 4.8,
        experience: 13,
        bio: 'Expert in life insurance disputes, helping beneficiaries claim their rightful benefits.',
        expertise: ['Beneficiary Disputes', 'Policy Lapses', 'Contestability', 'Payout Delays'],
        availability: 'Available Now',
        responseTime: '45 minutes',
        casesHandled: 398,
        successRate: 97.2,
      ),
    ];

    return Scaffold(
      appBar: AppBar(
        title: const Text('Legal & Dispute Support'),
        centerTitle: true,
        backgroundColor: Theme.of(context).scaffoldBackgroundColor,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.search),
            onPressed: () {
              _showSearchDialog();
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text("Your Legal Ally", style: TextStyle(fontSize: 23, fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              Text(
                "Get expert help for your insurance-related legal needs.",
                style: TextStyle(fontSize: 16, color: Colors.grey[600]),
              ),
              const SizedBox(height: 12),
              // Feature Card for Filing a Dispute
              SlideTransition(
                position: _slideAnimation,
                child: _buildServiceCard(
                  context: context,
                  icon: FontAwesomeIcons.fileSignature,
                  title: "File a Claim Dispute",
                  subtitle: "Get professional help with unresolved claims.",
                  color: Colors.redAccent,
                  onTap: () {
                    Navigator.push(context, MaterialPageRoute(builder: (context) => const ClaimDisputeScreen()));
                  },
                ),
              ),
              const SizedBox(height: 6),
              SlideTransition(
                position: _slideAnimation,
                child: _buildServiceCard(
                  context: context,
                  icon: FontAwesomeIcons.scaleBalanced,
                  title: "Legal Consultation",
                  subtitle: "Schedule a consultation with our experts.",
                  color: Colors.blueAccent,
                  onTap: () {
                    _showConsultationDialog();
                  },
                ),
              ),
              const SizedBox(height: 12),
              const Text("Meet Our Legal Experts", style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              const SizedBox(height: 7),
              // List of Legal Advisors
              ListView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                itemCount: dummyAdvisors.length,
                itemBuilder: (context, index) {
                  final advisor = dummyAdvisors[index];
                  return AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    curve: Curves.easeInOut,
                    child: _buildAdvisorCard(context, advisor),
                  );
                },
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildServiceCard({
    required BuildContext context,
    required IconData icon,
    required String title,
    required String subtitle,
    required Color color,
    required VoidCallback onTap,
  }) {
    return Card(
      elevation: 4.0,
      color: Colors.white,
      shadowColor: color.withValues(alpha: 0.2),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15.0)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(15.0),
        child: Padding(
          padding: const EdgeInsets.all(10.0),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.15),
                  shape: BoxShape.circle,
                ),
                child: FaIcon(icon, size: 28, color: color),
              ),
              const SizedBox(width: 20),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: const TextStyle(fontSize: 17, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 5),
                    Text(subtitle, style: TextStyle(fontSize: 14, color: Colors.grey[700])),
                  ],
                ),
              ),
              const Icon(Icons.arrow_forward_ios, color: Colors.grey, size: 18),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildAdvisorCard(BuildContext context, LegalAdvisor advisor) {
    return Card(
      color: Colors.white,
      margin: const EdgeInsets.only(bottom: 10),
      elevation: 3.0,
      shadowColor: Colors.black.withValues(alpha: 0.05),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.0)),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => AdvisorDetailScreen(advisor: advisor)),
          );
        },
        borderRadius: BorderRadius.circular(12.0),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  CircleAvatar(radius: 30, backgroundImage: NetworkImage(advisor.imageUrl)),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(advisor.name, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 4),
                        Text(advisor.specialization, style: TextStyle(color: Colors.grey[600], fontSize: 13)),
                        const SizedBox(height: 6),
                        Row(
                          children: [
                            Icon(Icons.star, color: Colors.amber[600], size: 18),
                            const SizedBox(width: 4),
                            Text(advisor.rating.toString(), style: const TextStyle(fontWeight: FontWeight.bold)),
                            const SizedBox(width: 8),
                            Text("(${advisor.casesHandled} cases)", style: TextStyle(color: Colors.grey[600], fontSize: 12)),
                          ],
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                    decoration: BoxDecoration(
                      color: Colors.green.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(Icons.access_time, color: Colors.green, size: 14),
                        const SizedBox(width: 4),
                        Text(
                          advisor.responseTime,
                          style: const TextStyle(color: Colors.green, fontWeight: FontWeight.w600, fontSize: 12),
                        ),
                      ],
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                    decoration: BoxDecoration(
                      color: Colors.blue.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(Icons.calendar_today, color: Colors.blue, size: 14),
                        const SizedBox(width: 4),
                        Text(
                          advisor.availability,
                          style: const TextStyle(color: Colors.blue, fontWeight: FontWeight.w600, fontSize: 12),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 6),
              Row(
                mainAxisAlignment: MainAxisAlignment.end,
                children: [
                  TextButton.icon(
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => ChatScreen(advisor: advisor)),
                      );
                    },
                    icon: const Icon(FontAwesomeIcons.solidMessage, size: 16),
                    label: const Text('Chat'),
                    style: TextButton.styleFrom(
                      foregroundColor: Theme.of(context).primaryColor,
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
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

  void _showSearchDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Search Legal Advisors'),
          content: const TextField(
            decoration: InputDecoration(
              hintText: 'Search by name or specialization...',
              prefixIcon: Icon(Icons.search),
            ),
          ),
          actions: <Widget>[
            TextButton(
              child: const Text('Cancel'),
              onPressed: () {
                Navigator.of(context).pop();
              },
            ),
            TextButton(
              child: const Text('Search'),
              onPressed: () {
                Navigator.of(context).pop();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Search results would appear here')),
                );
              },
            ),
          ],
        );
      },
    );
  }

  void _showConsultationDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Schedule a Consultation'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const ListTile(
                leading: Icon(Icons.video_call),
                title: Text('Video Consultation'),
                subtitle: Text('30 minutes - \$50'),
              ),
              const ListTile(
                leading: Icon(Icons.phone),
                title: Text('Phone Consultation'),
                subtitle: Text('20 minutes - \$30'),
              ),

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
              child: const Text('Continue'),
              onPressed: () {
                Navigator.of(context).pop();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Consultation scheduling would open here')),
                );
              },
            ),
          ],
        );
      },
    );
  }
}

// --- SCREEN 2: CLAIM DISPUTE FORM SCREEN ---

class ClaimDisputeScreen extends StatefulWidget {
  const ClaimDisputeScreen({super.key});

  @override
  State<ClaimDisputeScreen> createState() => ClaimDisputeScreenState();
}

class ClaimDisputeScreenState extends State<ClaimDisputeScreen> with TickerProviderStateMixin {
  final _formKey = GlobalKey<FormState>();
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

  void _submitDispute() {
    if (_formKey.currentState!.validate()) {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(
          builder: (context) => const SubmissionSuccessScreen(
            title: 'Dispute Filed Successfully!',
            message: 'Our legal team will review your case and contact you within 2 business days.',
          ),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('File a Claim Dispute'),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: FadeTransition(
        opacity: _animation,
        child: Form(
          key: _formKey,
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.red.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Row(
                    children: [
                      const Icon(Icons.info, color: Colors.red),
                      const SizedBox(width: 12),
                      const Expanded(
                        child: Text(
                          "Provide details about your claim dispute. Our team is here to help.",
                          style: TextStyle(color: Colors.red, fontSize: 15),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 24),
                TextFormField(
                  decoration: _inputDecoration('Policy Number', FontAwesomeIcons.hashtag),
                  validator: (value) => (value == null || value.isEmpty) ? 'Please enter your policy number' : null,
                ),
                const SizedBox(height: 16),
                TextFormField(
                  decoration: _inputDecoration('Claim ID (if available)', FontAwesomeIcons.fileInvoice),
                ),
                const SizedBox(height: 16),
                TextFormField(
                  decoration: _inputDecoration('Insurance Company', FontAwesomeIcons.building),
                  validator: (value) => (value == null || value.isEmpty) ? 'Please enter insurance company name' : null,
                ),
                const SizedBox(height: 16),
                TextFormField(
                  maxLines: 5,
                  decoration: _inputDecoration('Describe Your Dispute', FontAwesomeIcons.comment).copyWith(alignLabelWithHint: true),
                  validator: (value) => (value == null || value.isEmpty) ? 'Please describe your dispute' : null,
                ),
                const SizedBox(height: 24),
                OutlinedButton.icon(
                  icon: const FaIcon(FontAwesomeIcons.paperclip, size: 16),
                  label: const Text('Attach Supporting Documents'),
                  onPressed: () {
                    _showDocumentPicker();
                  },
                  style: OutlinedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                ),
                const SizedBox(height: 24),
                ElevatedButton(
                  onPressed: _submitDispute,
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    backgroundColor: Theme.of(context).primaryColor,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  child: const Text('Submit for Review', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  InputDecoration _inputDecoration(String label, [IconData? icon]) {
    return InputDecoration(
      labelText: label,
      prefixIcon: icon != null ? Icon(icon) : null,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
      filled: true,
      fillColor: Colors.white,
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
    );
  }

  void _showDocumentPicker() {
    showModalBottomSheet(
      context: context,
      builder: (BuildContext context) {
        return Container(
          padding: const EdgeInsets.all(16),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const ListTile(
                leading: Icon(Icons.camera),
                title: Text('Take a Photo'),
              ),
              const ListTile(
                leading: Icon(Icons.image),
                title: Text('Choose from Gallery'),
              ),
              const ListTile(
                leading: Icon(Icons.file_present),
                title: Text('Choose a Document'),
              ),
              const SizedBox(height: 16),
              ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Document attached successfully')),
                  );
                },
                child: const Text('Done'),
              ),
            ],
          ),
        );
      },
    );
  }
}

// --- SCREEN 3: SUBMISSION SUCCESS SCREEN ---

class SubmissionSuccessScreen extends StatelessWidget {
  final String title;
  final String message;

  const SubmissionSuccessScreen({super.key, required this.title, required this.message});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              TweenAnimationBuilder<double>(
                tween: Tween<double>(begin: 0, end: 1),
                duration: const Duration(milliseconds: 800),
                builder: (context, value, child) {
                  return Transform.scale(
                    scale: value,
                    child: child,
                  );
                },
                child: CircleAvatar(
                  radius: 50,
                  backgroundColor: Colors.green.withValues(alpha: 0.15),
                  child: const FaIcon(FontAwesomeIcons.solidCircleCheck, color: Colors.green, size: 50),
                ),
              ),
              const SizedBox(height: 24),
              Text(
                title,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 12),
              Text(
                message,
                textAlign: TextAlign.center,
                style: TextStyle(color: Colors.grey[700], fontSize: 16),
              ),
              const SizedBox(height: 32),
              ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                },
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(horizontal: 40, vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
                child: const Text('Done'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// --- SCREEN 4: ADVISOR DETAIL SCREEN ---

class AdvisorDetailScreen extends StatelessWidget {
  final LegalAdvisor advisor;

  const AdvisorDetailScreen({super.key, required this.advisor});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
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
            // Profile Header
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.05),
                    blurRadius: 10,
                    spreadRadius: 5,
                  )
                ],
              ),
              child: Column(
                children: [
                  Row(
                    children: [
                      CircleAvatar(radius: 40, backgroundImage: NetworkImage(advisor.imageUrl)),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              advisor.name,
                              style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              advisor.specialization,
                              style: TextStyle(color: Colors.grey[600], fontSize: 16),
                            ),
                            const SizedBox(height: 8),
                            Row(
                              children: [
                                Row(
                                  children: [
                                    const Icon(Icons.star, color: Colors.amber, size: 16),
                                    const SizedBox(width: 4),
                                    Text(
                                      advisor.rating.toString(),
                                      style: const TextStyle(fontWeight: FontWeight.bold),
                                    ),
                                  ],
                                ),
                                const SizedBox(width: 16),
                                Text(
                                  "${advisor.experience} years experience",
                                  style: TextStyle(color: Colors.grey[600], fontSize: 14),
                                ),
                              ],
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
                      _buildStatCard('Cases', advisor.casesHandled.toString()),
                      _buildStatCard('Success', '${advisor.successRate}%'),
                      _buildStatCard('Response', advisor.responseTime),
                    ],
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            // Bio Section
            const Text(
              'About',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Text(
              advisor.bio,
              style: TextStyle(color: Colors.grey[700], fontSize: 16, height: 1.5),
            ),
            const SizedBox(height: 24),
            // Expertise Section
            const Text(
              'Areas of Expertise',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: advisor.expertise.map((skill) => Container(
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
              )).toList(),
            ),
            const SizedBox(height: 24),
            // Availability Section
            const Text(
              'Availability',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.green.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Row(
                children: [
                  const Icon(Icons.access_time, color: Colors.green),
                  const SizedBox(width: 12),
                  Text(
                    advisor.availability,
                    style: const TextStyle(
                      color: Colors.green,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            // Action Buttons
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => ChatScreen(advisor: advisor)),
                      );
                    },
                    icon: const Icon(FontAwesomeIcons.solidMessage),
                    label: const Text('Chat'),
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: () {
                      _showConsultationOptions(context);
                    },
                    icon: const Icon(FontAwesomeIcons.calendar),
                    label: const Text('Book'),
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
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

  Widget _buildStatCard(String label, String value) {
    return Column(
      children: [
        Text(
          value,
          style: const TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.bold,
          ),
        ),
        Text(
          label,
          style: TextStyle(
            color: Colors.grey[600],
            fontSize: 14,
          ),
        ),
      ],
    );
  }

  void _showConsultationOptions(BuildContext context) {
    showModalBottomSheet(
      context: context,
      builder: (BuildContext context) {
        return Container(
          padding: const EdgeInsets.all(16),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Text(
                'Schedule a Consultation',
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              ListTile(
                leading: const Icon(Icons.video_call),
                title: const Text('Video Consultation'),
                subtitle: const Text('30 minutes - \$50'),
                trailing: ElevatedButton(
                  onPressed: () {
                    Navigator.pop(context);
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Video consultation scheduled')),
                    );
                  },
                  child: const Text('Book'),
                ),
              ),
              ListTile(
                leading: const Icon(Icons.phone),
                title: const Text('Phone Consultation'),
                subtitle: const Text('20 minutes - \$30'),
                trailing: ElevatedButton(
                  onPressed: () {
                    Navigator.pop(context);
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Phone consultation scheduled')),
                    );
                  },
                  child: const Text('Book'),
                ),
              ),
              ListTile(
                leading: const Icon(Icons.message),
                title: const Text('Chat Consultation'),
                subtitle: const Text('Unlimited - \$20/day'),
                trailing: ElevatedButton(
                  onPressed: () {
                    Navigator.pop(context);
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Chat consultation scheduled')),
                    );
                  },
                  child: const Text('Book'),
                ),
              ),
              const SizedBox(height: 16),
            ],
          ),
        );
      },
    );
  }
}

// --- SCREEN 5: CHAT SCREEN ---

class ChatScreen extends StatefulWidget {
  final LegalAdvisor advisor;

  const ChatScreen({super.key, required this.advisor});

  @override
  State<ChatScreen> createState() => ChatScreenState();
}

class ChatScreenState extends State<ChatScreen> {
  final TextEditingController _messageController = TextEditingController();
  final List<ChatMessage> _messages = [];
  final ScrollController _scrollController = ScrollController();

  @override
  void initState() {
    super.initState();
    _messages.add(ChatMessage(
      text: "Hello! I'm ${widget.advisor.name}. How can I help you with your legal concerns today?",
      isUser: false,
      time: DateTime.now(),
    ));
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Row(
          children: [
            CircleAvatar(radius: 16, backgroundImage: NetworkImage(widget.advisor.imageUrl)),
            const SizedBox(width: 8),
            Text(widget.advisor.name),
          ],
        ),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: Column(
        children: [
          Expanded(
            child: ListView.builder(
              controller: _scrollController,
              padding: const EdgeInsets.all(16),
              itemCount: _messages.length,
              itemBuilder: (context, index) {
                final message = _messages[index];
                return _buildMessageBubble(message);
              },
            ),
          ),
          _buildMessageInput(),
        ],
      ),
    );
  }

  Widget _buildMessageBubble(ChatMessage message) {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      child: Row(
        mainAxisAlignment: message.isUser ? MainAxisAlignment.end : MainAxisAlignment.start,
        children: [
          if (!message.isUser)
            CircleAvatar(radius: 16, backgroundImage: NetworkImage(widget.advisor.imageUrl)),
          const SizedBox(width: 8),
          Flexible(
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
              decoration: BoxDecoration(
                color: message.isUser
                    ? Theme.of(context).primaryColor
                    : Colors.grey.shade200,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    message.text,
                    style: TextStyle(
                      color: message.isUser ? Colors.white : Colors.black,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    _formatTime(message.time),
                    style: TextStyle(
                      color: message.isUser ? Colors.white70 : Colors.black54,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
          ),
          if (message.isUser)
            const SizedBox(width: 8),
          if (message.isUser)
            const CircleAvatar(radius: 16, backgroundColor: Colors.blue, child: Icon(Icons.person, color: Colors.white)),
        ],
      ),
    );
  }

  Widget _buildMessageInput() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
            offset: const Offset(0, -5),
          )
        ],
      ),
      child: Row(
        children: [
          IconButton(
            icon: const Icon(Icons.attach_file),
            onPressed: () {
              _showAttachmentOptions();
            },
          ),
          Expanded(
            child: TextField(
              controller: _messageController,
              decoration: InputDecoration(
                hintText: 'Type a message...',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(24),
                  borderSide: BorderSide.none,
                ),
                filled: true,
                fillColor: Colors.grey.shade100,
                contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              ),
            ),
          ),
          IconButton(
            icon: const Icon(Icons.send),
            onPressed: _sendMessage,
          ),
        ],
      ),
    );
  }

  void _sendMessage() {
    if (_messageController.text.trim().isNotEmpty) {
      setState(() {
        _messages.add(ChatMessage(
          text: _messageController.text,
          isUser: true,
          time: DateTime.now(),
        ));
        _messageController.clear();
      });

      // Simulate a response after a short delay
      Future.delayed(const Duration(seconds: 1), () {
        setState(() {
          _messages.add(ChatMessage(
            text: "Thank you for your message. I'll review your case and get back to you shortly.",
            isUser: false,
            time: DateTime.now(),
          ));
        });
        _scrollController.animateTo(
          _scrollController.position.maxScrollExtent,
          duration: const Duration(milliseconds: 300),
          curve: Curves.easeOut,
        );
      });

      _scrollController.animateTo(
        _scrollController.position.maxScrollExtent,
        duration: const Duration(milliseconds: 300),
        curve: Curves.easeOut,
      );
    }
  }

  void _showAttachmentOptions() {
    showModalBottomSheet(
      context: context,
      builder: (BuildContext context) {
        return Container(
          padding: const EdgeInsets.all(16),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const ListTile(
                leading: Icon(Icons.camera),
                title: Text('Take a Photo'),
              ),
              const ListTile(
                leading: Icon(Icons.image),
                title: Text('Choose from Gallery'),
              ),
              const ListTile(
                leading: Icon(Icons.file_present),
                title: Text('Choose a Document'),
              ),
              const SizedBox(height: 16),
            ],
          ),
        );
      },
    );
  }

  String _formatTime(DateTime time) {
    return '${time.hour}:${time.minute.toString().padLeft(2, '0')}';
  }
}

class ChatMessage {
  final String text;
  final bool isUser;
  final DateTime time;

  ChatMessage({required this.text, required this.isUser, required this.time});
}