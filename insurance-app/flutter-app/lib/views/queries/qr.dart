import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

// Data models
class QueryItem {
  final String name;
  final String imageUrl;
  final String type;
  final bool isLocked;
  final String queryId;
  final String date;
  final String status;
  final String description;
  final List<String> messages;

  const QueryItem({
    required this.name,
    required this.imageUrl,
    this.type = 'Car Insurance',
    this.isLocked = true,
    required this.queryId,
    required this.date,
    required this.status,
    required this.description,
    required this.messages,
  });
}

class Message {
  final String sender;
  final String text;
  final DateTime time;
  final bool isMe;

  Message({
    required this.sender,
    required this.text,
    required this.time,
    required this.isMe,
  });
}

// Queries Home Page
class QueriesHomePage extends StatelessWidget {
  const QueriesHomePage({super.key});

  final List<QueryItem> recentQueries = const [
    QueryItem(
      name: 'Rosie Richardson',
      imageUrl: 'https://randomuser.me/api/portraits/women/24.jpg',
      queryId: 'Q-2023-001',
      date: 'May 15, 2023',
      status: 'Pending',
      description: 'Looking for comprehensive car insurance coverage for my new vehicle.',
      messages: ['Initial inquiry received', 'Documents requested'],
    ),
    QueryItem(
      name: 'Courtney Clark',
      imageUrl: 'https://randomuser.me/api/portraits/women/26.jpg',
      queryId: 'Q-2023-002',
      date: 'May 14, 2023',
      status: 'In Progress',
      description: 'Need to update existing life insurance policy with additional coverage.',
      messages: ['Policy review in progress', 'Additional options provided'],
    ),
    QueryItem(
      name: 'Rosie Richardson',
      imageUrl: 'https://randomuser.me/api/portraits/women/29.jpg',
      queryId: 'Q-2023-003',
      date: 'May 12, 2023',
      status: 'Resolved',
      description: 'Health insurance claim assistance needed for recent medical procedure.',
      messages: ['Claim submitted', 'Approved and processed'],
    ),
    QueryItem(
      name: 'Courtney Clark',
      imageUrl: 'https://randomuser.me/api/portraits/women/21.jpg',
      queryId: 'Q-2023-004',
      date: 'May 10, 2023',
      status: 'Pending',
      description: 'Inquiry about retirement planning options and investment plans.',
      messages: ['Initial consultation scheduled'],
    ),
    QueryItem(
      name: 'Jonathan Harper',
      imageUrl: 'https://randomuser.me/api/portraits/men/32.jpg',
      queryId: 'Q-2023-005',
      date: 'May 8, 2023',
      status: 'In Progress',
      description: 'Business insurance requirements for new startup company.',
      messages: ['Requirements gathered', 'Quote preparation in progress'],
    ),
  ];

  final List<QueryItem> openedQueries = const [
    QueryItem(
      name: 'Joshua Lucas',
      imageUrl: 'https://randomuser.me/api/portraits/men/45.jpg',
      queryId: 'Q-2023-006',
      date: 'May 16, 2023',
      status: 'High Priority',
      description: 'Urgent home insurance claim due to water damage from recent storm.',
      messages: ['Claim filed', 'Adjuster assigned', 'Inspection scheduled'],
    ),
    QueryItem(
      name: 'Millie Thornton',
      imageUrl: 'https://randomuser.me/api/portraits/women/50.jpg',
      queryId: 'Q-2023-007',
      date: 'May 15, 2023',
      status: 'In Progress',
      description: 'Travel insurance coverage for upcoming international trip.',
      messages: ['Policy options discussed', 'Documents submitted'],
    ),
    QueryItem(
      name: 'David Cooper',
      imageUrl: 'https://randomuser.me/api/portraits/men/55.jpg',
      queryId: 'Q-2023-008',
      date: 'May 14, 2023',
      status: 'Pending',
      description: 'Auto insurance comparison for multiple vehicles.',
      messages: ['Information requested'],
    ),
  ];

