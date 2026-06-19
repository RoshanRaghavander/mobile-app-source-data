import 'package:flutter/material.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';
import 'dart:math' as math;

// Helper function to convert opacity to an alpha value, as requested.
int alphaFromOpacity(double opacity) => (opacity * 255).round();

class DrivingScorePage extends StatefulWidget {
  const DrivingScorePage({super.key});

  @override
  State<DrivingScorePage> createState() => _DrivingScorePageState();
}

class _DrivingScorePageState extends State<DrivingScorePage> with TickerProviderStateMixin {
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF7F8FC), // Light grey background
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.black),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'Driving Score',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.notifications_outlined, color: Colors.black),
            onPressed: () {},
          ),
        ],
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              ScoreHeader(),
              const SizedBox(height: 20),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Driving metrics',
                      style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                    ),
                    TextButton(
                      onPressed: () {
                        Navigator.push(
                          context,
                          PageRouteBuilder(
                            transitionDuration: const Duration(milliseconds: 500),
                            pageBuilder: (context, animation, secondaryAnimation) => const DrivingHistoryScreen(),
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
                        'View History',
                        style: TextStyle(color: Color(0xFF3D438A)),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 15),
              const DrivingMetricsList(),
              const SizedBox(height: 20),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.04),
                        blurRadius: 10,
                      )
                    ],
                  ),
                  child: InkWell(
                    onTap: () {
                      Navigator.push(
                        context,
                        PageRouteBuilder(
                          transitionDuration: const Duration(milliseconds: 500),
                          pageBuilder: (context, animation, secondaryAnimation) => const DrivingTipsScreen(),
                          transitionsBuilder: (context, animation, secondaryAnimation, child) {
                            return FadeTransition(
                              opacity: animation,
                              child: child,
                            );
                          },
                        ),
                      );
                    },
                    borderRadius: BorderRadius.circular(20),
                    child: Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(12),
                          decoration: BoxDecoration(
                            color: const Color(0xFFE8E6FC),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const FaIcon(
                            FontAwesomeIcons.lightbulb,
                            color: Color(0xFF6A5AE0),
                            size: 24,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                'Driving Tips',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                'Improve your driving score with these tips',
                                style: TextStyle(
                                  color: Colors.grey[600],
                                  fontSize: 14,
                                ),
                              ),
                            ],
                          ),
                        ),
                        const Icon(Icons.chevron_right, color: Colors.grey),
                      ],
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
    );
  }
}

class ScoreHeader extends StatelessWidget {
  const ScoreHeader({super.key});

  @override
  Widget build(BuildContext context) {
    const double score = 7;
    const double maxScore = 10;
    final double percentage = score / maxScore;

    return Container(
      padding: const EdgeInsets.fromLTRB(20, 20, 20, 30),
      decoration: const BoxDecoration(
        color: Color(0xFF3D438A),
        borderRadius: BorderRadius.only(
          bottomLeft: Radius.circular(30),
          bottomRight: Radius.circular(30),
        ),
      ),
      child: Column(
        children: [
          const Text(
            'Your average driving score',
            style: TextStyle(color: Colors.white70, fontSize: 16),
          ),
          const SizedBox(height: 20),
          SizedBox(
            width: 250,
            height: 125,
            child: Stack(
              alignment: Alignment.center,
              children: [
                // The custom painter for the gauge
                SizedBox.expand(
                  child: CustomPaint(
                    painter: ScoreGaugePainter(
                      percentage: percentage,
                      progressColor: const Color(0xFF34D399), // Green
                    ),
                  ),
                ),
                // The text inside the gauge
                const Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Text('Good', style: TextStyle(color: Colors.white70, fontSize: 18)),
                    SizedBox(height: 5),
                    Text(
                      '7',
                      style: TextStyle(
                          color: Colors.white,
                          fontSize: 50,
                          fontWeight: FontWeight.bold),
                    ),
                  ],
                ),
                // Min and Max score labels
                const Positioned(
                  bottom: 10,
                  left: 20,
                  child: Text('0', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                ),
                const Positioned(
                  bottom: 10,
                  right: 20,
                  child: Text('10', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),
          const Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(FontAwesomeIcons.chartLine, color: Color(0xFF34D399), size: 16),
              SizedBox(width: 8),
              Text(
                '2 points better than last week',
                style: TextStyle(color: Colors.white, fontSize: 14),
              ),
            ],
          )
        ],
      ),
    );
  }
}

class ScoreGaugePainter extends CustomPainter {
  final double percentage;
  final Color progressColor;

