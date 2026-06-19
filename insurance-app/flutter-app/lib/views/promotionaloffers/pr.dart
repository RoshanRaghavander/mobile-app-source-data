import 'package:dotted_border/dotted_border.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';

// --- Main App Entry Point ---



// --- Data Model for an Offer ---
class Offer {
  final String id;
  final String title;
  final String subtitle;
  final String promoCode;
  final DateTime expiryDate;
  final String imageUrl;
  final IconData icon;
  final Color color;
  final List<String> terms;

  Offer({
    required this.id,
    required this.title,
    required this.subtitle,
    required this.promoCode,
    required this.expiryDate,
    required this.imageUrl,
    required this.icon,
    required this.color,
    required this.terms,
  });
}

// SCREEN 1: List of Promotional Offers
class PromotionalOffersScreenswsws extends StatelessWidget {
  PromotionalOffersScreenswsws({super.key});

  final List<Offer> offers = [
    Offer(
      id: 'festive23',
      title: 'Festive Bonanza',
      subtitle: 'Flat 20% off on all Health Insurance plans.',
      promoCode: 'FESTIVE20',
      expiryDate: DateTime(2023, 12, 31),
      imageUrl: 'https://picsum.photos/seed/festival/800/600',
      icon: FontAwesomeIcons.gifts,
      color: Colors.orange.shade700,
      terms: ['Offer valid for new customers only.', 'Cannot be combined with other offers.', 'Minimum premium of \$100 applies.'],
    ),
    Offer(
      id: 'combo01',
      title: 'Family Combo Deal',
      subtitle: 'Bundle Health + Life insurance and save 15%.',
      promoCode: 'FAMILY15',
      expiryDate: DateTime(2024, 1, 31),
      imageUrl: 'https://picsum.photos/seed/family/800/600',
      icon: FontAwesomeIcons.users,
      color: Colors.blue.shade700,
      terms: ['Applicable on bundling at least 2 plans.', 'Discount applied on the total premium.', 'Offer valid on annual payment mode.'],
    ),
    Offer(
      id: 'car23',
      title: 'Monsoon Car Care',
      subtitle: 'Get a free roadside assistance package.',
      promoCode: 'MONSOON',
      expiryDate: DateTime(2023, 11, 30),
      imageUrl: 'https://picsum.photos/seed/rain/800/600',
      icon: FontAwesomeIcons.car,
      color: Colors.teal.shade700,
      terms: ['Valid on comprehensive vehicle insurance policies.', 'Roadside assistance package worth \$50.', 'Offer is non-transferable.'],
    ),
    Offer(
      id: 'health23',
      title: 'Health Plus',
      subtitle: 'Get additional coverage for COVID-19 at no extra cost.',
      promoCode: 'HEALTHPLUS',
      expiryDate: DateTime(2023, 12, 15),
      imageUrl: 'https://picsum.photos/seed/health/800/600',
      icon: FontAwesomeIcons.heartPulse,
      color: Colors.red.shade700,
      terms: ['Valid on all health insurance policies.', 'Coverage includes hospitalization and treatment.', 'Available for new and existing customers.'],
    ),
    Offer(
      id: 'travel23',
      title: 'Travel Safe',
      subtitle: '30% discount on international travel insurance.',
      promoCode: 'TRAVEL30',
      expiryDate: DateTime(2023, 12, 31),
      imageUrl: 'https://picsum.photos/seed/travel/800/600',
      icon: FontAwesomeIcons.plane,
      color: Colors.indigo.shade700,
      terms: ['Valid for trips up to 90 days.', 'Covers trip cancellation, medical expenses, and baggage loss.', 'Must be purchased 7 days before departure.'],
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Promotions & Offers'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16.0),
        itemCount: offers.length,
        itemBuilder: (context, index) {
          return _buildOfferCard(context, offers[index]);
        },
      ),
    );
  }

  Widget _buildOfferCard(BuildContext context, Offer offer) {
    return Card(
      elevation: 6.0,
      margin: const EdgeInsets.only(bottom: 20.0),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      clipBehavior: Clip.antiAlias,
      shadowColor: offer.color.withValues(alpha: 0.3),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => OfferDetailScreen(offer: offer)),
          );
        },
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Stack(
              children: [
                Image.network(
                  offer.imageUrl,
                  height: 160,
                  width: double.infinity,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stackTrace) => Container(
                    height: 160,
                    color: Colors.grey.shade200,
                    child: const Icon(Icons.broken_image, color: Colors.grey),
                  ),
                ),
                Container(
                  height: 160,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [Colors.black.withValues(alpha: 0.6), Colors.transparent],
                      begin: Alignment.bottomCenter,
                      end: Alignment.center,
                    ),
                  ),
                ),
                Positioned(
                  bottom: 16,
                  left: 16,
                  child: Text(
                    offer.title,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 24,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ],
            ),
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(offer.subtitle, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w500)),
                  const SizedBox(height: 12),
                  SingleChildScrollView(
                    scrollDirection: Axis.horizontal,
                    child: Row(
                      children: [
                        FaIcon(FontAwesomeIcons.ticket, size: 16, color: offer.color),
                        const SizedBox(width: 8),
                        Text('Use Code: ${offer.promoCode}', style: TextStyle(fontWeight: FontWeight.bold, color: offer.color)),
                        FaIcon(FontAwesomeIcons.solidClock, size: 16, color: Colors.grey.shade600),
                        const SizedBox(width: 8),
                        Text('Expires: ${DateFormat.yMMMd().format(offer.expiryDate)}', style: TextStyle(color: Colors.grey.shade600)),
                      ],
                    ),
                  )
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// SCREEN 2: Offer Detail Screen
class OfferDetailScreen extends StatelessWidget {
  final Offer offer;