  static final List<QueryItem> allRecentQueries = [
    const QueryItem(
      name: 'Joshua Lucas',
      imageUrl: 'https://randomuser.me/api/portraits/men/45.jpg',
      queryId: 'Q-2023-006',
      date: 'May 16, 2023',
      status: 'High Priority',
      description: 'Urgent home insurance claim due to water damage from recent storm.',
      messages: ['Claim filed', 'Adjuster assigned', 'Inspection scheduled'],
    ),
    const QueryItem(
      name: 'Millie Thornton',
      imageUrl: 'https://randomuser.me/api/portraits/women/50.jpg',
      queryId: 'Q-2023-007',
      date: 'May 15, 2023',
      status: 'In Progress',
      description: 'Travel insurance coverage for upcoming international trip.',
      messages: ['Policy options discussed', 'Documents submitted'],
    ),
    const QueryItem(
      name: 'Rosie Richardson',
      imageUrl: 'https://randomuser.me/api/portraits/women/24.jpg',
      queryId: 'Q-2023-001',
      date: 'May 15, 2023',
      status: 'Pending',
      description: 'Looking for comprehensive car insurance coverage for my new vehicle.',
      messages: ['Initial inquiry received', 'Documents requested'],
    ),
    const QueryItem(
      name: 'Courtney Clark',
      imageUrl: 'https://randomuser.me/api/portraits/women/26.jpg',
      queryId: 'Q-2023-002',
      date: 'May 14, 2023',
      status: 'In Progress',
      description: 'Need to update existing life insurance policy with additional coverage.',
      messages: ['Policy review in progress', 'Additional options provided'],
    ),
    const QueryItem(
      name: 'Jonathan Harper',
      imageUrl: 'https://randomuser.me/api/portraits/men/32.jpg',
      queryId: 'Q-2023-005',
      date: 'May 8, 2023',
      status: 'In Progress',
      description: 'Business insurance requirements for new startup company.',
      messages: ['Requirements gathered', 'Quote preparation in progress'],
    ),
    const QueryItem(
      name: 'David Cooper',
      imageUrl: 'https://randomuser.me/api/portraits/men/55.jpg',
      queryId: 'Q-2023-008',
      date: 'May 14, 2023',
      status: 'Pending',
      description: 'Auto insurance comparison for multiple vehicles.',
      messages: ['Information requested'],
    ),
    const QueryItem(
      name: 'Sophia Lee',
      imageUrl: 'https://randomuser.me/api/portraits/women/33.jpg',
      queryId: 'Q-2023-009',
      date: 'May 12, 2023',
      status: 'Resolved',
      description: 'Health insurance claim assistance needed for recent medical procedure.',
      messages: ['Claim submitted', 'Approved and processed'],
    ),
    const QueryItem(
      name: 'James Wilson',
      imageUrl: 'https://randomuser.me/api/portraits/men/60.jpg',
      queryId: 'Q-2023-010',
      date: 'May 10, 2023',
      status: 'Resolved',
      description: 'Inquiry about retirement planning options and investment plans.',
      messages: ['Consultation completed', 'Plan selected'],
    ),
    const QueryItem(
      name: 'Joshua Lucas',
      imageUrl: 'https://randomuser.me/api/portraits/men/65.jpg',
      queryId: 'Q-2023-011',
      date: 'May 8, 2023',
      status: 'Pending',
      description: 'Business insurance requirements for new startup company.',
      messages: ['Initial meeting scheduled'],
    ),
    const QueryItem(
      name: 'Millie Thornton',
      imageUrl: 'https://randomuser.me/api/portraits/women/100.jpg',
      queryId: 'Q-2023-012',
      date: 'May 6, 2023',
      status: 'In Progress',
      description: 'Travel insurance coverage for upcoming international trip.',
      messages: ['Policy comparison in progress'],
    ),
    const QueryItem(
      name: 'Rosie Richardson',
      imageUrl: 'https://randomuser.me/api/portraits/women/123.jpg',
      queryId: 'Q-2023-013',
      date: 'May 4, 2023',
      status: 'Resolved',
      description: 'Auto insurance claim for minor accident damage.',
      messages: ['Claim processed', 'Payment issued'],
    ),
    const QueryItem(
      name: 'Courtney Clark',
      imageUrl: 'https://randomuser.me/api/portraits/women/143.jpg',
      queryId: 'Q-2023-014',
      date: 'May 2, 2023',
      status: 'Pending',
      description: 'Life insurance policy review and update.',
      messages: ['Review requested'],
    ),
    const QueryItem(
      name: 'Jonathan Harper',
      imageUrl: 'https://randomuser.me/api/portraits/men/123.jpg',
      queryId: 'Q-2023-015',
      date: 'Apr 30, 2023',
      status: 'In Progress',
      description: 'Home insurance bundle with auto insurance.',
      messages: ['Bundle options discussed'],
    ),
    const QueryItem(
      name: 'David Cooper',
      imageUrl: 'https://randomuser.me/api/portraits/men/176.jpg',
      queryId: 'Q-2023-016',
      date: 'Apr 28, 2023',
      status: 'Resolved',
      description: 'Health insurance plan change due to life event.',
      messages: ['Plan updated', 'Effective immediately'],
    ),
    const QueryItem(
      name: 'Sophia Lee',
      imageUrl: 'https://randomuser.me/api/portraits/women/135.jpg',
      queryId: 'Q-2023-017',
      date: 'Apr 26, 2023',
      status: 'Pending',
      description: 'Disability insurance coverage inquiry.',
      messages: ['Information packet sent'],
    ),
    const QueryItem(
      name: 'James Wilson',
      imageUrl: 'https://randomuser.me/api/portraits/men/197.jpg',
      queryId: 'Q-2023-018',
      date: 'Apr 24, 2023',
      status: 'High Priority',
      description: 'Commercial property insurance for new business location.',
      messages: ['Site inspection scheduled', 'Quote preparation'],
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16.0),
            child: Column(
              children: [
                const HomeHeader(),
                const SizedBox(height: 1),
                const CreditsCard(),
                const SizedBox(height: 9),
                SectionHeader(
                  title: 'Recent Queries',
                  onSeeAll: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => QueriesListPage(
                          title: 'Recent Queries',
                          queries: allRecentQueries,
                        ),
                      ),
                    );
                  },
                ),
                const SizedBox(height: 3),
                QueryList(queries: recentQueries),
                const SizedBox(height: 7),
                SectionHeader(title: 'Opened Queries', onSeeAll: () {}),
                const SizedBox(height: 16),
                QueryList(queries: openedQueries, isLockedPink: true),
                const SizedBox(height: 24),