  ScoreGaugePainter({required this.percentage, required this.progressColor});

  @override
  void paint(Canvas canvas, Size size) {
    final center = Offset(size.width / 2, size.height);
    final rect = Rect.fromCircle(center: center, radius: size.width / 2);
    const startAngle = -math.pi;
    const sweepAngle = math.pi;
    const strokeWidth = 18.0;

    // Background Arc
    final backgroundPaint = Paint()
      ..color = Colors.white.withValues(alpha: 0.2)
      ..style = PaintingStyle.stroke
      ..strokeWidth = strokeWidth
      ..strokeCap = StrokeCap.round;
    canvas.drawArc(rect, startAngle, sweepAngle, false, backgroundPaint);

    // Progress Arc
    final progressPaint = Paint()
      ..color = progressColor
      ..style = PaintingStyle.stroke
      ..strokeWidth = strokeWidth
      ..strokeCap = StrokeCap.round;
    canvas.drawArc(rect, startAngle, sweepAngle * percentage, false, progressPaint);
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) {
    return true;
  }
}

class DrivingMetricsList extends StatelessWidget {
  const DrivingMetricsList({super.key});

  @override
  Widget build(BuildContext context) {
    return const Padding(
      padding: EdgeInsets.symmetric(horizontal: 20.0),
      child: Column(
        children: [
          DrivingMetricCard(
            icon: FontAwesomeIcons.gaugeHigh,
            iconBgColor: Color(0xFFE8E6FC),
            iconColor: Color(0xFF6A5AE0),
            title: 'Speed',
            rating: 'Excellent',
            ratingColor: Color(0xFF34D399),
            score: '10/10',
            change: '+2',
            changeColor: Color(0xFF34D399),
            description: "How fast you drive, and whether you're staying within the speed limit",
            isPositiveChange: true,
          ),
          SizedBox(height: 15),
          DrivingMetricCard(
            icon: FontAwesomeIcons.exclamation,
            iconBgColor: Color(0xFFE8E6FC),
            iconColor: Color(0xFF6A5AE0),
            title: 'Braking',
            rating: 'Good',
            ratingColor: Color(0xFFFBBF24),
            score: '8/10',
            description: "How quickly you stop, and if you give yourself to slow down safely",
          ),
          SizedBox(height: 15),
          DrivingMetricCard(
            icon: FontAwesomeIcons.codeBranch,
            iconBgColor: Color(0xFFE8E6FC),
            iconColor: Color(0xFF6A5AE0),
            title: 'Cornering',
            rating: 'Fair',
            ratingColor: Color(0xFFF87171),
            score: '2/10',
            change: '-4',
            changeColor: Color(0xFFF87171),
            description: "How smoothly you turn, and whether you give other drivers enough indication",
            isPositiveChange: false,
          ),
          SizedBox(height: 15),
          DrivingMetricCard(
            icon: FontAwesomeIcons.phone,
            iconBgColor: Color(0xFFE8E6FC),
            iconColor: Color(0xFF6A5AE0),
            title: 'Phone Usage',
            rating: 'Poor',
            ratingColor: Color(0xFFEF4444),
            score: '1/10',
            change: '-1',
            changeColor: Color(0xFFEF4444),
            description: "How often you use your phone while driving",
            isPositiveChange: false,
          ),
          SizedBox(height: 15),
          DrivingMetricCard(
            icon: FontAwesomeIcons.route,
            iconBgColor: Color(0xFFE8E6FC),
            iconColor: Color(0xFF6A5AE0),
            title: 'Route Planning',
            rating: 'Excellent',
            ratingColor: Color(0xFF34D399),
            score: '9/10',
            change: '+3',
            changeColor: Color(0xFF34D399),
            description: "How efficiently you plan your routes and avoid traffic",
            isPositiveChange: true,
          ),
        ],
      ),
    );
  }
}

class DrivingMetricCard extends StatelessWidget {
  final IconData icon;
  final Color iconBgColor;
  final Color iconColor;
  final String title;
  final String rating;
  final Color ratingColor;
  final String score;
  final String? change;
  final Color? changeColor;
  final bool? isPositiveChange;
  final String description;

