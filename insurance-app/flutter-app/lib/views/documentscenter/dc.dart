import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'package:google_fonts/google_fonts.dart';

// --- HELPER FUNCTION FOR OPACITY ---
int alphaFromOpacity(double opacity) {
  final clampedOpacity = opacity.clamp(0.0, 1.0);
  return (clampedOpacity * 255).round();
}

// --- DATA MODELS & ENUMS ---

enum DocumentCategory { idProof, policy, claim, miscellaneous }

class Document {
  final String id;
  final String title;
  final DocumentCategory category;
  final String uploadDate;
  final IconData icon;
  final Color color;
  final String description;
  final String fileType;
  final String fileSize;
  final String lastModified;
  final String tags;
  final bool isFavorite;
  final bool isShared;

  Document({
    required this.id,
    required this.title,
    required this.category,
    required this.uploadDate,
    required this.icon,
    required this.color,
    required this.description,
    required this.fileType,
    required this.fileSize,
    required this.lastModified,
    required this.tags,
    required this.isFavorite,
    required this.isShared,
  });
}

// --- SCREEN 1: DOCUMENT CENTER MAIN SCREEN ---

class DocumentCenterScreen extends StatefulWidget {
  const DocumentCenterScreen({super.key});

  @override
  State<DocumentCenterScreen> createState() => DocumentCenterScreenState();
}

class DocumentCenterScreenState extends State<DocumentCenterScreen> with TickerProviderStateMixin {
  late AnimationController _fadeController;
  late AnimationController _scaleController;
  late Animation<double> _fadeAnimation;
  late Animation<double> _scaleAnimation;

  final List<Document> _allDocuments = [
    Document(
      id: '1',
      title: "Aadhar Card",
      category: DocumentCategory.idProof,
      uploadDate: "15-Jun-2023",
      icon: FontAwesomeIcons.idCard,
      color: Colors.blueAccent,
      description: "Government-issued identity proof document",
      fileType: "PDF",
      fileSize: "2.4 MB",
      lastModified: "15-Jun-2023",
      tags: "Identity, Government",
      isFavorite: true,
      isShared: false,
    ),
    Document(
      id: '2',
      title: "Health Policy #HLT12345",
      category: DocumentCategory.policy,
      uploadDate: "12-Jun-2023",
      icon: FontAwesomeIcons.fileMedical,
      color: Colors.green,
      description: "Comprehensive health insurance policy document",
      fileType: "PDF",
      fileSize: "3.8 MB",
      lastModified: "12-Jun-2023",
      tags: "Health, Insurance",
      isFavorite: true,
      isShared: false,
    ),
    Document(
      id: '3',
      title: "Car Insurance #CAR67890",
      category: DocumentCategory.policy,
      uploadDate: "01-May-2023",
      icon: FontAwesomeIcons.car,
      color: Colors.orange,
      description: "Vehicle insurance policy with comprehensive coverage",
      fileType: "PDF",
      fileSize: "4.2 MB",
      lastModified: "01-May-2023",
      tags: "Vehicle, Insurance",
      isFavorite: false,
      isShared: true,
    ),
    Document(
      id: '4',
      title: "Claim Form #CLM001",
      category: DocumentCategory.claim,
      uploadDate: "20-Jul-2023",
      icon: FontAwesomeIcons.fileInvoice,
      color: Colors.redAccent,
      description: "Health insurance claim form for hospital expenses",
      fileType: "PDF",
      fileSize: "1.2 MB",
      lastModified: "20-Jul-2023",
      tags: "Claim, Health",
      isFavorite: false,
      isShared: false,
    ),
    Document(
      id: '5',
      title: "Passport",
      category: DocumentCategory.idProof,
      uploadDate: "18-Mar-2023",
      icon: FontAwesomeIcons.passport,
      color: Colors.blueAccent,
      description: "International travel passport with validity until 2030",
      fileType: "PDF",
      fileSize: "5.6 MB",
      lastModified: "18-Mar-2023",
      tags: "Identity, Travel",
      isFavorite: true,
      isShared: false,
    ),
    Document(
      id: '6',
      title: "Hospital Bill",
      category: DocumentCategory.claim,
      uploadDate: "21-Jul-2023",
      icon: FontAwesomeIcons.receipt,
      color: Colors.redAccent,
      description: "Itemized hospital bill for recent medical treatment",
      fileType: "PDF",
      fileSize: "2.8 MB",
      lastModified: "21-Jul-2023",
      tags: "Bill, Health",
      isFavorite: false,
      isShared: true,
    ),
    Document(
      id: '7',
      title: "Renewal Notice",
      category: DocumentCategory.miscellaneous,
      uploadDate: "30-Jul-2023",
      icon: FontAwesomeIcons.bell,
      color: Colors.purple,
      description: "Insurance policy renewal notice with payment instructions",
      fileType: "PDF",
      fileSize: "1.5 MB",
      lastModified: "30-Jul-2023",
      tags: "Notice, Renewal",
      isFavorite: false,
      isShared: false,
    ),
    Document(
      id: '8',
      title: "Driving License",
      category: DocumentCategory.idProof,
      uploadDate: "05-Apr-2023",
      icon: FontAwesomeIcons.idCardClip,
      color: Colors.blueAccent,
      description: "Official driving license with vehicle categories",
      fileType: "PDF",
      fileSize: "3.1 MB",
      lastModified: "05-Apr-2023",
      tags: "Identity, Driving",
      isFavorite: true,
      isShared: false,
    ),
  ];