  const OfferDetailScreen({super.key, required this.offer});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: CustomScrollView(
        slivers: [
          SliverAppBar(
            expandedHeight: 250,
            pinned: true,
            stretch: true,
            backgroundColor: offer.color,
            flexibleSpace: FlexibleSpaceBar(
              title: Text(offer.title, style: const TextStyle(fontWeight: FontWeight.bold)),
              background: Image.network(
                offer.imageUrl,
                fit: BoxFit.cover,
                color: Colors.black.withValues(alpha: 0.5),
                colorBlendMode: BlendMode.darken,
              ),
            ),
          ),
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.all(24.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(offer.subtitle, style: Theme.of(context).textTheme.headlineSmall?.copyWith(fontWeight: FontWeight.w600)),
                  const SizedBox(height: 24),
                  _buildPromoCodeSection(context),
                  const SizedBox(height: 24),
                  Text('Terms & Conditions', style: Theme.of(context).textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 16),
                  ...offer.terms.map((term) => _buildTermRow(term)),
                  const SizedBox(height: 24),
                  Text('How to Avail This Offer', style: Theme.of(context).textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 16),
                  _buildStepsList(),
                ],
              ),
            ),
          )
        ],
      ),
      bottomNavigationBar: _buildAvailButton(context),
    );
  }

  Widget _buildPromoCodeSection(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Your Promo Code',
          style: TextStyle(fontSize: 16, color: Colors.grey),
        ),
        const SizedBox(height: 8),
        Card(
          elevation: 0,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: Padding(
            padding: const EdgeInsets.all(12.0),
            child: DottedBorder(
              color: offer.color,
              strokeWidth: 2,
              borderType: BorderType.RRect,
              radius: const Radius.circular(8),
              dashPattern: const [8, 4],
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      offer.promoCode,
                      style: TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        color: offer.color,
                        letterSpacing: 1.5,
                      ),
                    ),
                    InkWell(
                      onTap: () {
                        Clipboard.setData(ClipboardData(text: offer.promoCode));
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Promo code copied!')),
                        );
                      },
                      child: Row(
                        children: [
                          Icon(Icons.copy, size: 20, color: offer.color),
                          const SizedBox(width: 4),
                          Text('COPY', style: TextStyle(color: offer.color)),
                        ],
                      ),
                    )
                  ],
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildTermRow(String term) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Padding(
            padding: const EdgeInsets.only(top: 4.0),
            child: FaIcon(FontAwesomeIcons.circleDot, size: 14, color: Colors.grey.shade600),
          ),
          const SizedBox(width: 16),
          Expanded(child: Text(term, style: const TextStyle(fontSize: 16, height: 1.4))),
        ],
      ),
    );
  }

  Widget _buildStepsList() {
    return Column(
      children: [
        _buildStepItem(1, 'Select your insurance plan'),
        _buildStepItem(2, 'Enter the promo code at checkout'),
        _buildStepItem(3, 'Discount will be applied automatically'),
        _buildStepItem(4, 'Complete your purchase'),
      ],
    );
  }

  Widget _buildStepItem(int stepNumber, String stepText) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 16.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 28,
            height: 28,
            decoration: BoxDecoration(
              color: offer.color,
              shape: BoxShape.circle,
            ),
            child: Center(
              child: Text(
                stepNumber.toString(),
                style: const TextStyle(
                  color: Colors.white,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Text(
              stepText,
              style: const TextStyle(fontSize: 16),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAvailButton(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: ElevatedButton.icon(
        icon: const Icon(Icons.check_circle_outline),
        label: const Text('AVAIL OFFER NOW'),
        onPressed: () {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Applying offer: ${offer.promoCode}... (Demo)')),
          );
        },
        style: ElevatedButton.styleFrom(
          backgroundColor: offer.color,
          padding: const EdgeInsets.symmetric(vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white),
        ),
      ),
    );
  }
}

// SCREEN 3: Policies Screen
class PoliciesScreen extends StatelessWidget {
  const PoliciesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Policies'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _buildPolicyCard(
            context,
            type: 'Health Insurance',
            policyNumber: 'HLTH-2023-5678',
            provider: 'HealthGuard Insurance',
            coverageAmount: '\$500,000',
            premium: '\$120/month',
            validUntil: 'Dec 31, 2023',
            color: Colors.blue.shade700,
            icon: FontAwesomeIcons.heartPulse,
          ),
          const SizedBox(height: 16),
          _buildPolicyCard(
            context,
            type: 'Car Insurance',
            policyNumber: 'AUTO-2023-9012',
            provider: 'SafeDrive Insurance',
            coverageAmount: '\$100,000',
            premium: '\$85/month',
            validUntil: 'Jun 15, 2024',
            color: Colors.teal.shade700,
            icon: FontAwesomeIcons.car,
          ),
          const SizedBox(height: 16),
          _buildPolicyCard(
            context,
            type: 'Home Insurance',
            policyNumber: 'HOME-2023-3456',
            provider: 'SecureHome Insurance',
            coverageAmount: '\$750,000',
            premium: '\$95/month',
            validUntil: 'Mar 22, 2024',
            color: Colors.green.shade700,
            icon: FontAwesomeIcons.house,
          ),
          const SizedBox(height: 16),
          _buildPolicyCard(
            context,
            type: 'Life Insurance',
            policyNumber: 'LIFE-2023-7890',
            provider: 'LifeShield Insurance',
            coverageAmount: '\$1,000,000',
            premium: '\$150/month',
            validUntil: 'Sep 10, 2043',
            color: Colors.purple.shade700,
            icon: FontAwesomeIcons.person,
          ),
        ],
      ),
    );
  }

  Widget _buildPolicyCard(
      BuildContext context, {
        required String type,
        required String policyNumber,
        required String provider,
        required String coverageAmount,
        required String premium,
        required String validUntil,
        required Color color,
        required IconData icon,
      }) {
    return Card(
      elevation: 4,
      shadowColor: color.withValues(alpha: 0.2),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => PolicyDetailScreen(
                type: type,
                policyNumber: policyNumber,
                provider: provider,
                coverageAmount: coverageAmount,
                premium: premium,
                validUntil: validUntil,
                color: color,
                icon: icon,
              ),
            ),
          );
        },
        borderRadius: BorderRadius.circular(16),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: color.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: FaIcon(
                      icon,
                      color: color,
                      size: 24,
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          type,
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          policyNumber,
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey.shade600,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Icon(
                    Icons.chevron_right,
                    color: Colors.grey.shade400,
                  ),
                ],
              ),
              const SizedBox(height: 16),
              const Divider(),
              const SizedBox(height: 16),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildPolicyDetail('Provider', provider),
                  _buildPolicyDetail('Coverage', coverageAmount),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildPolicyDetail('Premium', premium),
                  _buildPolicyDetail('Valid Until', validUntil),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPolicyDetail(String label, String value) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: Colors.grey.shade600,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
      ],
    );
  }
}