                // Stats Section
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(
                      colors: [Color(0xFF6A5AE0), Color(0xFF8A77F5)],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: const Color(0xFF6A5AE0).withValues(alpha: 0.3),
                        blurRadius: 15,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: Column(
                    children: [
                      const Text(
                        'Query Statistics',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 20),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          _buildStatItem('Total', '24', Icons.query_stats),
                          _buildStatItem('Resolved', '18', Icons.check_circle),
                          _buildStatItem('Pending', '6', Icons.hourglass_top),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 24),

                // Quick Actions
                const Text(
                  'Quick Actions',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 16),
                Row(
                  children: [
                    Expanded(
                      child: _buildQuickActionCard(
                        icon: FontAwesomeIcons.plus,
                        title: 'New Query',
                        color: const Color(0xFF6A5AE0),
                        onTap: () {},
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: _buildQuickActionCard(
                        icon: FontAwesomeIcons.search,
                        title: 'Search',
                        color: const Color(0xFFF39C12),
                        onTap: () {},
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildStatItem(String label, String value, IconData icon) {
    return Column(
      children: [
        Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white.withValues(alpha: 0.2),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Icon(icon, color: Colors.white, size: 24),
        ),
        const SizedBox(height: 8),
        Text(
          value,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 22,
            fontWeight: FontWeight.bold,
          ),
        ),
        Text(
          label,
          style: TextStyle(
            color: Colors.white.withValues(alpha: 0.8),
            fontSize: 14,
          ),
        ),
      ],
    );
  }

  Widget _buildQuickActionCard({
    required IconData icon,
    required String title,
    required Color color,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, 5),
            ),
          ],
        ),
        child: Column(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: color.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: FaIcon(icon, color: color, size: 24),
            ),
            const SizedBox(height: 12),
            Text(
              title,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Queries List Page
class QueriesListPage extends StatelessWidget {
  final String title;
  final List<QueryItem> queries;

  const QueriesListPage({
    super.key,
    required this.title,
    required this.queries,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF7F8FC),
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.black),
          onPressed: () => Navigator.of(context).pop(),
        ),
        title: Text(
          title,
          style: const TextStyle(
            color: Colors.black,
            fontWeight: FontWeight.bold,
          ),
        ),
        centerTitle: true,
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 12.0),
            child: CircleAvatar(
              radius: 18,
              backgroundColor: Colors.grey.shade200,
              child: const Icon(Icons.more_horiz, color: Colors.black54),
            ),
          ),
        ],
      ),
      body: Column(
        children: [
          // Search Bar
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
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
              child: TextField(
                decoration: InputDecoration(
                  hintText: 'Search queries...',
                  border: InputBorder.none,
                  prefixIcon: const Icon(Icons.search, color: Colors.grey),
                  suffixIcon: IconButton(
                    icon: const Icon(Icons.filter_list, color: Colors.grey),
                    onPressed: () {},
                  ),
                ),
              ),
            ),
          ),