  List<Document> _filteredDocuments = [];
  DocumentCategory? _selectedCategory;
  String _searchQuery = '';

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

    _filteredDocuments = _allDocuments;
  }

  @override
  void dispose() {
    _fadeController.dispose();
    _scaleController.dispose();
    super.dispose();
  }

  void _filterDocuments(DocumentCategory? category) {
    setState(() {
      _selectedCategory = category;
      _applyFilters();
    });
  }

  void _searchDocuments(String query) {
    setState(() {
      _searchQuery = query;
      _applyFilters();
    });
  }

  void _applyFilters() {
    setState(() {
      _filteredDocuments = _allDocuments.where((doc) {
        final matchesCategory = _selectedCategory == null || doc.category == _selectedCategory;
        final matchesSearch = _searchQuery.isEmpty ||
            doc.title.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            doc.description.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            doc.tags.toLowerCase().contains(_searchQuery.toLowerCase());
        return matchesCategory && matchesSearch;
      }).toList();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(
          "Document Center",
          style: GoogleFonts.poppins(
            fontWeight: FontWeight.bold,
          ),
        ),
        centerTitle: true,
        backgroundColor: Theme.of(context).scaffoldBackgroundColor,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.search),
            onPressed: () {
              showSearch(
                context: context,
                delegate: DocumentSearchDelegate(_allDocuments, _searchDocuments),
              );
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: Column(
          children: [
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
              child: Text(
                "All your important documents, securely stored in one place.",
                textAlign: TextAlign.center,
                style: GoogleFonts.poppins(
                  fontSize: 16,
                  color: Colors.grey[600],
                ),
              ),
            ),
            const SizedBox(height: 10),
            _buildStatsCard(),
            const SizedBox(height: 9),
            _buildFilterChips(),
            const SizedBox(height: 10),
            Expanded(
              child: _filteredDocuments.isEmpty
                  ? _buildEmptyState()
                  : ListView.builder(
                padding: const EdgeInsets.all(16),
                itemCount: _filteredDocuments.length,
                itemBuilder: (context, index) {
                  final document = _filteredDocuments[index];
                  return AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    curve: Curves.easeInOut,
                    child: _buildDocumentCard(document),
                  );
                },
              ),
            ),
          ],
        ),
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => const UploadDocumentScreen()),
          );
        },
        label: const Text("Upload"),
        icon: const Icon(Icons.add),
        backgroundColor: Theme.of(context).primaryColor,
        foregroundColor: Colors.white,
      ),
    );
  }

  Widget _buildStatsCard() {
    int idProofCount = _allDocuments.where((doc) => doc.category == DocumentCategory.idProof).length;
    int policyCount = _allDocuments.where((doc) => doc.category == DocumentCategory.policy).length;
    int claimCount = _allDocuments.where((doc) => doc.category == DocumentCategory.claim).length;
    int miscCount = _allDocuments.where((doc) => doc.category == DocumentCategory.miscellaneous).length;

    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 16.0),
      padding: const EdgeInsets.all(20.0),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [Colors.blue.shade300, Colors.purple.shade300],
        ),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          _buildStatItem("ID Proof", idProofCount, Colors.blue),
          _buildStatItem("Policies", policyCount, Colors.green),
          _buildStatItem("Claims", claimCount, Colors.red),
          _buildStatItem("Other", miscCount, Colors.purple),
        ],
      ),
    );
  }

  Widget _buildStatItem(String label, int count, Color color) {
    return Column(
      children: [
        Text(
          count.toString(),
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

  Widget _buildFilterChips() {
    return SingleChildScrollView(
      scrollDirection: Axis.horizontal,
      padding: const EdgeInsets.symmetric(horizontal: 16),
      child: Row(
        children: [
          _buildChip("All", null),
          _buildChip("ID Proof", DocumentCategory.idProof, Colors.blueAccent),
          _buildChip("Policies", DocumentCategory.policy, Colors.green),
          _buildChip("Claims", DocumentCategory.claim, Colors.redAccent),
          _buildChip("Other", DocumentCategory.miscellaneous, Colors.purple),
        ],
      ),
    );
  }

  Widget _buildChip(String label, DocumentCategory? category, [Color? color]) {
    final isSelected = _selectedCategory == category;
    return Padding(
      padding: const EdgeInsets.only(right: 8.0),
      child: ChoiceChip(
        label: Text(label),
        selected: isSelected,
        onSelected: (selected) => _filterDocuments(category),
        backgroundColor: Colors.white,
        selectedColor: (color ?? Colors.grey).withValues(alpha: 0.2),
        labelStyle: TextStyle(color: isSelected ? (color ?? Colors.black) : Colors.black, fontWeight: FontWeight.w500),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(20),
          side: BorderSide(color: isSelected ? (color ?? Colors.grey) : Colors.grey[300]!),
        ),
      ),
    );
  }

  Widget _buildDocumentCard(Document document) {
    return Card(
      color: Colors.white,
      margin: const EdgeInsets.only(bottom: 11),
      elevation: 3,
      shadowColor: Colors.black.withValues(alpha: 0.08),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: InkWell(
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => DocumentViewerScreen(document: document),
            ),
          );
        },
        borderRadius: BorderRadius.circular(12),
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
                      color: document.color.withValues(alpha: 0.15),
                      shape: BoxShape.circle,
                    ),
                    child: FaIcon(document.icon, color: document.color, size: 22),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Expanded(
                              child: Text(
                                document.title,
                                style: GoogleFonts.poppins(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 16,
                                ),
                              ),
                            ),
                            if (document.isFavorite)
                              Icon(Icons.favorite, color: Colors.red, size: 18),
                            if (document.isShared)
                              Icon(Icons.share, color: Colors.blue, size: 18),
                          ],
                        ),
                        const SizedBox(height: 4),
                        Text(
                          "Uploaded: ${document.uploadDate}",
                          style: GoogleFonts.poppins(
                            color: Colors.grey[600],
                            fontSize: 13,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Text(
                document.description,
                style: GoogleFonts.poppins(
                  color: Colors.grey[700],
                  fontSize: 14,
                  height: 1.4,
                ),
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      Icon(Icons.description, color: Colors.grey[500], size: 16),
                      const SizedBox(width: 4),
                      Text(
                        document.fileType,
                        style: GoogleFonts.poppins(
                          color: Colors.grey[600],
                          fontSize: 12,
                        ),
                      ),
                      const SizedBox(width: 8),
                      Icon(Icons.data_usage, color: Colors.grey[500], size: 16),
                      const SizedBox(width: 4),
                      Text(
                        document.fileSize,
                        style: GoogleFonts.poppins(
                          color: Colors.grey[600],
                          fontSize: 12,
                        ),
                      ),
                    ],
                  ),
                  Text(
                    "View Details",
                    style: GoogleFonts.poppins(
                      color: Theme.of(context).primaryColor,
                      fontWeight: FontWeight.w500,
                      fontSize: 14,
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

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          FaIcon(FontAwesomeIcons.fileCircleXmark, size: 60, color: Colors.grey[400]),
          const SizedBox(height: 16),
          Text(
            "No Documents Found",
            style: GoogleFonts.poppins(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: Colors.grey[600],
            ),
          ),
          const SizedBox(height: 8),
          Text(
            "Try selecting a different category or search term.",
            style: GoogleFonts.poppins(
              fontSize: 14,
              color: Colors.grey[500],
            ),
          ),
        ],
      ),
    );
  }
}