// SCREEN 4: Policy Detail Screen
class PolicyDetailScreen extends StatelessWidget {
  final String type;
  final String policyNumber;
  final String provider;
  final String coverageAmount;
  final String premium;
  final String validUntil;
  final Color color;
  final IconData icon;

  const PolicyDetailScreen({
    super.key,
    required this.type,
    required this.policyNumber,
    required this.provider,
    required this.coverageAmount,
    required this.premium,
    required this.validUntil,
    required this.color,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('$type Details'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              elevation: 4,
              shadowColor: color.withValues(alpha: 0.2),
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: color.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: FaIcon(
                            icon,
                            color: color,
                            size: 32,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                type,
                                style: const TextStyle(
                                  fontSize: 22,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                policyNumber,
                                style: TextStyle(
                                  fontSize: 14,
                                  color: Colors.grey.shade600,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    const Divider(),
                    const SizedBox(height: 16),
                    _buildDetailRow('Provider', provider),
                    const SizedBox(height: 12),
                    _buildDetailRow('Coverage Amount', coverageAmount),
                    const SizedBox(height: 12),
                    _buildDetailRow('Premium', premium),
                    const SizedBox(height: 12),
                    _buildDetailRow('Valid Until', validUntil),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Coverage Details',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildCoverageItem('Hospitalization', 'Up to $coverageAmount'),
                    const SizedBox(height: 12),
                    _buildCoverageItem('Emergency Services', 'Up to \$50,000'),
                    const SizedBox(height: 12),
                    _buildCoverageItem('Prescription Drugs', 'Up to \$25,000'),
                    const SizedBox(height: 12),
                    _buildCoverageItem('Outpatient Care', 'Up to \$10,000'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Policy Documents',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildDocumentItem('Policy Certificate', 'PDF, 2.4 MB'),
                    const SizedBox(height: 12),
                    _buildDocumentItem('Terms & Conditions', 'PDF, 1.8 MB'),
                    const SizedBox(height: 12),
                    _buildDocumentItem('Coverage Summary', 'PDF, 0.9 MB'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.file_download),
                label: const Text('DOWNLOAD POLICY'),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Downloading policy document...')),
                  );
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: color,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 16,
            color: Colors.grey.shade600,
          ),
        ),
        Text(
          value,
          style: const TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.w600,
          ),
        ),
      ],
    );
  }