          // Filter Chips
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16.0),
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  _buildFilterChip('All', true),
                  _buildFilterChip('Resolved', false),
                  _buildFilterChip('Pending', false),
                  _buildFilterChip('High Priority', false),
                ],
              ),
            ),
          ),

          const SizedBox(height: 8),

          // Query List
          Expanded(
            child: ListView.separated(
              padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8),
              itemCount: queries.length,
              itemBuilder: (context, index) {
                return QueryListItem(query: queries[index]);
              },
              separatorBuilder: (context, index) => const SizedBox(height: 12),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterChip(String label, bool isSelected) {
    return Container(
      margin: const EdgeInsets.only(right: 8),
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
      decoration: BoxDecoration(
        color: isSelected ? const Color(0xFF6A5AE0) : Colors.white,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(
          color: isSelected ? const Color(0xFF6A5AE0) : Colors.grey.shade300,
        ),
      ),
      child: Text(
        label,
        style: TextStyle(
          color: isSelected ? Colors.white : Colors.black87,
          fontWeight: FontWeight.w500,
          fontSize: 14,
        ),
      ),
    );
  }
}

// Query Details Page
class QueryDetailsPage extends StatefulWidget {
  final QueryItem query;

  const QueryDetailsPage({super.key, required this.query});

  @override
  State<QueryDetailsPage> createState() => _QueryDetailsPageState();
}