// --- SCREEN 2: DOCUMENT VIEWER SCREEN ---

class DocumentViewerScreen extends StatelessWidget {
  final Document document;

  const DocumentViewerScreen({super.key, required this.document});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(
          document.title,
          style: GoogleFonts.poppins(
            fontWeight: FontWeight.bold,
          ),
        ),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
        actions: [
          IconButton(
            icon: Icon(document.isFavorite ? Icons.favorite : Icons.favorite_border),
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text(document.isFavorite
                      ? 'Removed from favorites'
                      : 'Added to favorites'),
                ),
              );
            },
          ),
          IconButton(
            icon: const Icon(Icons.share),
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('Share functionality would open here')),
              );
            },
          ),
          IconButton(
            icon: const Icon(Icons.download),
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(content: Text('Downloading ${document.title}')),
              );
            },
          ),
        ],
      ),
      body: FadeTransition(
        opacity: const AlwaysStoppedAnimation(1.0),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Document Header
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: document.color.withValues(alpha: 0.1),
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
                      child: FaIcon(document.icon, color: document.color, size: 30),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            document.title,
                            style: GoogleFonts.poppins(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            "Category: ${document.category.name}",
                            style: GoogleFonts.poppins(
                              color: Colors.grey[700],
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
              // Document Details
              Text(
                "Document Information",
                style: GoogleFonts.poppins(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 16),
              _buildDetailRow("File Type", document.fileType),
              _buildDetailRow("File Size", document.fileSize),
              _buildDetailRow("Upload Date", document.uploadDate),
              _buildDetailRow("Last Modified", document.lastModified),
              _buildDetailRow("Tags", document.tags),
              const SizedBox(height: 24),
              // Document Description
              Text(
                "Description",
                style: GoogleFonts.poppins(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 8),
              Text(
                document.description,
                style: GoogleFonts.poppins(
                  fontSize: 16,
                  height: 1.5,
                  color: Colors.grey[700],
                ),
              ),
              const SizedBox(height: 24),
              // Document Preview
              Text(
                "Document Preview",
                style: GoogleFonts.poppins(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 16),
              Container(
                height: 300,
                decoration: BoxDecoration(
                  color: Colors.grey[100],
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: Colors.grey[300]!),
                ),
                child: Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      FaIcon(document.icon, color: document.color, size: 60),
                      const SizedBox(height: 16),
                      Text(
                        "Document Preview",
                        style: GoogleFonts.poppins(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 8),
                      Text(
                        "In a real app, the actual document would be displayed here",
                        style: GoogleFonts.poppins(
                          color: Colors.grey[600],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 24),
              // Action Buttons
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      icon: const Icon(Icons.share),
                      label: const Text('Share'),
                      onPressed: () {
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Share functionality would open here')),
                        );
                      },
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: ElevatedButton.icon(
                      icon: const Icon(Icons.download),
                      label: const Text('Download'),
                      onPressed: () {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(content: Text('Downloading ${document.title}')),
                        );
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Theme.of(context).primaryColor,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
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

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        children: [
          Text(
            "$label:",
            style: GoogleFonts.poppins(
              fontWeight: FontWeight.w600,
              fontSize: 16,
              color: Colors.grey[700],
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

// --- SCREEN 3: UPLOAD DOCUMENT SCREEN ---

class UploadDocumentScreen extends StatefulWidget {
  const UploadDocumentScreen({super.key});

  @override
  State<UploadDocumentScreen> createState() => UploadDocumentScreenState();
}

class UploadDocumentScreenState extends State<UploadDocumentScreen> {
  String? _selectedCategory;
  String? _selectedFileName;
  final _titleController = TextEditingController();
  final _descriptionController = TextEditingController();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(
          'Upload New Document',
          style: GoogleFonts.poppins(
            fontWeight: FontWeight.bold,
          ),
        ),
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        elevation: 1,
      ),
      body: FadeTransition(
        opacity: const AlwaysStoppedAnimation(1.0),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Upload Area
              Container(
                padding: const EdgeInsets.all(32),
                decoration: BoxDecoration(
                  color: Colors.grey[50],
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: Colors.grey[300]!),
                ),
                child: Column(
                  children: [
                    Icon(
                      Icons.cloud_upload_outlined,
                      size: 80,
                      color: Theme.of(context).primaryColor,
                    ),
                    const SizedBox(height: 16),
                    Text(
                      "Select a file to upload",
                      textAlign: TextAlign.center,
                      style: GoogleFonts.poppins(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      "You can upload PDFs, JPGs, or PNGs up to 5MB.",
                      textAlign: TextAlign.center,
                      style: GoogleFonts.poppins(
                        color: Colors.grey[600],
                      ),
                    ),
                    const SizedBox(height: 24),
                    OutlinedButton.icon(
                      icon: const FaIcon(FontAwesomeIcons.file, size: 16),
                      label: const Text('Choose File from Device'),
                      onPressed: () {
                        _showFilePicker();
                      },
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                      ),
                    ),
                    if (_selectedFileName != null) ...[
                      const SizedBox(height: 16),
                      Text(
                        "Selected: $_selectedFileName",
                        style: GoogleFonts.poppins(
                          color: Colors.green,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ],
                ),
              ),
              const SizedBox(height: 32),
              // Document Details Form
              Text(
                "Document Details",
                style: GoogleFonts.poppins(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _titleController,
                decoration: InputDecoration(
                  labelText: 'Document Title',
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  prefixIcon: const Icon(Icons.title),
                ),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _descriptionController,
                maxLines: 3,
                decoration: InputDecoration(
                  labelText: 'Description',
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  prefixIcon: const Icon(Icons.description),
                ),
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                decoration: InputDecoration(
                  labelText: 'Category',
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  prefixIcon: const Icon(Icons.category),
                ),
                value: _selectedCategory,
                hint: const Text('Select a category'),
                items: DocumentCategory.values.map((category) {
                  return DropdownMenuItem<String>(
                    value: category.name,
                    child: Text(category.name),
                  );
                }).toList(),
                onChanged: (value) {
                  setState(() {
                    _selectedCategory = value;
                  });
                },
              ),
              const SizedBox(height: 32),
              // Upload Button
              ElevatedButton(
                onPressed: () {
                  if (_selectedFileName != null &&
                      _titleController.text.isNotEmpty &&
                      _selectedCategory != null) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Document Uploaded Successfully!')),
                    );
                    Navigator.pop(context);
                  } else {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Please fill all required fields')),
                    );
                  }
                },
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  backgroundColor: Theme.of(context).primaryColor,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                ),
                child: const Text(
                  'Upload Document',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  void _showFilePicker() {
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
                  setState(() {
                    _selectedFileName = 'insurance_policy.pdf';
                  });
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('File selected successfully')),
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

// Search delegate for document search
class DocumentSearchDelegate extends SearchDelegate<String> {
  final List<Document> documents;
  final Function(String) onSearch;

  DocumentSearchDelegate(this.documents, this.onSearch);

  @override
  List<Widget> buildActions(BuildContext context) {
    return [
      IconButton(
        icon: const Icon(Icons.clear),
        onPressed: () {
          query = '';
          onSearch('');
        },
      ),
    ];
  }

  @override
  Widget buildLeading(BuildContext context) {
    return IconButton(
      icon: const Icon(Icons.arrow_back),
      onPressed: () {
        close(context, '');
      },
    );
  }

  @override
  Widget buildResults(BuildContext context) {
    final results = documents.where((doc) =>
    doc.title.toLowerCase().contains(query.toLowerCase()) ||
        doc.description.toLowerCase().contains(query.toLowerCase()) ||
        doc.tags.toLowerCase().contains(query.toLowerCase())).toList();

    return ListView.builder(
      itemCount: results.length,
      itemBuilder: (context, index) {
        final document = results[index];
        return ListTile(
          leading: CircleAvatar(
            backgroundColor: document.color.withValues(alpha: 0.15),
            child: FaIcon(document.icon, color: document.color),
          ),
          title: Text(document.title),
          subtitle: Text(document.category.name),
          onTap: () {
            onSearch(query);
            close(context, '');
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => DocumentViewerScreen(document: document),
              ),
            );
          },
        );
      },
    );
  }

  @override
  Widget buildSuggestions(BuildContext context) {
    final suggestions = query.isEmpty
        ? documents
        : documents.where((doc) =>
    doc.title.toLowerCase().contains(query.toLowerCase()) ||
        doc.description.toLowerCase().contains(query.toLowerCase()) ||
        doc.tags.toLowerCase().contains(query.toLowerCase())).toList();

    return ListView.builder(
      itemCount: suggestions.length,
      itemBuilder: (context, index) {
        final document = suggestions[index];
        return ListTile(
          leading: CircleAvatar(
            backgroundColor: document.color.withValues(alpha: 0.15),
            child: FaIcon(document.icon, color: document.color),
          ),
          title: Text(document.title),
          subtitle: Text(document.category.name),
          onTap: () {
            query = document.title;
            onSearch(query);
          },
        );
      },
    );
  }
}