  Widget _buildCoverageItem(String title, String coverage) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Row(
          children: [
            Container(
              width: 8,
              height: 8,
              decoration: BoxDecoration(
                color: color,
                shape: BoxShape.circle,
              ),
            ),
            const SizedBox(width: 12),
            Text(
              title,
              style: const TextStyle(fontSize: 16),
            ),
          ],
        ),
        Text(
          coverage,
          style: TextStyle(
            fontSize: 14,
            color: Colors.grey.shade600,
          ),
        ),
      ],
    );
  }

  Widget _buildDocumentItem(String title, String size) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Row(
          children: [
            const Icon(
              Icons.picture_as_pdf,
              color: Colors.red,
              size: 20,
            ),
            const SizedBox(width: 12),
            Text(
              title,
              style: const TextStyle(fontSize: 16),
            ),
          ],
        ),
        Text(
          size,
          style: TextStyle(
            fontSize: 14,
            color: Colors.grey.shade600,
          ),
        ),
      ],
    );
  }
}

// SCREEN 5: Claims Screen
class ClaimsScreen extends StatelessWidget {
  const ClaimsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Claims'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _buildClaimCard(
            context,
            id: 'CLM-2023-7890',
            type: 'Health Insurance',
            date: 'Oct 15, 2023',
            amount: '\$1,250.00',
            status: 'Approved',
            statusColor: Colors.green.shade700,
            icon: FontAwesomeIcons.heartPulse,
          ),
          const SizedBox(height: 16),
          _buildClaimCard(
            context,
            id: 'CLM-2023-4567',
            type: 'Car Insurance',
            date: 'Sep 28, 2023',
            amount: '\$850.00',
            status: 'Processing',
            statusColor: Colors.orange.shade700,
            icon: FontAwesomeIcons.car,
          ),
          const SizedBox(height: 16),
          _buildClaimCard(
            context,
            id: 'CLM-2023-2345',
            type: 'Home Insurance',
            date: 'Aug 12, 2023',
            amount: '\$2,100.00',
            status: 'Rejected',
            statusColor: Colors.red.shade700,
            icon: FontAwesomeIcons.house,
          ),
          const SizedBox(height: 24),
          Text(
            'File a New Claim',
            style: Theme.of(context).textTheme.titleLarge?.copyWith(
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          Card(
            elevation: 4,
            shadowColor: Colors.green.shade700.withValues(alpha: 0.2),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                children: [
                  _buildClaimTypeOption(
                    context,
                    title: 'Health Insurance Claim',
                    icon: FontAwesomeIcons.heartPulse,
                    color: Colors.blue.shade700,
                  ),
                  const SizedBox(height: 16),
                  _buildClaimTypeOption(
                    context,
                    title: 'Car Insurance Claim',
                    icon: FontAwesomeIcons.car,
                    color: Colors.teal.shade700,
                  ),
                  const SizedBox(height: 16),
                  _buildClaimTypeOption(
                    context,
                    title: 'Home Insurance Claim',
                    icon: FontAwesomeIcons.house,
                    color: Colors.green.shade700,
                  ),
                  const SizedBox(height: 16),
                  _buildClaimTypeOption(
                    context,
                    title: 'Life Insurance Claim',
                    icon: FontAwesomeIcons.person,
                    color: Colors.purple.shade700,
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildClaimCard(
      BuildContext context, {
        required String id,
        required String type,
        required String date,
        required String amount,
        required String status,
        required Color statusColor,
        required IconData icon,
      }) {
    return Card(
      elevation: 4,
      shadowColor: statusColor.withValues(alpha: 0.2),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => ClaimDetailScreen(
                id: id,
                type: type,
                date: date,
                amount: amount,
                status: status,
                statusColor: statusColor,
                icon: icon,
              ),
            ),
          );
        },
        borderRadius: BorderRadius.circular(16),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: statusColor.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: FaIcon(
                      icon,
                      color: statusColor,
                      size: 24,
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          type,
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          id,
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey.shade600,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Icon(
                    Icons.chevron_right,
                    color: Colors.grey.shade400,
                  ),
                ],
              ),
              const SizedBox(height: 16),
              const Divider(),
              const SizedBox(height: 16),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildClaimDetail('Date', date),
                  _buildClaimDetail('Amount', amount),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildClaimDetail('Status', status, statusColor: statusColor),
                  _buildClaimDetail('View Details', '', isLink: true),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildClaimDetail(String label, String value, {Color? statusColor, bool isLink = false}) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: Colors.grey.shade600,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w600,
            color: isLink ? Colors.blue.shade700 : (statusColor ?? Colors.black),
          ),
        ),
      ],
    );
  }

  Widget _buildClaimTypeOption(
      BuildContext context, {
        required String title,
        required IconData icon,
        required Color color,
      }) {
    return Card(
      elevation: 2,
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => FileClaimScreen(
                type: title,
                icon: icon,
                color: color,
              ),
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: FaIcon(
                  icon,
                  color: color,
                  size: 24,
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Text(
                  title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ),
              Icon(
                Icons.chevron_right,
                color: Colors.grey.shade400,
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// SCREEN 6: Claim Detail Screen
class ClaimDetailScreen extends StatelessWidget {
  final String id;
  final String type;
  final String date;
  final String amount;
  final String status;
  final Color statusColor;
  final IconData icon;

  const ClaimDetailScreen({
    super.key,
    required this.id,
    required this.type,
    required this.date,
    required this.amount,
    required this.status,
    required this.statusColor,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Claim $id'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              elevation: 4,
              shadowColor: statusColor.withValues(alpha: 0.2),
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: statusColor.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: FaIcon(
                            icon,
                            color: statusColor,
                            size: 32,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                type,
                                style: const TextStyle(
                                  fontSize: 22,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                id,
                                style: TextStyle(
                                  fontSize: 14,
                                  color: Colors.grey.shade600,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    const Divider(),
                    const SizedBox(height: 16),
                    _buildDetailRow('Date Filed', date),
                    const SizedBox(height: 12),
                    _buildDetailRow('Claim Amount', amount),
                    const SizedBox(height: 12),
                    _buildDetailRow('Status', status, statusColor: statusColor),
                    const SizedBox(height: 12),
                    _buildDetailRow('Processed Date', 'Oct 20, 2023'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Claim Details',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildClaimDetailItem('Service Provider', 'City General Hospital'),
                    const SizedBox(height: 12),
                    _buildClaimDetailItem('Service Date', 'Oct 10, 2023'),
                    const SizedBox(height: 12),
                    _buildClaimDetailItem('Diagnosis', 'Appendicitis'),
                    const SizedBox(height: 12),
                    _buildClaimDetailItem('Treatment', 'Appendectomy'),
                    const SizedBox(height: 12),
                    _buildClaimDetailItem('Total Bill', '\$1,850.00'),
                    const SizedBox(height: 12),
                    _buildClaimDetailItem('Approved Amount', '\$1,250.00'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Documents',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildDocumentItem('Medical Report', 'PDF, 1.2 MB'),
                    const SizedBox(height: 12),
                    _buildDocumentItem('Hospital Bill', 'PDF, 0.8 MB'),
                    const SizedBox(height: 12),
                    _buildDocumentItem('Prescription', 'PDF, 0.3 MB'),
                    const SizedBox(height: 12),
                    _buildDocumentItem('Discharge Summary', 'PDF, 0.7 MB'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Claim History',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildHistoryItem(
                      'Oct 15, 2023',
                      'Claim filed',
                      'Your claim has been successfully submitted.',
                      Colors.blue.shade700,
                    ),
                    const SizedBox(height: 12),
                    _buildHistoryItem(
                      'Oct 18, 2023',
                      'Under review',
                      'Your claim is being reviewed by our team.',
                      Colors.orange.shade700,
                    ),
                    const SizedBox(height: 12),
                    _buildHistoryItem(
                      'Oct 20, 2023',
                      'Approved',
                      'Your claim has been approved and payment is being processed.',
                      Colors.green.shade700,
                    ),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.download),
                label: const Text('DOWNLOAD CLAIM DOCUMENT'),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Downloading claim document...')),
                  );
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: statusColor,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value, {Color? statusColor}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 16,
            color: Colors.grey.shade600,
          ),
        ),
        Text(
          value,
          style: TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.w600,
            color: statusColor ?? Colors.black,
          ),
        ),
      ],
    );
  }

  Widget _buildClaimDetailItem(String label, String value) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 120,
          child: Text(
            label,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.shade600,
            ),
          ),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w600,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildDocumentItem(String title, String size) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Row(
          children: [
            const Icon(
              Icons.picture_as_pdf,
              color: Colors.red,
              size: 20,
            ),
            const SizedBox(width: 12),
            Text(
              title,
              style: const TextStyle(fontSize: 16),
            ),
          ],
        ),
        Text(
          size,
          style: TextStyle(
            fontSize: 14,
            color: Colors.grey.shade600,
          ),
        ),
      ],
    );
  }

  Widget _buildHistoryItem(String date, String title, String description, Color color) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Column(
          children: [
            Container(
              width: 12,
              height: 12,
              decoration: BoxDecoration(
                color: color,
                shape: BoxShape.circle,
              ),
            ),
            if (date != 'Oct 20, 2023')
              Container(
                width: 2,
                height: 40,
                color: Colors.grey.shade300,
              ),
          ],
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    title,
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: color,
                    ),
                  ),
                  Text(
                    date,
                    style: TextStyle(
                      fontSize: 12,
                      color: Colors.grey.shade600,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 4),
              Text(
                description,
                style: const TextStyle(fontSize: 14),
              ),
            ],
          ),
        ),
      ],
    );
  }
}