class _QueryDetailsPageState extends State<QueryDetailsPage>
    with TickerProviderStateMixin {
  late TabController _tabController;
  final TextEditingController _messageController = TextEditingController();
  final List<Message> _messages = [];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);

    // Initialize with some messages
    _messages.addAll([
      Message(
        sender: widget.query.name,
        text: widget.query.description,
        time: DateTime.now().subtract(const Duration(hours: 2)),
        isMe: false,
      ),
      Message(
        sender: 'Support Team',
        text: 'Thank you for your query. We\'re looking into it and will get back to you soon.',
        time: DateTime.now().subtract(const Duration(hours: 1)),
        isMe: true,
      ),
    ]);
  }

  @override
  void dispose() {
    _tabController.dispose();
    _messageController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF7F8FC),
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.black),
          onPressed: () => Navigator.of(context).pop(),
        ),
        title: Text(
          'Query Details',
          style: const TextStyle(
            color: Colors.black,
            fontWeight: FontWeight.bold,
          ),
        ),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.edit, color: Colors.black),
            onPressed: () {},
          ),
          IconButton(
            icon: const Icon(Icons.more_vert, color: Colors.black),
            onPressed: () {},
          ),
        ],
      ),
      body: Column(
        children: [
          // Client Info Card
          Container(
            margin: const EdgeInsets.all(16),
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.05),
                  blurRadius: 10,
                  offset: const Offset(0, 5),
                ),
              ],
            ),
            child: Column(
              children: [
                Row(
                  children: [
                    Stack(
                      children: [
                        CircleAvatar(
                          radius: 30,
                          backgroundImage: NetworkImage(widget.query.imageUrl),
                        ),
                        Positioned(
                          bottom: 0,
                          right: 0,
                          child: Container(
                            width: 12,
                            height: 12,
                            decoration: BoxDecoration(
                              color: Colors.green,
                              shape: BoxShape.circle,
                              border: Border.all(color: Colors.white, width: 2),
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            widget.query.name,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 18,
                              color: Colors.black87,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            widget.query.type,
                            style: const TextStyle(
                              color: Colors.grey,
                              fontSize: 14,
                            ),
                          ),
                        ],
                      ),
                    ),
                    _buildStatusChip(widget.query.status),
                  ],
                ),
                const SizedBox(height: 16),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    _buildInfoItem('Query ID', widget.query.queryId),
                    _buildInfoItem('Date', widget.query.date),
                  ],
                ),
              ],
            ),
          ),

          // Tab Bar
          Container(
            margin: const EdgeInsets.symmetric(horizontal: 16),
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
            child: TabBar(
              controller: _tabController,
              labelColor: const Color(0xFF6A5AE0),
              unselectedLabelColor: Colors.grey,
              indicatorColor: const Color(0xFF6A5AE0),
              tabs: const [
                Tab(text: 'Details'),
                Tab(text: 'Messages'),
                Tab(text: 'Documents'),
              ],
            ),
          ),

          // Tab Content
          Expanded(
            child: TabBarView(
              controller: _tabController,
              children: [
                // Details Tab
                _buildDetailsTab(),
                // Messages Tab
                _buildMessagesTab(),
                // Documents Tab
                _buildDocumentsTab(),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatusChip(String status) {
    Color chipColor;
    Color textColor;

    switch (status) {
      case 'High Priority':
        chipColor = Colors.red.withValues(alpha: 0.2);
        textColor = Colors.red;
        break;
      case 'In Progress':
        chipColor = Colors.orange.withValues(alpha: 0.2);
        textColor = Colors.orange;
        break;
      case 'Pending':
        chipColor = Colors.blue.withValues(alpha: 0.2);
        textColor = Colors.blue;
        break;
      case 'Resolved':
        chipColor = Colors.green.withValues(alpha: 0.2);
        textColor = Colors.green;
        break;
      default:
        chipColor = Colors.grey.withValues(alpha: 0.2);
        textColor = Colors.grey;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
      decoration: BoxDecoration(
        color: chipColor,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        status,
        style: TextStyle(
          color: textColor,
          fontWeight: FontWeight.bold,
          fontSize: 12,
        ),
      ),
    );
  }

  Widget _buildInfoItem(String label, String value) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            color: Colors.grey,
            fontSize: 12,
          ),
        ),
        Text(
          value,
          style: const TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 14,
            color: Colors.black87,
          ),
        ),
      ],
    );
  }

  Widget _buildDetailsTab() {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: ListView(
        children: [
          // Description Card
          Container(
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
                const Text(
                  'Description',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  widget.query.description,
                  style: const TextStyle(
                    fontSize: 14,
                    color: Colors.black87,
                    height: 1.5,
                  ),
                ),
              ],
            ),
          ),

          const SizedBox(height: 16),

          // Timeline Card
          Container(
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
                const Text(
                  'Timeline',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 16),
                ...widget.query.messages.map((message) => Padding(
                  padding: const EdgeInsets.only(bottom: 12),
                  child: Row(
                    children: [
                      Container(
                        width: 8,
                        height: 8,
                        decoration: BoxDecoration(
                          color: const Color(0xFF6A5AE0),
                          shape: BoxShape.circle,
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          message,
                          style: const TextStyle(
                            fontSize: 14,
                            color: Colors.black87,
                          ),
                        ),
                      ),
                    ],
                  ),
                )),
              ],
            ),
          ),

          const SizedBox(height: 16),

          // Actions Card
          Container(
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
                const Text(
                  'Actions',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () {},
                        style: ElevatedButton.styleFrom(
                          backgroundColor: const Color(0xFF6A5AE0),
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(8),
                          ),
                        ),
                        child: const Text('Mark as Resolved'),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: OutlinedButton(
                        onPressed: () {},
                        style: OutlinedButton.styleFrom(
                          foregroundColor: const Color(0xFF6A5AE0),
                          side: const BorderSide(color: Color(0xFF6A5AE0)),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(8),
                          ),
                        ),
                        child: const Text('Assign to Agent'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildMessagesTab() {
    return Column(
      children: [
        Expanded(
          child: ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: _messages.length,
            itemBuilder: (context, index) {
              final message = _messages[index];
              return _buildMessageBubble(message);
            },
          ),
        ),
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            boxShadow: [
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.05),
                blurRadius: 10,
              ),
            ],
          ),
          child: Row(
            children: [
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
                    contentPadding: const EdgeInsets.symmetric(
                      horizontal: 20,
                      vertical: 12,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 8),
              Container(
                decoration: BoxDecoration(
                  color: const Color(0xFF6A5AE0),
                  shape: BoxShape.circle,
                ),
                child: IconButton(
                  icon: const Icon(Icons.send, color: Colors.white),
                  onPressed: () {
                    if (_messageController.text.isNotEmpty) {
                      setState(() {
                        _messages.add(Message(
                          sender: 'Support Team',
                          text: _messageController.text,
                          time: DateTime.now(),
                          isMe: true,
                        ));
                        _messageController.clear();
                      });
                    }
                  },
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildMessageBubble(Message message) {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      child: Row(
        mainAxisAlignment:
        message.isMe ? MainAxisAlignment.end : MainAxisAlignment.start,
        children: [
          if (!message.isMe) ...[
            CircleAvatar(
              radius: 16,
              backgroundImage: NetworkImage(widget.query.imageUrl),
            ),
            const SizedBox(width: 8),
          ],
          Flexible(
            child: Container(
              padding: const EdgeInsets.symmetric(
                horizontal: 16,
                vertical: 12,
              ),
              decoration: BoxDecoration(
                color: message.isMe
                    ? const Color(0xFF6A5AE0)
                    : Colors.grey.shade200,
                borderRadius: BorderRadius.circular(16),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    message.text,
                    style: TextStyle(
                      color: message.isMe ? Colors.white : Colors.black87,
                      fontSize: 14,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    _formatTime(message.time),
                    style: TextStyle(
                      color: message.isMe
                          ? Colors.white.withValues(alpha: 0.7)
                          : Colors.grey.shade600,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
          ),
          if (message.isMe) const SizedBox(width: 8),
        ],
      ),
    );
  }

  String _formatTime(DateTime time) {
    final now = DateTime.now();
    final difference = now.difference(time);

    if (difference.inMinutes < 1) {
      return 'Just now';
    } else if (difference.inHours < 1) {
      return '${difference.inMinutes}m ago';
    } else if (difference.inDays < 1) {
      return '${difference.inHours}h ago';
    } else {
      return '${difference.inDays}d ago';
    }
  }

  Widget _buildDocumentsTab() {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: ListView(
        children: [
          _buildDocumentItem(
            title: 'Query Form',
            date: 'May 15, 2023',
            icon: FontAwesomeIcons.fileAlt,
            color: const Color(0xFF6A5AE0),
          ),
          const SizedBox(height: 12),
          _buildDocumentItem(
            title: 'ID Proof',
            date: 'May 15, 2023',
            icon: FontAwesomeIcons.idCard,
            color: const Color(0xFFF39C12),
          ),
          const SizedBox(height: 12),
          _buildDocumentItem(
            title: 'Policy Document',
            date: 'May 14, 2023',
            icon: FontAwesomeIcons.fileContract,
            color: const Color(0xFF4CAF50),
          ),
          const SizedBox(height: 12),
          _buildDocumentItem(
            title: 'Supporting Documents',
            date: 'May 14, 2023',
            icon: FontAwesomeIcons.file,
            color: const Color(0xFF9C27B0),
          ),
          const SizedBox(height: 24),

          // Upload New Document
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: Colors.grey.shade300,
                style: BorderStyle.solid,
              ),
            ),
            child: Column(
              children: [
                const Icon(
                  Icons.cloud_upload_outlined,
                  size: 48,
                  color: Color(0xFF6A5AE0),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Upload New Document',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 4),
                const Text(
                  'PDF, DOC, DOCX up to 10MB',
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.grey,
                  ),
                ),
                const SizedBox(height: 16),
                ElevatedButton(
                  onPressed: () {},
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6A5AE0),
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(8),
                    ),
                  ),
                  child: const Text('Choose File'),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDocumentItem({
    required String title,
    required String date,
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
              borderRadius: BorderRadius.circular(8),
            ),
            child: FaIcon(icon, color: color, size: 20),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  date,
                  style: const TextStyle(
                    fontSize: 12,
                    color: Colors.grey,
                  ),
                ),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.download_outlined, color: Colors.grey),
            onPressed: () {},
          ),
        ],
      ),
    );
  }
}

// Home Header Widget
class HomeHeader extends StatelessWidget {
  const HomeHeader({super.key});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 20.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          IconButton(
            icon: const Icon(Icons.arrow_back, color: Colors.black),
            onPressed: () => Navigator.of(context).pop(),
          ),
          const Text(
            'Hello Irshad',
            style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
          ),
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(
              color: Colors.blue.shade50,
              shape: BoxShape.circle,
            ),
            child: CircleAvatar(
              radius: 20,
              backgroundColor: Colors.blue.shade50,
              child: FaIcon(
                FontAwesomeIcons.userTie,
                color: Colors.blue.shade600,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// Credits Card Widget
class CreditsCard extends StatelessWidget {
  const CreditsCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF1E1E2D), Color(0xFF2D2D44)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1E1E2D).withValues(alpha: 0.3),
            blurRadius: 15,
            offset: const Offset(0, 5),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(16),
            ),
            child: const FaIcon(
              FontAwesomeIcons.trophy,
              color: Color(0xFFFFD700),
              size: 32,
            ),
          ),
          const SizedBox(width: 20),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  '400 Credits',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 6),
                SingleChildScrollView(
                  scrollDirection: Axis.horizontal,
                  child: Row(
                    children: [
                      const Text(
                        'Total Accrued 150',
                        style: TextStyle(color: Colors.white70, fontSize: 14),
                      ),
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                        decoration: BoxDecoration(
                          color: Colors.green.withValues(alpha: 0.2),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: const Text(
                          '+12%',
                          style: TextStyle(
                            color: Colors.green,
                            fontSize: 12,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(
              color: const Color(0xFFF75555),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.add, color: Colors.white),
          ),
        ],
      ),
    );
  }
}

// Section Header Widget
class SectionHeader extends StatelessWidget {
  final String title;
  final VoidCallback onSeeAll;

  const SectionHeader({super.key, required this.title, required this.onSeeAll});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title,
          style: const TextStyle(
            fontSize: 20,
            fontWeight: FontWeight.bold,
            color: Colors.black87,
          ),
        ),
        TextButton(
          onPressed: onSeeAll,
          style: TextButton.styleFrom(
            backgroundColor: const Color(0xFFFEE8E8),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
          ),
          child: const Text(
            'SEE ALL',
            style: TextStyle(
              color: Color(0xFFF75555),
              fontWeight: FontWeight.bold,
              fontSize: 12,
            ),
          ),
        ),
      ],
    );
  }
}