  const DrivingMetricCard({
    super.key,
    required this.icon,
    required this.iconBgColor,
    required this.iconColor,
    required this.title,
    required this.rating,
    required this.ratingColor,
    required this.score,
    this.change,
    this.changeColor,
    this.isPositiveChange,
    required this.description,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          PageRouteBuilder(
            transitionDuration: const Duration(milliseconds: 500),
            pageBuilder: (context, animation, secondaryAnimation) =>
                DrivingDetailScreen(
                  title: title,
                  rating: rating,
                  ratingColor: ratingColor,
                  score: score,
                  change: change,
                  changeColor: changeColor,
                  isPositiveChange: isPositiveChange,
                  description: description,
                  icon: icon,
                  iconColor: iconColor,
                ),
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
      borderRadius: BorderRadius.circular(20),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(20),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 10,
            )
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: iconBgColor,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: FaIcon(icon, color: iconColor, size: 20),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        title,
                        style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        rating,
                        style: TextStyle(
                            color: ratingColor,
                            fontWeight: FontWeight.bold,
                            fontSize: 13),
                      ),
                    ],
                  ),
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.end,
                  children: [
                    Text(
                      score,
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                    ),
                    if (change != null) ...[
                      const SizedBox(height: 4),
                      Row(
                        children: [
                          FaIcon(
                            isPositiveChange == true
                                ? FontAwesomeIcons.arrowTrendUp
                                : FontAwesomeIcons.arrowTrendDown,
                            color: changeColor,
                            size: 14,
                          ),
                          const SizedBox(width: 4),
                          Text(
                            change!,
                            style: TextStyle(
                                color: changeColor,
                                fontWeight: FontWeight.bold,
                                fontSize: 13),
                          ),
                        ],
                      ),
                    ]
                  ],
                ),
              ],
            ),
            const SizedBox(height: 12),
            Text(
              description,
              style: TextStyle(color: Colors.grey[600], fontSize: 14, height: 1.4),
            ),
          ],
        ),
      ),
    );
  }
}

// --- New Screens ---

// Driving Detail Screen
class DrivingDetailScreen extends StatefulWidget {
  final String title;
  final String rating;
  final Color ratingColor;
  final String score;
  final String? change;
  final Color? changeColor;
  final bool? isPositiveChange;
  final String description;
  final IconData icon;
  final Color iconColor;

  const DrivingDetailScreen({
    super.key,
    required this.title,
    required this.rating,
    required this.ratingColor,
    required this.score,
    this.change,
    this.changeColor,
    this.isPositiveChange,
    required this.description,
    required this.icon,
    required this.iconColor,
  });

  @override
  State<DrivingDetailScreen> createState() => _DrivingDetailScreenState();
}