// SCREEN 7: File Claim Screen
class FileClaimScreen extends StatelessWidget {
  final String type;
  final IconData icon;
  final Color color;

  const FileClaimScreen({
    super.key,
    required this.type,
    required this.icon,
    required this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('File $type'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              elevation: 4,
              shadowColor: color.withValues(alpha: 0.2),
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: color.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: FaIcon(
                            icon,
                            color: color,
                            size: 32,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Text(
                            type,
                            style: const TextStyle(
                              fontSize: 22,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    const Text(
                      'Please provide the following information to file your claim. All fields marked with * are required.',
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey,
                      ),
                    ),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Claim Information',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildTextField('Date of Incident*', 'Select date'),
                    const SizedBox(height: 16),
                    _buildTextField('Location*', 'Enter location'),
                    const SizedBox(height: 16),
                    _buildTextField('Description*', 'Describe what happened'),
                    const SizedBox(height: 16),
                    _buildTextField('Estimated Amount*', '\$0.00'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Upload Documents',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildUploadOption('Medical Report'),
                    const SizedBox(height: 16),
                    _buildUploadOption('Police Report (if applicable)'),
                    const SizedBox(height: 16),
                    _buildUploadOption('Photos/Videos'),
                    const SizedBox(height: 16),
                    _buildUploadOption('Other Supporting Documents'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Contact Information',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildTextField('Full Name*', 'John Doe'),
                    const SizedBox(height: 16),
                    _buildTextField('Phone Number*', '+1 (555) 123-4567'),
                    const SizedBox(height: 16),
                    _buildTextField('Email Address*', 'john.doe@example.com'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.send),
                label: const Text('SUBMIT CLAIM'),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Claim submitted successfully!')),
                  );
                  Navigator.pop(context);
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: color,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTextField(String label, String hint) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 8),
        TextFormField(
          decoration: InputDecoration(
            hintText: hint,
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
            ),
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          ),
        ),
      ],
    );
  }

  Widget _buildUploadOption(String title) {
    return InkWell(
      onTap: () {},
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          border: Border.all(color: Colors.grey.shade300),
          borderRadius: BorderRadius.circular(8),
        ),
        child: Row(
          children: [
            const Icon(
              Icons.cloud_upload_outlined,
              color: Colors.grey,
              size: 24,
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Text(
                title,
                style: const TextStyle(fontSize: 16),
              ),
            ),
            const Icon(
              Icons.add_circle_outline,
              color: Colors.grey,
              size: 24,
            ),
          ],
        ),
      ),
    );
  }
}