// Query List Widget
class QueryList extends StatelessWidget {
  final List<QueryItem> queries;
  final bool isLockedPink;

  const QueryList({
    super.key,
    required this.queries,
    this.isLockedPink = false,
  });

  @override
  Widget build(BuildContext context) {
    return ListView.separated(
      physics: const NeverScrollableScrollPhysics(),
      shrinkWrap: true,
      itemCount: queries.length,
      itemBuilder: (context, index) {
        return QueryListItem(query: queries[index], isLockedPink: isLockedPink);
      },
      separatorBuilder: (context, index) => const SizedBox(height: 12),
    );
  }
}

// Query List Item Widget
class QueryListItem extends StatelessWidget {
  final QueryItem query;
  final bool isLockedPink;

  const QueryListItem({
    super.key,
    required this.query,
    this.isLockedPink = false,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => QueryDetailsPage(query: query),
          ),
        );
      },
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, 5),
            ),
          ],
        ),
        child: Row(
          children: [
            // Profile Image with Online Indicator
            Stack(
              children: [
                CircleAvatar(
                  radius: 28,
                  backgroundImage: NetworkImage(query.imageUrl),
                ),
                Positioned(
                  bottom: 0,
                  right: 0,
                  child: Container(
                    width: 12,
                    height: 12,
                    decoration: BoxDecoration(
                      color: Colors.green,
                      shape: BoxShape.circle,
                      border: Border.all(color: Colors.white, width: 2),
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    query.name,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                      color: Colors.black87,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Text(
                        query.type,
                        style: const TextStyle(
                          color: Colors.grey,
                          fontSize: 14,
                        ),
                      ),
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                        decoration: BoxDecoration(
                          color: Colors.orange.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: const Text(
                          'New',
                          style: TextStyle(
                            color: Colors.orange,
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    query.description,
                    style: const TextStyle(
                      color: Colors.grey,
                      fontSize: 12,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
              ),
            ),
            if (query.isLocked)
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: isLockedPink
                      ? const Color(0xFFFEE8E8)
                      : Colors.grey.shade100,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: FaIcon(
                  FontAwesomeIcons.lock,
                  size: 16,
                  color: isLockedPink
                      ? const Color(0xFFF75555)
                      : Colors.grey.shade600,
                ),
              ),
          ],
        ),
      ),
    );
  }
}