class _DrivingDetailScreenState extends State<DrivingDetailScreen> with TickerProviderStateMixin {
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
        title: Text(widget.title, style: const TextStyle(fontWeight: FontWeight.bold)),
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
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(20),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.05),
                      blurRadius: 15,
                    )
                  ],
                ),
                child: Column(
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: widget.iconColor.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: FaIcon(widget.icon, color: widget.iconColor, size: 32),
                        ),
                        const SizedBox(width: 20),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.title,
                                style: const TextStyle(
                                  fontSize: 24,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 8),
                              Row(
                                children: [
                                  Text(
                                    widget.rating,
                                    style: TextStyle(
                                      color: widget.ratingColor,
                                      fontWeight: FontWeight.bold,
                                      fontSize: 18,
                                    ),
                                  ),
                                  const SizedBox(width: 10),
                                  Text(
                                    widget.score,
                                    style: const TextStyle(
                                      fontWeight: FontWeight.bold,
                                      fontSize: 18,
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 20),
                    const Divider(),
                    const SizedBox(height: 20),
                    Text(
                      widget.description,
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey[700],
                        height: 1.5,
                      ),
                    ),
                    const SizedBox(height: 20),
                    if (widget.change != null) ...[
                      Row(
                        children: [
                          FaIcon(
                            widget.isPositiveChange == true
                                ? FontAwesomeIcons.arrowTrendUp
                                : FontAwesomeIcons.arrowTrendDown,
                            color: widget.changeColor,
                            size: 16,
                          ),
                          const SizedBox(width: 8),
                          Text(
                            '${widget.change} from last week',
                            style: TextStyle(
                              color: widget.changeColor,
                              fontWeight: FontWeight.bold,
                              fontSize: 16,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 20),
                    ],
                  ],
                ),
              ),
              const SizedBox(height: 30),
              const Text(
                'Detailed Analysis',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              _buildAnalysisCard(
                title: 'Performance Overview',
                description: _getPerformanceOverview(),
                icon: FontAwesomeIcons.chartLine,
                color: Colors.blue,
              ),
              const SizedBox(height: 16),
              _buildAnalysisCard(
                title: 'Improvement Tips',
                description: _getImprovementTips(),
                icon: FontAwesomeIcons.lightbulb,
                color: Colors.amber,
              ),
              const SizedBox(height: 16),
              _buildAnalysisCard(
                title: 'Impact on Score',
                description: _getImpactOnScore(),
                icon: FontAwesomeIcons.percent,
                color: Colors.green,
              ),
              const SizedBox(height: 30),
              const Text(
                'Weekly Trend',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(20),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.05),
                      blurRadius: 10,
                    )
                  ],
                ),
                height: 200,
                child: CustomPaint(
                  painter: TrendChartPainter(
                    data: _getWeeklyData(),
                    color: widget.ratingColor,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildAnalysisCard({
    required String title,
    required String description,
    required IconData icon,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          )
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
                  style: const TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  description,
                  style: TextStyle(
                    fontSize: 14,
                    color: Colors.grey[600],
                    height: 1.4,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  String _getPerformanceOverview() {
    switch (widget.title) {
      case 'Speed':
        return 'You consistently drive at or below the speed limit. Your average speed is 5-10 km/h below the limit in most areas.';
      case 'Braking':
        return 'Your braking is generally smooth, but there are occasional hard brakes. Try to maintain more following distance.';
      case 'Cornering':
        return 'Your cornering needs improvement. You tend to take corners too quickly and without proper signaling.';
      case 'Phone Usage':
        return 'You frequently use your phone while driving. This is extremely dangerous and negatively impacts your score.';
      case 'Route Planning':
        return 'Your route planning is excellent. You efficiently avoid traffic and choose optimal routes.';
      default:
        return 'Your performance in this area needs attention.';
    }
  }

  String _getImprovementTips() {
    switch (widget.title) {
      case 'Speed':
        return 'Continue maintaining safe speeds. Be extra cautious in school zones and residential areas.';
      case 'Braking':
        return 'Increase your following distance to at least 3 seconds. Look ahead and anticipate stops.';
      case 'Cornering':
        return 'Slow down before turns, signal in advance, and accelerate smoothly out of turns.';
      case 'Phone Usage':
        return 'Put your phone in driving mode or use a hands-free system. Avoid all distractions while driving.';
      case 'Route Planning':
        return 'Continue using navigation apps to avoid traffic. Consider alternative routes during peak hours.';
      default:
        return 'Focus on improving your driving habits in this area.';
    }
  }

  String _getImpactOnScore() {
    switch (widget.title) {
      case 'Speed':
        return 'This metric contributes 20% to your overall driving score. Excellent performance here significantly boosts your rating.';
      case 'Braking':
        return 'This metric contributes 25% to your overall driving score. Improving your braking could raise your score by 1-2 points.';
      case 'Cornering':
        return 'This metric contributes 15% to your overall driving score. Better cornering could improve your score substantially.';
      case 'Phone Usage':
        return 'This metric contributes 30% to your overall driving score. Reducing phone usage could dramatically improve your score.';
      case 'Route Planning':
        return 'This metric contributes 10% to your overall driving score. Your excellent performance here is helping your score.';
      default:
        return 'This metric contributes to your overall driving score.';
    }
  }

  List<double> _getWeeklyData() {
    switch (widget.title) {
      case 'Speed':
        return [8.5, 8.7, 9.0, 9.2, 9.5, 9.8, 10.0];
      case 'Braking':
        return [6.0, 6.5, 7.0, 7.2, 7.5, 7.8, 8.0];
      case 'Cornering':
        return [4.0, 3.8, 3.5, 3.2, 2.8, 2.5, 2.0];
      case 'Phone Usage':
        return [3.0, 2.8, 2.5, 2.2, 1.8, 1.5, 1.0];
      case 'Route Planning':
        return [7.0, 7.5, 8.0, 8.2, 8.5, 8.8, 9.0];
      default:
        return [5.0, 5.5, 6.0, 6.5, 7.0, 7.5, 8.0];
    }
  }
}

class TrendChartPainter extends CustomPainter {
  final List<double> data;
  final Color color;

  TrendChartPainter({required this.data, required this.color});

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = color
      ..style = PaintingStyle.stroke
      ..strokeWidth = 3.0
      ..strokeCap = StrokeCap.round;

    final path = Path();
    final maxValue = data.reduce(math.max);
    final minValue = data.reduce(math.min);
    final range = maxValue - minValue;
    final xStep = size.width / (data.length - 1);

    for (int i = 0; i < data.length; i++) {
      final x = i * xStep;
      final y = size.height - ((data[i] - minValue) / range) * size.height;

      if (i == 0) {
        path.moveTo(x, y);
      } else {
        path.lineTo(x, y);
      }
    }

    canvas.drawPath(path, paint);

    // Draw points
    final pointPaint = Paint()
      ..color = color
      ..style = PaintingStyle.fill;

    for (int i = 0; i < data.length; i++) {
      final x = i * xStep;
      final y = size.height - ((data[i] - minValue) / range) * size.height;

      canvas.drawCircle(Offset(x, y), 5.0, pointPaint);
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => true;
}

// Driving History Screen - Modern Design
class DrivingHistoryScreen extends StatefulWidget {
  const DrivingHistoryScreen({super.key});

  @override
  State<DrivingHistoryScreen> createState() => _DrivingHistoryScreenState();
}

class _DrivingHistoryScreenState extends State<DrivingHistoryScreen> with TickerProviderStateMixin {
  late AnimationController _animationController;
  late Animation<double> _fadeAnimation;
  late TabController _tabController;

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
    _tabController = TabController(length: 2, vsync: this);
    _animationController.forward();
  }

  @override
  void dispose() {
    _animationController.dispose();
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Driving History', style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: const Color(0xFF3D438A),
          labelColor: const Color(0xFF3D438A),
          unselectedLabelColor: Colors.grey,
          tabs: const [
            Tab(text: 'Weekly Trend'),
            Tab(text: 'Trip History'),
          ],
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: TabBarView(
          controller: _tabController,
          children: [
            _buildWeeklyTrendTab(),
            _buildTripHistoryTab(),
          ],
        ),
      ),
    );
  }

  Widget _buildWeeklyTrendTab() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.05),
                  blurRadius: 15,
                )
              ],
            ),
            child: Column(
              children: [
                SingleChildScrollView(
                  scrollDirection:Axis.horizontal,

                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Weekly Driving Score',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                        decoration: BoxDecoration(
                          color: const Color(0xFF34D399).withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: const Text(
                          '+1.2 this week',
                          style: TextStyle(
                            color: Color(0xFF34D399),
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 20),
                SizedBox(
                  height: 200,
                  child: ModernWeeklyScoresChart(),
                ),
                const SizedBox(height: 20),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    _buildStatCard('Avg. Score', '7.2', Colors.blue),
                    _buildStatCard('Best Week', '8.5', Colors.green),
                    _buildStatCard('Improvement', '+1.2', Colors.amber),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 30),
          const Text(
            'Score Breakdown',
            style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 16),
          _buildScoreBreakdownCard(
            title: 'Speed',
            score: '8.5',
            change: '+0.5',
            isPositive: true,
            color: Colors.blue,
          ),
          const SizedBox(height: 12),
          _buildScoreBreakdownCard(
            title: 'Braking',
            score: '7.2',
            change: '+0.3',
            isPositive: true,
            color: Colors.green,
          ),
          const SizedBox(height: 12),
          _buildScoreBreakdownCard(
            title: 'Cornering',
            score: '5.8',
            change: '-0.2',
            isPositive: false,
            color: Colors.red,
          ),
          const SizedBox(height: 12),
          _buildScoreBreakdownCard(
            title: 'Phone Usage',
            score: '4.2',
            change: '+0.8',
            isPositive: true,
            color: Colors.purple,
          ),
        ],
      ),
    );
  }

  Widget _buildTripHistoryTab() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.05),
                  blurRadius: 15,
                )
              ],
            ),
            child: Column(
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Trip Statistics',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: const Color(0xFF3D438A).withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: const Text(
                        'Last 30 days',
                        style: TextStyle(
                          color: Color(0xFF3D438A),
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 20),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    _buildStatCard('Total Trips', '42', Colors.blue),
                    _buildStatCard('Distance', '325 km', Colors.green),
                    _buildStatCard('Avg. Score', '7.2', Colors.amber),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 30),
          const Text(
            'Recent Trips',
            style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 16),
          _buildModernTripCard(
            date: 'Today, 10:30 AM',
            distance: '12.5 km',
            duration: '25 min',
            score: '8.5',
            scoreColor: Colors.green,
            route: 'Home → Office',
          ),
          const SizedBox(height: 12),
          _buildModernTripCard(
            date: 'Yesterday, 6:15 PM',
            distance: '8.3 km',
            duration: '18 min',
            score: '7.2',
            scoreColor: Colors.amber,
            route: 'Office → Home',
          ),
          const SizedBox(height: 12),
          _buildModernTripCard(
            date: 'Mar 15, 2025, 8:45 AM',
            distance: '24.7 km',
            duration: '45 min',
            score: '9.1',
            scoreColor: Colors.green,
            route: 'Home → Client Meeting',
          ),
          const SizedBox(height: 12),
          _buildModernTripCard(
            date: 'Mar 14, 2025, 5:30 PM',
            distance: '5.2 km',
            duration: '15 min',
            score: '6.8',
            scoreColor: Colors.red,
            route: 'Mall → Home',
          ),
        ],
      ),
    );
  }

  Widget _buildStatCard(String title, String value, Color color) {
    return Column(
      children: [
        Text(
          title,
          style: TextStyle(
            fontSize: 14,
            color: Colors.grey[600],
          ),
        ),
        const SizedBox(height: 8),
        Text(
          value,
          style: TextStyle(
            fontSize: 20,
            fontWeight: FontWeight.bold,
            color: color,
          ),
        ),
      ],
    );
  }

  Widget _buildScoreBreakdownCard({
    required String title,
    required String score,
    required String change,
    required bool isPositive,
    required Color color,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          )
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
            child: FaIcon(
              _getIconForTitle(title),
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
                  title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 4),
                Row(
                  children: [
                    Text(
                      score,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(width: 8),
                    Row(
                      children: [
                        Icon(
                          isPositive ? Icons.arrow_upward : Icons.arrow_downward,
                          color: isPositive ? Colors.green : Colors.red,
                          size: 16,
                        ),
                        const SizedBox(width: 4),
                        Text(
                          change,
                          style: TextStyle(
                            color: isPositive ? Colors.green : Colors.red,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ],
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

  Widget _buildModernTripCard({
    required String date,
    required String distance,
    required String duration,
    required String score,
    required Color scoreColor,
    required String route,
  }) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                date,
                style: const TextStyle(
                  fontSize: 14,
                  color: Colors.grey,
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: scoreColor.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(
                      Icons.star,
                      color: scoreColor,
                      size: 14,
                    ),
                    const SizedBox(width: 4),
                    Text(
                      score,
                      style: TextStyle(
                        color: scoreColor,
                        fontWeight: FontWeight.bold,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              FaIcon(
                FontAwesomeIcons.route,
                color: Colors.grey[400],
                size: 16,
              ),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  route,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _buildTripStat('Distance', distance, FontAwesomeIcons.route),
              _buildTripStat('Duration', duration, FontAwesomeIcons.clock),
              _buildTripStat('Avg Speed', '32 km/h', FontAwesomeIcons.gauge),
            ],
          ),
          const SizedBox(height: 12),
          SizedBox(
            width: double.infinity,
            height: 60,
            child: CustomPaint(
              painter: TripRoutePainter(
                scoreColor: scoreColor,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildTripStat(String label, String value, IconData icon) {
    return Column(
      children: [
        FaIcon(
          icon,
          color: Colors.grey[400],
          size: 16,
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.bold,
          ),
        ),
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: Colors.grey[600],
          ),
        ),
      ],
    );
  }

  IconData _getIconForTitle(String title) {
    switch (title) {
      case 'Speed':
        return FontAwesomeIcons.gaugeHigh;
      case 'Braking':
        return FontAwesomeIcons.exclamation;
      case 'Cornering':
        return FontAwesomeIcons.codeBranch;
      case 'Phone Usage':
        return FontAwesomeIcons.phone;
      default:
        return FontAwesomeIcons.circle;
    }
  }
}

// Modern Weekly Scores Chart
class ModernWeeklyScoresChart extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      painter: ModernWeeklyScoresPainter(),
    );
  }
}

class ModernWeeklyScoresPainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final data = [5.0, 5.5, 6.2, 6.8, 7.0, 7.5, 7.0];
    final days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    // Background gradient
    final gradient = LinearGradient(
      colors: [
        const Color(0xFF3D438A).withValues(alpha: 0.8),
        const Color(0xFF3D438A).withValues(alpha: 0.1),
      ],
      begin: Alignment.topCenter,
      end: Alignment.bottomCenter,
    );

    final rect = Rect.fromLTWH(0, 0, size.width, size.height);
    final gradientRect = gradient.createShader(rect);

    // Draw gradient fill
    final fillPaint = Paint()
      ..shader = gradientRect
      ..style = PaintingStyle.fill;

    final path = Path();
    final maxValue = 10.0;
    final minValue = 0.0;
    final range = maxValue - minValue;
    final xStep = size.width / (data.length - 1);

    // Start from bottom left
    path.moveTo(0, size.height);

    // Create path for data points
    for (int i = 0; i < data.length; i++) {
      final x = i * xStep;
      final y = size.height - ((data[i] - minValue) / range) * size.height;
      path.lineTo(x, y);
    }

    // Complete the path to bottom right
    path.lineTo(size.width, size.height);
    path.close();

    canvas.drawPath(path, fillPaint);

    // Draw line
    final linePaint = Paint()
      ..color = const Color(0xFF3D438A)
      ..style = PaintingStyle.stroke
      ..strokeWidth = 3.0
      ..strokeCap = StrokeCap.round;

    final linePath = Path();
    for (int i = 0; i < data.length; i++) {
      final x = i * xStep;
      final y = size.height - ((data[i] - minValue) / range) * size.height;

      if (i == 0) {
        linePath.moveTo(x, y);
      } else {
        linePath.lineTo(x, y);
      }
    }

    canvas.drawPath(linePath, linePaint);

    // Draw points
    final pointPaint = Paint()
      ..color = Colors.white
      ..style = PaintingStyle.fill;

    final pointBorderPaint = Paint()
      ..color = const Color(0xFF3D438A)
      ..style = PaintingStyle.stroke
      ..strokeWidth = 2.0;

    for (int i = 0; i < data.length; i++) {
      final x = i * xStep;
      final y = size.height - ((data[i] - minValue) / range) * size.height;

      canvas.drawCircle(Offset(x, y), 6.0, pointBorderPaint);
      canvas.drawCircle(Offset(x, y), 4.0, pointPaint);
    }

    // Draw day labels
    final textPainter = TextPainter(
      textDirection: TextDirection.ltr,
    );

    for (int i = 0; i < days.length; i++) {
      final x = i * xStep;

      textPainter.text = TextSpan(
        text: days[i],
        style: const TextStyle(
          color: Colors.grey,
          fontSize: 12,
        ),
      );

      textPainter.layout();
      textPainter.paint(
        canvas,
        Offset(x - textPainter.width / 2, size.height + 5),
      );
    }

    // Draw horizontal grid lines
    final gridPaint = Paint()
      ..color = Colors.grey.withValues(alpha: 0.2)
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.0;

    for (int i = 0; i <= 5; i++) {
      final y = (i / 5) * size.height;
      canvas.drawLine(Offset(0, y), Offset(size.width, y), gridPaint);
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => true;
}

// Trip Route Painter
class TripRoutePainter extends CustomPainter {
  final Color scoreColor;

  TripRoutePainter({required this.scoreColor});

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = scoreColor
      ..style = PaintingStyle.stroke
      ..strokeWidth = 3.0
      ..strokeCap = StrokeCap.round;

    final path = Path();

    // Start point
    path.moveTo(size.width * 0.1, size.height * 0.7);

    // Create a wavy route
    path.cubicTo(
      size.width * 0.3, size.height * 0.5,
      size.width * 0.4, size.height * 0.3,
      size.width * 0.5, size.height * 0.4,
    );

    path.cubicTo(
      size.width * 0.6, size.height * 0.5,
      size.width * 0.7, size.height * 0.6,
      size.width * 0.9, size.height * 0.3,
    );

    canvas.drawPath(path, paint);

    // Draw start point
    final startPaint = Paint()
      ..color = Colors.green
      ..style = PaintingStyle.fill;

    canvas.drawCircle(
      Offset(size.width * 0.1, size.height * 0.7),
      6.0,
      startPaint,
    );

    // Draw end point
    final endPaint = Paint()
      ..color = Colors.red
      ..style = PaintingStyle.fill;

    canvas.drawCircle(
      Offset(size.width * 0.9, size.height * 0.3),
      6.0,
      endPaint,
    );
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => true;
}

// Driving Tips Screen
class DrivingTipsScreen extends StatefulWidget {
  const DrivingTipsScreen({super.key});

  @override
  State<DrivingTipsScreen> createState() => _DrivingTipsScreenState();
}

class _DrivingTipsScreenState extends State<DrivingTipsScreen> with TickerProviderStateMixin {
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
        title: const Text('Driving Tips', style: TextStyle(fontWeight: FontWeight.bold)),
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
          padding: const EdgeInsets.all(20.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Improve Your Driving Score',
                style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 20),
              _buildTipCard(
                title: 'Maintain Safe Distance',
                description: 'Keep at least a 3-second following distance from the vehicle in front of you. Increase this distance in poor weather conditions.',
                icon: FontAwesomeIcons.arrowsLeftRight,
                color: Colors.blue,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Avoid Distractions',
                description: 'Put your phone away and focus on the road. If you need to use your phone, pull over safely first.',
                icon: FontAwesomeIcons.mobileScreen,
                color: Colors.red,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Obey Speed Limits',
                description: 'Speed limits are set for safety. Driving at or below the limit gives you more time to react to hazards.',
                icon: FontAwesomeIcons.gaugeHigh,
                color: Colors.green,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Signal in Advance',
                description: 'Use your turn signals at least 100 feet before turning or changing lanes to give other drivers warning.',
                icon: FontAwesomeIcons.hand,
                color: Colors.amber,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Check Blind Spots',
                description: 'Always check your blind spots before changing lanes or making turns. Don\'t rely solely on mirrors.',
                icon: FontAwesomeIcons.eye,
                color: Colors.purple,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Plan Your Route',
                description: 'Use navigation apps to avoid traffic and choose the safest routes. Check road conditions before you leave.',
                icon: FontAwesomeIcons.map,
                color: Colors.teal,
              ),
              const SizedBox(height: 30),
              const Text(
                'Advanced Driving Techniques',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Smooth Braking',
                description: 'Brake smoothly and gradually. Sudden braking not only wears out your brakes faster but also increases the risk of accidents.',
                icon: FontAwesomeIcons.circleExclamation,
                color: Colors.orange,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Cornering Smoothly',
                description: 'Slow down before turns, not during them. Accelerate smoothly as you exit the turn. This maintains vehicle stability.',
                icon: FontAwesomeIcons.codeBranch,
                color: Colors.indigo,
              ),
              const SizedBox(height: 16),
              _buildTipCard(
                title: 'Defensive Driving',
                description: 'Anticipate the actions of other drivers. Be prepared for unexpected maneuvers and always have an escape route.',
                icon: FontAwesomeIcons.shield,
                color: Colors.green,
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
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
          )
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
                  style: const TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  description,
                  style: TextStyle(
                    fontSize: 14,
                    color: Colors.grey[600],
                    height: 1.4,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}