// SCREEN 8: Payments Screen
class PaymentsScreen extends StatelessWidget {
  const PaymentsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Payments'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            elevation: 4,
            shadowColor: Colors.purple.shade700.withValues(alpha: 0.2),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Upcoming Payments',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentCard(
                    context,
                    type: 'Health Insurance',
                    dueDate: 'Nov 15, 2023',
                    amount: '\$120.00',
                    status: 'Due in 5 days',
                    statusColor: Colors.orange.shade700,
                    icon: FontAwesomeIcons.heartPulse,
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentCard(
                    context,
                    type: 'Car Insurance',
                    dueDate: 'Dec 1, 2023',
                    amount: '\$85.00',
                    status: 'Due in 21 days',
                    statusColor: Colors.blue.shade700,
                    icon: FontAwesomeIcons.car,
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentCard(
                    context,
                    type: 'Home Insurance',
                    dueDate: 'Dec 15, 2023',
                    amount: '\$95.00',
                    status: 'Due in 35 days',
                    statusColor: Colors.green.shade700,
                    icon: FontAwesomeIcons.house,
                  ),
                ],
              ),
            ),
          ),

          const SizedBox(height: 24),

          Card(
            elevation: 4,
            shadowColor: Colors.green.shade700.withValues(alpha: 0.2),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Payment Methods',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentMethodCard(
                    context,
                    type: 'Visa ending in 4242',
                    expiry: '12/25',
                    isDefault: true,
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentMethodCard(
                    context,
                    type: 'Mastercard ending in 8765',
                    expiry: '08/24',
                    isDefault: false,
                  ),
                  const SizedBox(height: 16),
                  _buildAddPaymentMethodCard(context),
                ],
              ),
            ),
          ),

          const SizedBox(height: 24),

          Card(
            elevation: 4,
            shadowColor: Colors.blue.shade700.withValues(alpha: 0.2),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Payment History',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 16),
                  _buildPaymentHistoryItem(
                    type: 'Health Insurance',
                    date: 'Oct 15, 2023',
                    amount: '\$120.00',
                    status: 'Paid',
                    statusColor: Colors.green.shade700,
                  ),
                  const SizedBox(height: 12),
                  _buildPaymentHistoryItem(
                    type: 'Car Insurance',
                    date: 'Oct 1, 2023',
                    amount: '\$85.00',
                    status: 'Paid',
                    statusColor: Colors.green.shade700,
                  ),
                  const SizedBox(height: 12),
                  _buildPaymentHistoryItem(
                    type: 'Home Insurance',
                    date: 'Sep 15, 2023',
                    amount: '\$95.00',
                    status: 'Paid',
                    statusColor: Colors.green.shade700,
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPaymentCard(
      BuildContext context, {
        required String type,
        required String dueDate,
        required String amount,
        required String status,
        required Color statusColor,
        required IconData icon,
      }) {
    return Card(
      elevation: 2,
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => MakePaymentScreen(
                type: type,
                dueDate: dueDate,
                amount: amount,
                status: status,
                statusColor: statusColor,
                icon: icon,
              ),
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: statusColor.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: FaIcon(
                      icon,
                      color: statusColor,
                      size: 24,
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          type,
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          'Due: $dueDate',
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey.shade600,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Icon(
                    Icons.chevron_right,
                    color: Colors.grey.shade400,
                  ),
                ],
              ),
              const SizedBox(height: 16),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    amount,
                    style: const TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: statusColor.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      status,
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.bold,
                        color: statusColor,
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

  Widget _buildPaymentMethodCard(
      BuildContext context, {
        required String type,
        required String expiry,
        required bool isDefault,
      }) {
    return Card(
      elevation: 2,
      child: InkWell(
        onTap: () {},
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Row(
            children: [
              const Icon(
                Icons.credit_card,
                color: Colors.grey,
                size: 24,
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      type,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'Expires: $expiry',
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.grey.shade600,
                      ),
                    ),
                  ],
                ),
              ),
              if (isDefault)
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: Colors.green.shade700.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Text(
                    'DEFAULT',
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                      color: Colors.green,
                    ),
                  ),
                ),
              const SizedBox(width: 8),
              Icon(
                Icons.edit,
                color: Colors.grey.shade400,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildAddPaymentMethodCard(BuildContext context) {
    return Card(
      elevation: 2,
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => AddPaymentMethodScreen()),
          );
        },
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.blue.shade700.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: const Icon(
                  Icons.add,
                  color: Colors.blue,
                  size: 24,
                ),
              ),
              const SizedBox(width: 16),
              const Expanded(
                child: Text(
                  'Add Payment Method',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
              Icon(
                Icons.chevron_right,
                color: Colors.grey.shade400,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPaymentHistoryItem({
    required String type,
    required String date,
    required String amount,
    required String status,
    required Color statusColor,
  }) {
    return Row(
      children: [
        Expanded(
          flex: 2,
          child: Text(
            type,
            style: const TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w600,
            ),
          ),
        ),
        Expanded(
          flex: 1,
          child: Text(
            date,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.shade600,
            ),
          ),
        ),
        Expanded(
          flex: 1,
          child: Text(
            amount,
            style: const TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w600,
            ),
            textAlign: TextAlign.center,
          ),
        ),
        Expanded(
          flex: 1,
          child: Container(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
            decoration: BoxDecoration(
              color: statusColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(20),
            ),
            child: Text(
              status,
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.bold,
                color: statusColor,
              ),
              textAlign: TextAlign.center,
            ),
          ),
        ),
      ],
    );
  }
}

// SCREEN 9: Make Payment Screen
class MakePaymentScreen extends StatelessWidget {
  final String type;
  final String dueDate;
  final String amount;
  final String status;
  final Color statusColor;
  final IconData icon;

  const MakePaymentScreen({
    super.key,
    required this.type,
    required this.dueDate,
    required this.amount,
    required this.status,
    required this.statusColor,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Pay $type'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              elevation: 4,
              shadowColor: statusColor.withValues(alpha: 0.2),
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: statusColor.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: FaIcon(
                            icon,
                            color: statusColor,
                            size: 32,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                type,
                                style: const TextStyle(
                                  fontSize: 22,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'Due: $dueDate',
                                style: TextStyle(
                                  fontSize: 14,
                                  color: Colors.grey.shade600,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    const Divider(),
                    const SizedBox(height: 16),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text(
                          'Amount Due',
                          style: TextStyle(
                            fontSize: 18,
                            color: Colors.grey,
                          ),
                        ),
                        Text(
                          amount,
                          style: const TextStyle(
                            fontSize: 24,
                            fontWeight: FontWeight.bold,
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
              'Payment Method',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildPaymentMethodOption(
                      'Visa ending in 4242',
                      '12/25',
                      true,
                    ),
                    const SizedBox(height: 12),
                    _buildPaymentMethodOption(
                      'Mastercard ending in 8765',
                      '08/24',
                      false,
                    ),
                    const SizedBox(height: 12),
                    _buildAddNewPaymentMethod(context),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Payment Options',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildPaymentOption(
                      'Pay Full Amount',
                      amount,
                      true,
                    ),
                    const SizedBox(height: 12),
                    _buildPaymentOption(
                      'Pay Minimum Due',
                      '\$25.00',
                      false,
                    ),
                    const SizedBox(height: 12),
                    _buildPaymentOption(
                      'Custom Amount',
                      '\$0.00',
                      false,
                    ),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Billing Information',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildBillingInfoItem('Name', 'John Doe'),
                    const SizedBox(height: 12),
                    _buildBillingInfoItem('Address', '123 Main St, Anytown, USA'),
                    const SizedBox(height: 12),
                    _buildBillingInfoItem('Email', 'john.doe@example.com'),
                    const SizedBox(height: 12),
                    _buildBillingInfoItem('Phone', '+1 (555) 123-4567'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.payment),
                label: const Text('MAKE PAYMENT'),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Payment successful!')),
                  );
                  Navigator.pop(context);
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: statusColor,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildPaymentMethodOption(String cardType, String expiry, bool isSelected) {
    return InkWell(
      onTap: () {},
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          border: Border.all(
            color: isSelected ? Colors.blue.shade700 : Colors.grey.shade300,
          ),
          borderRadius: BorderRadius.circular(8),
          color: isSelected ? Colors.blue.shade700.withValues(alpha: 0.05) : null,
        ),
        child: Row(
          children: [
            Icon(
              isSelected ? Icons.radio_button_checked : Icons.radio_button_unchecked,
              color: isSelected ? Colors.blue.shade700 : Colors.grey.shade400,
            ),
            const SizedBox(width: 16),
            const Icon(
              Icons.credit_card,
              color: Colors.grey,
              size: 24,
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    cardType,
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Expires: $expiry',
                    style: TextStyle(
                      fontSize: 14,
                      color: Colors.grey.shade600,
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

  Widget _buildAddNewPaymentMethod(BuildContext context) {
    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (context) => AddPaymentMethodScreen()),
        );
      },
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          border: Border.all(color: Colors.grey.shade300, style: BorderStyle.none),
          borderRadius: BorderRadius.circular(8),
        ),
        child: Row(
          children: [
            const Icon(
              Icons.add_circle_outline,
              color: Colors.blue,
            ),
            const SizedBox(width: 16),
            const Text(
              'Add New Payment Method',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w600,
                color: Colors.blue,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildPaymentOption(String title, String amount, bool isSelected) {
    return InkWell(
      onTap: () {},
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          border: Border.all(
            color: isSelected ? Colors.blue.shade700 : Colors.grey.shade300,
          ),
          borderRadius: BorderRadius.circular(8),
          color: isSelected ? Colors.blue.shade700.withValues(alpha: 0.05) : null,
        ),
        child: Row(
          children: [
            Icon(
              isSelected ? Icons.radio_button_checked : Icons.radio_button_unchecked,
              color: isSelected ? Colors.blue.shade700 : Colors.grey.shade400,
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Text(
                title,
                style: const TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
            Text(
              amount,
              style: const TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBillingInfoItem(String label, String value) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 100,
          child: Text(
            label,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.shade600,
            ),
          ),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w600,
            ),
          ),
        ),
      ],
    );
  }
}

// SCREEN 10: Add Payment Method Screen
class AddPaymentMethodScreen extends StatelessWidget {
  const AddPaymentMethodScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Add Payment Method'),
        backgroundColor: Colors.white,
        elevation: 1,
        foregroundColor: Colors.black,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              elevation: 4,
              shadowColor: Colors.blue.shade700.withValues(alpha: 0.2),
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  children: [
                    const Text(
                      'Add a new payment method to your account',
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey,
                      ),
                    ),
                    const SizedBox(height: 24),
                    _buildCardTypeSelector(),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Card Information',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildTextField('Card Number*', '1234 5678 9012 3456'),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: _buildTextField('Expiry Date*', 'MM/YY'),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: _buildTextField('CVV*', '123'),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    _buildTextField('Name on Card*', 'John Doe'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            Text(
              'Billing Address',
              style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 16),

            Card(
              elevation: 2,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    _buildTextField('Full Name*', 'John Doe'),
                    const SizedBox(height: 16),
                    _buildTextField('Address Line 1*', '123 Main St'),
                    const SizedBox(height: 16),
                    _buildTextField('Address Line 2', 'Apt 4B'),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: _buildTextField('City*', 'Anytown'),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: _buildTextField('State*', 'CA'),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    _buildTextField('ZIP Code*', '12345'),
                  ],
                ),
              ),
            ),

            const SizedBox(height: 24),

            _buildSetAsDefaultOption(),

            const SizedBox(height: 32),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.save),
                label: const Text('SAVE PAYMENT METHOD'),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Payment method added successfully!')),
                  );
                  Navigator.pop(context);
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.blue.shade700,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCardTypeSelector() {
    return Column(
      children: [
        Row(
          children: [
            Expanded(
              child: _buildCardTypeOption(
                'Credit Card',
                FontAwesomeIcons.creditCard,
                true,
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: _buildCardTypeOption(
                'Debit Card',
                FontAwesomeIcons.creditCard,
                false,
              ),
            ),
          ],
        ),
        const SizedBox(height: 16),
        Row(
          children: [
            Expanded(
              child: _buildCardTypeOption(
                'PayPal',
                FontAwesomeIcons.paypal,
                false,
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: _buildCardTypeOption(
                'Bank Transfer',
                FontAwesomeIcons.university,
                false,
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildCardTypeOption(String title, IconData icon, bool isSelected) {
    return InkWell(
      onTap: () {},
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          border: Border.all(
            color: isSelected ? Colors.blue.shade700 : Colors.grey.shade300,
          ),
          borderRadius: BorderRadius.circular(8),
          color: isSelected ? Colors.blue.shade700.withValues(alpha: 0.05) : null,
        ),
        child: Column(
          children: [
            FaIcon(
              icon,
              size: 32,
              color: isSelected ? Colors.blue.shade700 : Colors.grey.shade600,
            ),
            const SizedBox(height: 8),
            Text(
              title,
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: isSelected ? Colors.blue.shade700 : Colors.black,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTextField(String label, String hint) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 8),
        TextFormField(
          decoration: InputDecoration(
            hintText: hint,
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
            ),
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          ),
        ),
      ],
    );
  }

  Widget _buildSetAsDefaultOption() {
    return Row(
      children: [
        Checkbox(
          value: true,
          onChanged: (value) {},
          activeColor: Colors.blue.shade700,
        ),
        const SizedBox(width: 8),
        const Expanded(
          child: Text(
            'Set as default payment method',
            style: TextStyle(
              fontSize: 16,
            ),
          ),
        ),
      ],
    );
  }
}