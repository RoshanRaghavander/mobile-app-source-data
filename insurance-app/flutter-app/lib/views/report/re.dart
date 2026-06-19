import 'package:flutter/material.dart';
import 'package:fl_chart/fl_chart.dart';
import 'package:font_awesome_flutter/font_awesome_flutter.dart';

// Helper function to convert opacity to an alpha value, as requested.
int alphaFromOpacity(double opacity) => (opacity * 255).round();

class ReportScreen extends StatelessWidget {
  const ReportScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Report'),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.notifications),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const NotificationScreen()),
              );
            },
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // First main section for Cumulative and Monthly Income
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: buildIncomeSection(context),
            ),
            const SizedBox(height: 13),
            // Second main section for Visits and Deals
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: buildStatsSection(context),
            ),
            const SizedBox(height: 13),
            // New section for recent activities
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: buildRecentActivitiesSection(),
            ),
          ],
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => const ClientsScreen()),
          );
        },
        child: const Icon(Icons.people),
      ),
    );
  }

  // Builds the top section with two donut charts
  Widget buildIncomeSection(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        children: [
          SectionHeader(
            title: 'Income',
            onViewAll: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const AllIncomeScreen()),
              );
            },
          ),
          const SizedBox(height: 20),
          IncomeChartCard(
            title: 'Cumulative Income',
            totalAmount: '100.030.450',
            directAmount: '100.000.000',
            directTitle: 'Cumulative Direct Income',
            indirectAmount: '30.450',
            indirectTitle: 'Cumulative Indirect Income',
            directValue: 95, // Percentage value for the chart
            indirectValue: 5,
          ),
          const SizedBox(height: 20),
          IncomeChartCard(
            title: 'Monthly Income',
            totalAmount: '100.030.450',
            directAmount: '100.000.000',
            directTitle: 'Monthly Direct Income',
            indirectAmount: '30.450',
            indirectTitle: 'Monthly Indirect Income',
            directValue: 80, // Different percentages for visual variety
            indirectValue: 20,
          ),
        ],
      ),
    );
  }

  // Builds the bottom section with stats and a bar chart
  Widget buildStatsSection(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        children: [
          SectionHeader(
            title: 'Performance',
            onViewAll: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const AllPerformanceScreen()),
              );
            },
          ),
          const SizedBox(height: 20),
          buildStatsRow(),
          const SizedBox(height: 30),
          buildBarChart(),
        ],
      ),
    );
  }

  Widget buildRecentActivitiesSection() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const SectionHeader(title: 'Recent Activities'),
          const SizedBox(height: 16),
          ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: 5,
            separatorBuilder: (context, index) => const Divider(height: 20),
            itemBuilder: (context, index) {
              final activities = [
                {'title': 'New Policy Sold', 'subtitle': 'Life Insurance - John Doe', 'time': '2 hours ago', 'icon': Icons.add_circle, 'color': Colors.green},
                {'title': 'Client Meeting', 'subtitle': 'Review with Sarah Johnson', 'time': '5 hours ago', 'icon': Icons.people, 'color': Colors.blue},
                {'title': 'Payment Received', 'subtitle': 'Premium from Robert Smith', 'time': '1 day ago', 'icon': Icons.payment, 'color': Colors.purple},
                {'title': 'Claim Processed', 'subtitle': 'Auto claim - #CLM-45892', 'time': '2 days ago', 'icon': Icons.check_circle, 'color': Colors.orange},
                {'title': 'Policy Renewal', 'subtitle': 'Home Insurance - Alice Brown', 'time': '3 days ago', 'icon': Icons.refresh, 'color': Colors.teal},
              ];

              final activity = activities[index];

              return AnimatedContainer(
                duration: Duration(milliseconds: 300 + (index * 100)),
                curve: Curves.easeInOut,
                child: Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: activity['color'] as Color,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        activity['icon'] as IconData,
                        color: Colors.white,
                        size: 20,
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            activity['title'] as String,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 16,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            activity['subtitle'] as String,
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Text(
                      activity['time'] as String,
                      style: TextStyle(
                        color: Colors.grey[500],
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              );
            },
          ),
        ],
      ),
    );
  }

  Widget buildStatsRow() {
    return const Row(
      mainAxisAlignment: MainAxisAlignment.spaceAround,
      children: [
        StatItem(value: '4400', label: 'Total Visit'),
        StatItem(value: '1030', label: 'Total Invite Customer'),
        StatItem(value: '251', label: 'Total Deal Customer'),
      ],
    );
  }

  // A simplified bar chart based on the design
  Widget buildBarChart() {
    return SizedBox(
      height: 160,
      child: BarChart(
        BarChartData(
          alignment: BarChartAlignment.spaceAround,
          maxY: 4000,
          titlesData: FlTitlesData(
            leftTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
            rightTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
            topTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
            bottomTitles: AxisTitles(
              sideTitles: SideTitles(
                showTitles: true,
                getTitlesWidget: (value, meta) {
                  const style = TextStyle(color: Colors.grey, fontSize: 12);
                  String text;
                  switch (value.toInt()) {
                    case 0: text = 'Jan'; break;
                    case 1: text = 'Feb'; break;
                    case 2: text = 'Mar'; break;
                    case 3: text = 'Apr'; break;
                    case 4: text = 'May'; break;
                    default: text = ''; break;
                  }
                  return Text(text, style: style);
                },
              ),
            ),
          ),
          borderData: FlBorderData(show: false),
          gridData: const FlGridData(show: false),
          barGroups: [
            makeBarGroup(0, 2500, 1200),
            makeBarGroup(1, 3100, 900),
            makeBarGroup(2, 2800, 1500),
            makeBarGroup(3, 3500, 1100),
            makeBarGroup(4, 2200, 1800),
          ],
        ),
      ),
    );
  }

  BarChartGroupData makeBarGroup(int x, double y1, double y2) {
    const barColor1 = Color(0xFF3B82F6);
    const barColor2 = Color(0xFFF97316);
    const width = 12.0;
    return BarChartGroupData(
      x: x,
      barRods: [
        BarChartRodData(toY: y1, color: barColor1, width: width, borderRadius: BorderRadius.circular(4)),
        BarChartRodData(toY: y2, color: barColor2, width: width, borderRadius: BorderRadius.circular(4)),
      ],
    );
  }
}

// Widget for the main section headers (e.g., "Income", "Trend")
class SectionHeader extends StatelessWidget {
  final String title;
  final VoidCallback? onViewAll;

  const SectionHeader({super.key, required this.title, this.onViewAll});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Row(
          children: [
            Text(
              title,
              style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(width: 8),
            Icon(Icons.info_outline, color: Colors.grey[400], size: 20),
          ],
        ),
        if (onViewAll != null)
          TextButton(
            onPressed: onViewAll,
            child: Text(
              'View All',
              style: TextStyle(
                color: Theme.of(context).primaryColor,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
      ],
    );
  }
}

// A reusable card for displaying income with a donut chart
class IncomeChartCard extends StatelessWidget {
  final String title;
  final String totalAmount;
  final String directTitle;
  final String directAmount;
  final String indirectTitle;
  final String indirectAmount;
  final double directValue;
  final double indirectValue;

  const IncomeChartCard({
    super.key,
    required this.title,
    required this.totalAmount,
    required this.directTitle,
    required this.directAmount,
    required this.indirectTitle,
    required this.indirectAmount,
    required this.directValue,
    required this.indirectValue,
  });

  @override
  Widget build(BuildContext context) {
    const directColor = Color(0xFF3B82F6);
    const indirectColor = Color(0xFFF97316);

    return Column(
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(title, style: TextStyle(color: Colors.grey[600])),
            Text(totalAmount, style: const TextStyle(fontWeight: FontWeight.bold)),
          ],
        ),
        const SizedBox(height: 12),
        Container(
          padding: const EdgeInsets.symmetric(vertical: 16.0, horizontal: 8.0),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(8),
            border: Border.all(color: Colors.grey[200]!),
          ),
          child: Column(
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceAround,
                children: [
                  Expanded(
                    child: Text(
                      '$directTitle\n$directAmount',
                      textAlign: TextAlign.center,
                      style: const TextStyle(fontSize: 12, height: 1.5),
                    ),
                  ),
                  SizedBox(
                    height: 80,
                    width: 80,
                    child: PieChart(
                      PieChartData(
                        sections: [
                          PieChartSectionData(
                              value: directValue, color: directColor, radius: 15, showTitle: false),
                          PieChartSectionData(
                              value: indirectValue, color: indirectColor, radius: 15, showTitle: false),
                        ],
                        centerSpaceRadius: 25,
                        sectionsSpace: 2,
                      ),
                    ),
                  ),
                  Expanded(
                    child: Text(
                      '$indirectTitle\n$indirectAmount',
                      textAlign: TextAlign.center,
                      style: const TextStyle(fontSize: 12, height: 1.5),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    LegendItem(color: directColor, text: directTitle),
                    const SizedBox(width: 24),
                    LegendItem(color: indirectColor, text: indirectTitle),
                  ],
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }
}

// Widget for the legend items below the chart
class LegendItem extends StatelessWidget {
  final Color color;
  final String text;

  const LegendItem({super.key, required this.color, required this.text});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(width: 10, height: 10, color: color),
        const SizedBox(width: 8),
        Text(text, style: TextStyle(fontSize: 12, color: Colors.grey[700])),
      ],
    );
  }
}

// Widget for the stat items (Total Visit, etc.)
class StatItem extends StatelessWidget {
  final String value;
  final String label;

  const StatItem({super.key, required this.value, required this.label});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Text(
          value,
          style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 4),
        Text(
          label,
          style: TextStyle(fontSize: 12, color: Colors.grey[600]),
        ),
      ],
    );
  }
}

// All Income Screen
class AllIncomeScreen extends StatelessWidget {
  const AllIncomeScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Income Details'),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Income Summary Cards
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: buildIncomeSummary(),
            ),
            const SizedBox(height: 12),
            // Income Chart
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: buildIncomeChart(),
            ),
            const SizedBox(height: 12),
            // Income Breakdown
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: buildIncomeBreakdown(),
            ),
            const SizedBox(height: 12),
            // Monthly Comparison
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: buildMonthlyComparison(),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildIncomeSummary() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Income Summary',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceAround,
              children: [
                buildSummaryCard('Total Income', '\$100,030,450', Colors.blue),
                buildSummaryCard('Direct Income', '\$100,000,000', Colors.green),
                buildSummaryCard('Indirect Income', '\$30,450', Colors.orange),
              ],
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              buildSummaryCard('This Month', '\$8,350,000', Colors.purple),
              buildSummaryCard('Last Month', '\$7,920,000', Colors.teal),
              buildSummaryCard('Growth', '+5.4%', Colors.red),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildSummaryCard(String title, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            title,
            style: TextStyle(
              fontSize: 12,
              color: Colors.grey[600],
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget buildIncomeChart() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Income Trend',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: LineChart(
              LineChartData(
                gridData: FlGridData(
                  show: true,
                  drawVerticalLine: false,
                  horizontalInterval: 1000000,
                  getDrawingHorizontalLine: (value) {
                    return FlLine(
                      strokeWidth: 1,
                    );
                  },
                ),
                titlesData: FlTitlesData(
                  show: true,
                  rightTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  topTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  bottomTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 30,
                      interval: 1,
                      getTitlesWidget: (value, meta) {
                        const style = TextStyle(
                          color: Colors.grey,
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                        );
                        String text;
                        switch (value.toInt()) {
                          case 0: text = 'Jan'; break;
                          case 1: text = 'Feb'; break;
                          case 2: text = 'Mar'; break;
                          case 3: text = 'Apr'; break;
                          case 4: text = 'May'; break;
                          case 5: text = 'Jun'; break;
                          default: text = ''; break;
                        }
                        return Text(text, style: style);
                      },
                    ),
                  ),
                  leftTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 40,
                      interval: 1000000,
                      getTitlesWidget: (value, meta) {
                        return Text(
                          '\$${(value / 1000000).toInt()}M',
                          style: TextStyle(
                            color: Colors.grey[600],
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                          ),
                        );
                      },
                    ),
                  ),
                ),
                borderData: FlBorderData(
                  show: true,
                  border: Border.all(color: Colors.grey[200]!),
                ),
                minX: 0,
                maxX: 5,
                minY: 0,
                maxY: 10000000,
                lineBarsData: [
                  LineChartBarData(
                    spots: const [
                      FlSpot(0, 7000000),
                      FlSpot(1, 7500000),
                      FlSpot(2, 8200000),
                      FlSpot(3, 7900000),
                      FlSpot(4, 8350000),
                      FlSpot(5, 8500000),
                    ],
                    isCurved: true,
                    color: Colors.blue,
                    barWidth: 3,
                    isStrokeCapRound: true,
                    dotData: const FlDotData(show: false),
                    belowBarData: BarAreaData(
                      show: true,
                      color: Colors.blue.withValues(alpha: 0.1),
                    ),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              LegendItem(color: Colors.blue, text: 'Total Income'),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildIncomeBreakdown() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Income Breakdown',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: PieChart(
              PieChartData(
                sections: [
                  PieChartSectionData(
                    value: 75,
                    title: 'Life Insurance',
                    titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white),
                    color: Colors.blue,
                    radius: 80,
                  ),
                  PieChartSectionData(
                    value: 15,
                    title: 'Auto Insurance',
                    titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white),
                    color: Colors.green,
                    radius: 80,
                  ),
                  PieChartSectionData(
                    value: 7,
                    title: 'Home Insurance',
                    titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white),
                    color: Colors.orange,
                    radius: 80,
                  ),
                  PieChartSectionData(
                    value: 3,
                    title: 'Health Insurance',
                    titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white),
                    color: Colors.purple,
                    radius: 80,
                  ),
                ],
                centerSpaceRadius: 40,
                sectionsSpace: 2,
              ),
            ),
          ),
          const SizedBox(height: 16),
          Wrap(
            alignment: WrapAlignment.center,
            spacing: 16,
            runSpacing: 8,
            children: [
              LegendItem(color: Colors.blue, text: 'Life Insurance (75%)'),
              LegendItem(color: Colors.green, text: 'Auto Insurance (15%)'),
              LegendItem(color: Colors.orange, text: 'Home Insurance (7%)'),
              LegendItem(color: Colors.purple, text: 'Health Insurance (3%)'),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildMonthlyComparison() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Monthly Comparison',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: BarChart(
              BarChartData(
                alignment: BarChartAlignment.spaceAround,
                maxY: 10000000,
                titlesData: FlTitlesData(
                  leftTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  rightTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  topTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  bottomTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      getTitlesWidget: (value, meta) {
                        const style = TextStyle(color: Colors.grey, fontSize: 12);
                        String text;
                        switch (value.toInt()) {
                          case 0: text = 'Jan'; break;
                          case 1: text = 'Feb'; break;
                          case 2: text = 'Mar'; break;
                          case 3: text = 'Apr'; break;
                          case 4: text = 'May'; break;
                          case 5: text = 'Jun'; break;
                          default: text = ''; break;
                        }
                        return Text(text, style: style);
                      },
                    ),
                  ),
                ),
                borderData: FlBorderData(show: false),
                gridData: const FlGridData(show: false),
                barGroups: [
                  makeIncomeBarGroup(0, 7000000, 6500000),
                  makeIncomeBarGroup(1, 7500000, 7200000),
                  makeIncomeBarGroup(2, 8200000, 7800000),
                  makeIncomeBarGroup(3, 7900000, 8100000),
                  makeIncomeBarGroup(4, 8350000, 8000000),
                  makeIncomeBarGroup(5, 8500000, 8200000),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              LegendItem(color: Colors.blue, text: 'Current Year'),
              const SizedBox(width: 24),
              LegendItem(color: Colors.green, text: 'Previous Year'),
            ],
          ),
        ],
      ),
    );
  }

  BarChartGroupData makeIncomeBarGroup(int x, double y1, double y2) {
    const barColor1 = Color(0xFF3B82F6);
    const barColor2 = Color(0xFF10B981);
    const width = 16.0;
    return BarChartGroupData(
      x: x,
      barRods: [
        BarChartRodData(toY: y1, color: barColor1, width: width, borderRadius: BorderRadius.circular(4)),
        BarChartRodData(toY: y2, color: barColor2, width: width, borderRadius: BorderRadius.circular(4)),
      ],
    );
  }
}

// All Performance Screen
// All Performance Screen
class AllPerformanceScreen extends StatelessWidget {
  const AllPerformanceScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Performance Details'),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Performance Summary
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: buildPerformanceSummary(),
            ),
            const SizedBox(height: 24),
            // Performance Chart
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: buildPerformanceChart(),
            ),
            const SizedBox(height: 24),
            // Key Metrics
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: buildKeyMetrics(),
            ),
            const SizedBox(height: 24),
            // Team Comparison
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: buildTeamComparison(),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildPerformanceSummary() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Performance Summary',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              buildSummaryCard('Total Visits', '4,400', Colors.blue),
              buildSummaryCard('Invite Customers', '1,030', Colors.green),
              buildSummaryCard('Deal Customers', '251', Colors.orange),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              buildSummaryCard('Conversion Rate', '24.4%', Colors.purple),
              buildSummaryCard('Avg. Deal Value', '\$3,980', Colors.teal),
              buildSummaryCard('Performance Score', '87/100', Colors.red),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildSummaryCard(String title, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            title,
            style: TextStyle(
              fontSize: 12,
              color: Colors.grey[600],
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget buildPerformanceChart() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Performance Trend',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: LineChart(
              LineChartData(
                gridData: FlGridData(
                  show: true,
                  drawVerticalLine: false,
                  horizontalInterval: 1000,
                  getDrawingHorizontalLine: (value) {
                    return FlLine(
                      strokeWidth: 1,
                    );
                  },
                ),
                titlesData: FlTitlesData(
                  show: true,
                  rightTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  topTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  bottomTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 30,
                      interval: 1,
                      getTitlesWidget: (value, meta) {
                        const style = TextStyle(
                          color: Colors.grey,
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                        );
                        String text;
                        switch (value.toInt()) {
                          case 0: text = 'Jan'; break;
                          case 1: text = 'Feb'; break;
                          case 2: text = 'Mar'; break;
                          case 3: text = 'Apr'; break;
                          case 4: text = 'May'; break;
                          case 5: text = 'Jun'; break;
                          default: text = ''; break;
                        }
                        return Text(text, style: style);
                      },
                    ),
                  ),
                  leftTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 40,
                      interval: 1000,
                      getTitlesWidget: (value, meta) {
                        return Text(
                          value.toInt().toString(),
                          style: TextStyle(
                            color: Colors.grey[600],
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                          ),
                        );
                      },
                    ),
                  ),
                ),
                borderData: FlBorderData(
                  show: true,
                  border: Border.all(color: Colors.grey[200]!),
                ),
                minX: 0,
                maxX: 5,
                minY: 0,
                maxY: 5000,
                lineBarsData: [
                  LineChartBarData(
                    spots: const [
                      FlSpot(0, 2500),
                      FlSpot(1, 3100),
                      FlSpot(2, 2800),
                      FlSpot(3, 3500),
                      FlSpot(4, 2200),
                      FlSpot(5, 4400),
                    ],
                    isCurved: true,
                    color: Colors.blue,
                    barWidth: 3,
                    isStrokeCapRound: true,
                    dotData: const FlDotData(show: false),
                    belowBarData: BarAreaData(
                      show: true,
                      color: Colors.blue.withValues(alpha: 0.1),
                    ),
                  ),
                  LineChartBarData(
                    spots: const [
                      FlSpot(0, 1200),
                      FlSpot(1, 900),
                      FlSpot(2, 1500),
                      FlSpot(3, 1100),
                      FlSpot(4, 1800),
                      FlSpot(5, 1030),
                    ],
                    isCurved: true,
                    color: Colors.green,
                    barWidth: 3,
                    isStrokeCapRound: true,
                    dotData: const FlDotData(show: false),
                    belowBarData: BarAreaData(
                      show: true,
                      color: Colors.green.withValues(alpha: 0.1),
                    ),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              LegendItem(color: Colors.blue, text: 'Total Visits'),
              const SizedBox(width: 24),
              LegendItem(color: Colors.green, text: 'Invite Customers'),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildKeyMetrics() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Key Metrics',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: 5,
            separatorBuilder: (context, index) => const Divider(height: 20),
            itemBuilder: (context, index) {
              final metrics = [
                {'title': 'Customer Acquisition Cost', 'value': '\$120', 'change': '-5.2%', 'isPositive': false},
                {'title': 'Customer Lifetime Value', 'value': '\$4,850', 'change': '+12.3%', 'isPositive': true},
                {'title': 'Deal Closure Rate', 'value': '24.4%', 'change': '+3.1%', 'isPositive': true},
                {'title': 'Average Deal Size', 'value': '\$3,980', 'change': '+7.8%', 'isPositive': true},
                {'title': 'Sales Cycle Length', 'value': '18 days', 'change': '-2 days', 'isPositive': true},
              ];

              final metric = metrics[index];

              return Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: Text(
                      metric['title'] as String,
                      style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                  Text(
                    metric['value'] as String,
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                    decoration: BoxDecoration(
                      color: (metric['isPositive'] as bool ? Colors.green : Colors.red).withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Text(
                      metric['change'] as String,
                      style: TextStyle(
                        color: (metric['isPositive'] as bool ? Colors.green : Colors.red),
                        fontSize: 12,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ],
              );
            },
          ),
        ],
      ),
    );
  }

  Widget buildTeamComparison() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Team Comparison',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: BarChart(
              BarChartData(
                alignment: BarChartAlignment.spaceAround,
                maxY: 100,
                titlesData: FlTitlesData(
                  leftTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  rightTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  topTitles: const AxisTitles(sideTitles: SideTitles(showTitles: false)),
                  bottomTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      getTitlesWidget: (value, meta) {
                        const style = TextStyle(color: Colors.grey, fontSize: 12);
                        String text;
                        switch (value.toInt()) {
                          case 0: text = 'You'; break;
                          case 1: text = 'Team A'; break;
                          case 2: text = 'Team B'; break;
                          case 3: text = 'Team C'; break;
                          case 4: text = 'Team D'; break;
                          default: text = ''; break; // Fixed: Added default case
                        }
                        return Text(text, style: style);
                      },
                    ),
                  ),
                ),
                borderData: FlBorderData(show: false),
                gridData: const FlGridData(show: false),
                barGroups: [
                  makeTeamBarGroup(0, 87, Colors.blue),
                  makeTeamBarGroup(1, 72, Colors.green),
                  makeTeamBarGroup(2, 65, Colors.orange),
                  makeTeamBarGroup(3, 78, Colors.purple),
                  makeTeamBarGroup(4, 82, Colors.teal),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          const Text(
            'Performance Score (out of 100)',
            style: TextStyle(
              fontSize: 12,
              color: Colors.grey,
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  BarChartGroupData makeTeamBarGroup(int x, double y, Color color) {
    const width = 24.0;
    return BarChartGroupData(
      x: x,
      barRods: [
        BarChartRodData(toY: y, color: color, width: width, borderRadius: BorderRadius.circular(4)),
      ],
    );
  }
}
// Profile Screen
class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Profile'),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.edit),
            onPressed: () {},
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Profile Header
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: buildProfileHeader(context),
            ),
            const SizedBox(height: 24),
            // Stats Overview
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: buildProfileStats(),
            ),
            const SizedBox(height: 24),
            // Achievements
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: buildAchievementsSection(),
            ),
            const SizedBox(height: 24),
            // Performance Chart
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: buildPerformanceChart(),
            ),
            const SizedBox(height: 24),
            // Recent Activity
            AnimatedContainer(
              duration: const Duration(milliseconds: 1300),
              curve: Curves.easeInOut,
              child: buildRecentActivitySection(),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildProfileHeader(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        children: [
          Row(
            children: [
              Hero(
                tag: 'profileImage',
                child: Container(
                  width: 80,
                  height: 80,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 2),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.grey.withValues(alpha: 0.2),
                        blurRadius: 8,
                        offset: const Offset(0, 2),
                      )
                    ],
                  ),
                  child: ClipRRect(
                    borderRadius: BorderRadius.circular(40),
                    child: Image.network(
                      'https://randomuser.me/api/portraits/men/11.jpg',
                      fit: BoxFit.cover,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Michael Anderson',
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'Senior Insurance Agent',
                      style: TextStyle(
                        color: Colors.grey[600],
                        fontSize: 14,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: Colors.green.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Text(
                            'Top Performer',
                            style: TextStyle(
                              color: Colors.green,
                              fontSize: 12,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                        const SizedBox(width: 8),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: Colors.blue.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Text(
                            '5 Years Experience',
                            style: TextStyle(
                              color: Colors.blue,
                              fontSize: 12,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          const Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              Column(
                children: [
                  Text(
                    '4.8',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Text(
                    'Rating',
                    style: TextStyle(
                      color: Colors.grey,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
              Column(
                children: [
                  Text(
                    '248',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Text(
                    'Clients',
                    style: TextStyle(
                      color: Colors.grey,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
              Column(
                children: [
                  Text(
                    '98%',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  Text(
                    'Satisfaction',
                    style: TextStyle(
                      color: Colors.grey,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildProfileStats() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Performance Overview',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              buildStatCard('Policies Sold', '142', Colors.blue),
              buildStatCard('Revenue', '\$1.2M', Colors.green),
              buildStatCard('New Clients', '38', Colors.purple),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              buildStatCard('Retention Rate', '92%', Colors.orange),
              buildStatCard('Claims Processed', '67', Colors.teal),
              buildStatCard('Avg. Response', '2.4h', Colors.red),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildStatCard(String title, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            title,
            style: TextStyle(
              fontSize: 12,
              color: Colors.grey[600],
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget buildAchievementsSection() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Achievements',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 3,
              crossAxisSpacing: 12,
              mainAxisSpacing: 12,
            ),
            itemCount: 6,
            itemBuilder: (context, index) {
              final achievements = [
                {'title': 'Top Seller', 'icon': Icons.emoji_events, 'color': Colors.amber},
                {'title': '100 Clients', 'icon': Icons.people, 'color': Colors.blue},
                {'title': '5 Years', 'icon': Icons.work, 'color': Colors.purple},
                {'title': 'Expert', 'icon': Icons.star, 'color': Colors.orange},
                {'title': 'Fast Response', 'icon': Icons.speed, 'color': Colors.green},
                {'title': 'High Rating', 'icon': Icons.thumb_up, 'color': Colors.red},
              ];

              final achievement = achievements[index];

              return AnimatedContainer(
                duration: Duration(milliseconds: 300 + (index * 100)),
                curve: Curves.easeInOut,
                child: Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: Colors.grey[100],
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(
                        achievement['icon'] as IconData,
                        color: achievement['color'] as Color,
                        size: 24,
                      ),
                      const SizedBox(height: 8),
                      Text(
                        achievement['title'] as String,
                        style: TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.bold,
                          color: Colors.grey[700],
                        ),
                        textAlign: TextAlign.center,
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
        ],
      ),
    );
  }

  Widget buildPerformanceChart() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Monthly Performance',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 200,
            child: LineChart(
              LineChartData(
                gridData: FlGridData(
                  show: true,
                  drawVerticalLine: false,
                  horizontalInterval: 20,
                  getDrawingHorizontalLine: (value) {
                    return FlLine(
                      strokeWidth: 1,
                    );
                  },
                ),
                titlesData: FlTitlesData(
                  show: true,
                  rightTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  topTitles: const AxisTitles(
                    sideTitles: SideTitles(showTitles: false),
                  ),
                  bottomTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 30,
                      interval: 1,
                      getTitlesWidget: (value, meta) {
                        const style = TextStyle(
                          color: Colors.grey,
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                        );
                        String text;
                        switch (value.toInt()) {
                          case 0: text = 'Jan'; break;
                          case 1: text = 'Feb'; break;
                          case 2: text = 'Mar'; break;
                          case 3: text = 'Apr'; break;
                          case 4: text = 'May'; break;
                          case 5: text = 'Jun'; break;
                          default: text = ''; break;
                        }
                        return Text(text, style: style);
                      },
                    ),
                  ),
                  leftTitles: AxisTitles(
                    sideTitles: SideTitles(
                      showTitles: true,
                      reservedSize: 40,
                      interval: 20,
                      getTitlesWidget: (value, meta) {
                        return Text(
                          value.toInt().toString(),
                          style: TextStyle(
                            color: Colors.grey[600],
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                          ),
                        );
                      },
                    ),
                  ),
                ),
                borderData: FlBorderData(
                  show: true,
                  border: Border.all(color: Colors.grey[200]!),
                ),
                minX: 0,
                maxX: 5,
                minY: 0,
                maxY: 100,
                lineBarsData: [
                  LineChartBarData(
                    spots: const [
                      FlSpot(0, 30),
                      FlSpot(1, 45),
                      FlSpot(2, 60),
                      FlSpot(3, 55),
                      FlSpot(4, 70),
                      FlSpot(5, 85),
                    ],
                    isCurved: true,
                    color: Colors.blue,
                    barWidth: 3,
                    isStrokeCapRound: true,
                    dotData: const FlDotData(show: false),
                    belowBarData: BarAreaData(
                      show: true,
                      color: Colors.blue.withValues(alpha: 0.1),
                    ),
                  ),
                  LineChartBarData(
                    spots: const [
                      FlSpot(0, 20),
                      FlSpot(1, 35),
                      FlSpot(2, 40),
                      FlSpot(3, 65),
                      FlSpot(4, 60),
                      FlSpot(5, 75),
                    ],
                    isCurved: true,
                    color: Colors.green,
                    barWidth: 3,
                    isStrokeCapRound: true,
                    dotData: const FlDotData(show: false),
                    belowBarData: BarAreaData(
                      show: true,
                      color: Colors.green.withValues(alpha: 0.1),
                    ),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              LegendItem(color: Colors.blue, text: 'Policies Sold'),
              const SizedBox(width: 24),
              LegendItem(color: Colors.green, text: 'Revenue (in thousands)'),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildRecentActivitySection() {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withValues(alpha: 0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          )
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Recent Activity',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 16),
          ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: 4,
            separatorBuilder: (context, index) => const Divider(height: 20),
            itemBuilder: (context, index) {
              final activities = [
                {'title': 'Achieved Top Seller Badge', 'subtitle': 'For outstanding performance in Q2', 'time': 'Today', 'icon': Icons.emoji_events, 'color': Colors.amber},
                {'title': 'New Client Onboarded', 'subtitle': 'Robert Johnson - Auto Insurance', 'time': 'Yesterday', 'icon': Icons.person_add, 'color': Colors.green},
                {'title': 'Policy Renewed', 'subtitle': 'Sarah Williams - Home Insurance', 'time': '2 days ago', 'icon': Icons.refresh, 'color': Colors.blue},
                {'title': 'Claim Processed', 'subtitle': 'Michael Brown - Health Insurance', 'time': '3 days ago', 'icon': Icons.check_circle, 'color': Colors.purple},
              ];

              final activity = activities[index];

              return AnimatedContainer(
                duration: Duration(milliseconds: 300 + (index * 100)),
                curve: Curves.easeInOut,
                child: Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: activity['color'] as Color,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        activity['icon'] as IconData,
                        color: Colors.white,
                        size: 20,
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            activity['title'] as String,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 16,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            activity['subtitle'] as String,
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Text(
                      activity['time'] as String,
                      style: TextStyle(
                        color: Colors.grey[500],
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              );
            },
          ),
        ],
      ),
    );
  }
}

// Clients Screen
class ClientsScreen extends StatelessWidget {
  const ClientsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Clients'),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const AddClientScreen()),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          // Search and Filter Section
          Container(
            padding: const EdgeInsets.all(16.0),
            color: Colors.white,
            child: Column(
              children: [
                TextField(
                  decoration: InputDecoration(
                    hintText: 'Search clients...',
                    prefixIcon: const Icon(Icons.search),
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(8),
                      borderSide: BorderSide.none,
                    ),
                    filled: true,
                    fillColor: Colors.grey[100],
                    contentPadding: const EdgeInsets.symmetric(vertical: 0),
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
                        selectedColor: Colors.blue.withValues(alpha: 0.2),
                        checkmarkColor: Colors.blue,
                      ),
                      const SizedBox(width: 8),
                      FilterChip(
                        label: const Text('Active'),
                        selected: false,
                        onSelected: (value) {},
                        backgroundColor: Colors.grey[100],
                        selectedColor: Colors.blue.withValues(alpha: 0.2),
                        checkmarkColor: Colors.blue,
                      ),
                      const SizedBox(width: 8),
                      FilterChip(
                        label: const Text('New'),
                        selected: false,
                        onSelected: (value) {},
                        backgroundColor: Colors.grey[100],
                        selectedColor: Colors.blue.withValues(alpha: 0.2),
                        checkmarkColor: Colors.blue,
                      ),
                      const SizedBox(width: 8),
                      FilterChip(
                        label: const Text('Renewal Due'),
                        selected: false,
                        onSelected: (value) {},
                        backgroundColor: Colors.grey[100],
                        selectedColor: Colors.blue.withValues(alpha: 0.2),
                        checkmarkColor: Colors.blue,
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          // Clients List
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(16.0),
              itemCount: 10,
              itemBuilder: (context, index) {
                return AnimatedContainer(
                  duration: Duration(milliseconds: 300 + (index * 50)),
                  curve: Curves.easeInOut,
                  child: ClientCard(
                    index: index,
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => ClientDetailScreen(index: index)),
                      );
                    },
                  ),
                );
              },
            ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => const AddClientScreen()),
          );
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}

class ClientCard extends StatelessWidget {
  final int index;
  final VoidCallback onTap;

  const ClientCard({super.key, required this.index, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final clients = [
      {'name': 'John Smith', 'policy': 'Life Insurance', 'status': 'Active', 'premium': '\$250/month', 'renewal': '2023-12-15'},
      {'name': 'Sarah Johnson', 'policy': 'Auto Insurance', 'status': 'Active', 'premium': '\$180/month', 'renewal': '2023-11-20'},
      {'name': 'Michael Brown', 'policy': 'Home Insurance', 'status': 'Active', 'premium': '\$120/month', 'renewal': '2024-01-10'},
      {'name': 'Emily Davis', 'policy': 'Health Insurance', 'status': 'Active', 'premium': '\$320/month', 'renewal': '2023-12-05'},
      {'name': 'Robert Wilson', 'policy': 'Life Insurance', 'status': 'Renewal Due', 'premium': '\$200/month', 'renewal': '2023-10-30'},
      {'name': 'Jennifer Taylor', 'policy': 'Auto Insurance', 'status': 'Active', 'premium': '\$150/month', 'renewal': '2024-02-15'},
      {'name': 'David Martinez', 'policy': 'Home Insurance', 'status': 'Active', 'premium': '\$140/month', 'renewal': '2023-11-25'},
      {'name': 'Lisa Anderson', 'policy': 'Health Insurance', 'status': 'New', 'premium': '\$280/month', 'renewal': '2024-03-01'},
      {'name': 'James Thomas', 'policy': 'Life Insurance', 'status': 'Active', 'premium': '\$300/month', 'renewal': '2024-01-20'},
      {'name': 'Mary Jackson', 'policy': 'Auto Insurance', 'status': 'Renewal Due', 'premium': '\$170/month', 'renewal': '2023-10-25'},
    ];

    final client = clients[index];
    final statusColor = client['status'] == 'Active'
        ? Colors.green
        : client['status'] == 'New'
        ? Colors.blue
        : Colors.orange;

    return Card(
      color: Colors.white,
      margin: const EdgeInsets.only(bottom: 12),
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
      ),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(10.0),
          child: Row(
            children: [
              Container(
                width: 50,
                height: 50,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: Colors.grey[200],
                ),
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(25),
                  child: Image.network(
                    'https://randomuser.me/api/portraits/${index % 2 == 0 ? 'men' : 'women'}/${index + 1}.jpg',
                    fit: BoxFit.cover,
                  ),
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      client['name'] as String,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      client['policy'] as String,
                      style: TextStyle(
                        color: Colors.grey[600],
                        fontSize: 14,
                      ),
                    ),
                    const SizedBox(height: 8),
                    SingleChildScrollView(
                      scrollDirection: Axis.horizontal,
                      child: Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                            decoration: BoxDecoration(
                              color: statusColor.withValues(alpha: 0.1),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Text(
                              client['status'] as String,
                              style: TextStyle(
                                color: statusColor,
                                fontSize: 12,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                          const SizedBox(width: 8),
                          Text(
                            client['premium'] as String,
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
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text(
                    'Renewal',
                    style: TextStyle(
                      color: Colors.grey[500],
                      fontSize: 12,
                    ),
                  ),
                  Text(
                    client['renewal'] as String,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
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
}

// Client Detail Screen
class ClientDetailScreen extends StatelessWidget {
  final int index;

  const ClientDetailScreen({super.key, required this.index});

  @override
  Widget build(BuildContext context) {
    final clients = [
      {'name': 'John Smith', 'policy': 'Life Insurance', 'status': 'Active', 'premium': '\$250/month', 'renewal': '2023-12-15', 'phone': '(555) 123-4567', 'email': 'john.smith@example.com', 'address': '123 Main St, Anytown, USA', 'policyNumber': 'LIF-2023-0458', 'startDate': '2020-06-15', 'coverage': '\$500,000', 'beneficiary': 'Jane Smith'},
      {'name': 'Sarah Johnson', 'policy': 'Auto Insurance', 'status': 'Active', 'premium': '\$180/month', 'renewal': '2023-11-20', 'phone': '(555) 234-5678', 'email': 'sarah.johnson@example.com', 'address': '456 Oak Ave, Somewhere, USA', 'policyNumber': 'AUTO-2022-1123', 'startDate': '2022-01-10', 'coverage': 'Comprehensive', 'vehicle': '2020 Honda Civic'},
      {'name': 'Michael Brown', 'policy': 'Home Insurance', 'status': 'Active', 'premium': '\$120/month', 'renewal': '2024-01-10', 'phone': '(555) 345-6789', 'email': 'michael.brown@example.com', 'address': '789 Pine Rd, Nowhere, USA', 'policyNumber': 'HOME-2021-0876', 'startDate': '2021-03-22', 'coverage': '\$350,000', 'propertyType': 'Single Family'},
      {'name': 'Emily Davis', 'policy': 'Health Insurance', 'status': 'Active', 'premium': '\$320/month', 'renewal': '2023-12-05', 'phone': '(555) 456-7890', 'email': 'emily.davis@example.com', 'address': '321 Elm St, Anytown, USA', 'policyNumber': 'HLTH-2023-0345', 'startDate': '2023-01-15', 'coverage': 'Gold Plan', 'deductible': '\$1,000'},
      {'name': 'Robert Wilson', 'policy': 'Life Insurance', 'status': 'Renewal Due', 'premium': '\$200/month', 'renewal': '2023-10-30', 'phone': '(555) 567-8901', 'email': 'robert.wilson@example.com', 'address': '654 Maple Dr, Somewhere, USA', 'policyNumber': 'LIF-2020-0921', 'startDate': '2020-10-30', 'coverage': '\$300,000', 'beneficiary': 'Susan Wilson'},
      {'name': 'Jennifer Taylor', 'policy': 'Auto Insurance', 'status': 'Active', 'premium': '\$150/month', 'renewal': '2024-02-15', 'phone': '(555) 678-9012', 'email': 'jennifer.taylor@example.com', 'address': '987 Cedar Ln, Nowhere, USA', 'policyNumber': 'AUTO-2022-1456', 'startDate': '2022-02-15', 'coverage': 'Standard', 'vehicle': '2018 Toyota Camry'},
      {'name': 'David Martinez', 'policy': 'Home Insurance', 'status': 'Active', 'premium': '\$140/month', 'renewal': '2023-11-25', 'phone': '(555) 789-0123', 'email': 'david.martinez@example.com', 'address': '147 Birch Blvd, Anytown, USA', 'policyNumber': 'HOME-2021-0678', 'startDate': '2021-11-25', 'coverage': '\$275,000', 'propertyType': 'Condo'},
      {'name': 'Lisa Anderson', 'policy': 'Health Insurance', 'status': 'New', 'premium': '\$280/month', 'renewal': '2024-03-01', 'phone': '(555) 890-1234', 'email': 'lisa.anderson@example.com', 'address': '258 Spruce Way, Somewhere, USA', 'policyNumber': 'HLTH-2023-0789', 'startDate': '2023-09-01', 'coverage': 'Silver Plan', 'deductible': '\$2,000'},
      {'name': 'James Thomas', 'policy': 'Life Insurance', 'status': 'Active', 'premium': '\$300/month', 'renewal': '2024-01-20', 'phone': '(555) 901-2345', 'email': 'james.thomas@example.com', 'address': '369 Willow Ct, Nowhere, USA', 'policyNumber': 'LIF-2019-0123', 'startDate': '2019-07-20', 'coverage': '\$750,000', 'beneficiary': 'Mary Thomas'},
      {'name': 'Mary Jackson', 'policy': 'Auto Insurance', 'status': 'Renewal Due', 'premium': '\$170/month', 'renewal': '2023-10-25', 'phone': '(555) 012-3456', 'email': 'mary.jackson@example.com', 'address': '741 Ash Pl, Anytown, USA', 'policyNumber': 'AUTO-2020-0567', 'startDate': '2020-10-25', 'coverage': 'Premium', 'vehicle': '2022 Ford Explorer'},
    ];

    final client = clients[index];
    final statusColor = client['status'] == 'Active'
        ? Colors.green
        : client['status'] == 'New'
        ? Colors.blue
        : Colors.orange;

    return Scaffold(
      appBar: AppBar(
        title: Text(client['name'] as String),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.edit),
            onPressed: () {},
          ),
          IconButton(
            icon: const Icon(Icons.more_vert),
            onPressed: () {},
          ),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Client Header
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(20.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Row(
                  children: [
                    Hero(
                      tag: 'clientImage$index',
                      child: Container(
                        width: 80,
                        height: 80,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          border: Border.all(color: Colors.white, width: 2),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.grey.withValues(alpha: 0.2),
                              blurRadius: 8,
                              offset: const Offset(0, 2),
                            )
                          ],
                        ),
                        child: ClipRRect(
                          borderRadius: BorderRadius.circular(40),
                          child: Image.network(
                            'https://randomuser.me/api/portraits/${index % 2 == 0 ? 'men' : 'women'}/${index + 1}.jpg',
                            fit: BoxFit.cover,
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
                            client['name'] as String,
                            style: const TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            client['policy'] as String,
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                          const SizedBox(height: 8),
                          Row(
                            children: [
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                                decoration: BoxDecoration(
                                  color: statusColor.withValues(alpha: 0.1),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Text(
                                  client['status'] as String,
                                  style: TextStyle(
                                    color: statusColor,
                                    fontSize: 12,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ),
                              const SizedBox(width: 8),
                              Text(
                                client['premium'] as String,
                                style: TextStyle(
                                  color: Colors.grey[600],
                                  fontSize: 12,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 11),
            // Contact Information
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Contact Information',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    buildInfoRow(Icons.phone, client['phone'] as String),
                    const SizedBox(height: 12),
                    buildInfoRow(Icons.email, client['email'] as String),
                    const SizedBox(height: 12),
                    buildInfoRow(Icons.location_on, client['address'] as String),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            // Policy Details
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Policy Details',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    buildInfoRow(Icons.confirmation_number, 'Policy Number: ${client['policyNumber']}'),
                    const SizedBox(height: 12),
                    buildInfoRow(Icons.calendar_today, 'Start Date: ${client['startDate']}'),
                    const SizedBox(height: 12),
                    buildInfoRow(Icons.event, 'Renewal Date: ${client['renewal']}'),
                    const SizedBox(height: 12),
                    buildInfoRow(Icons.security, 'Coverage: ${client['coverage']}'),
                    if (client['beneficiary'] != null) ...[
                      const SizedBox(height: 12),
                      buildInfoRow(Icons.person, 'Beneficiary: ${client['beneficiary']}'),
                    ],
                    if (client['vehicle'] != null) ...[
                      const SizedBox(height: 12),
                      buildInfoRow(Icons.directions_car, 'Vehicle: ${client['vehicle']}'),
                    ],
                    if (client['propertyType'] != null) ...[
                      const SizedBox(height: 12),
                      buildInfoRow(Icons.home, 'Property Type: ${client['propertyType']}'),
                    ],
                    if (client['deductible'] != null) ...[
                      const SizedBox(height: 12),
                      buildInfoRow(Icons.money, 'Deductible: ${client['deductible']}'),
                    ],
                  ],
                ),
              ),
            ),
            const SizedBox(height: 11),
            // Action Buttons
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
              curve: Curves.easeInOut,
              child: Row(
                children: [
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {},
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.blue,
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Contact Client'),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {},
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.white,
                        foregroundColor: Colors.blue,
                        side: const BorderSide(color: Colors.blue),
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Send Reminder'),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 11),
            // Recent Activities
            AnimatedContainer(
              duration: const Duration(milliseconds: 1300),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Recent Activities',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    ListView.separated(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: 4,
                      separatorBuilder: (context, index) => const Divider(height: 20),
                      itemBuilder: (context, index) {
                        final activities = [
                          {'title': 'Policy Renewal Reminder Sent', 'subtitle': 'Via email and SMS', 'time': 'Today', 'icon': Icons.notifications, 'color': Colors.blue},
                          {'title': 'Client Meeting', 'subtitle': 'Discussed policy upgrade options', 'time': '3 days ago', 'icon': Icons.people, 'color': Colors.green},
                          {'title': 'Payment Received', 'subtitle': 'Monthly premium payment', 'time': '1 week ago', 'icon': Icons.payment, 'color': Colors.purple},
                          {'title': 'Claim Processed', 'subtitle': 'Auto claim - #CLM-45892', 'time': '2 weeks ago', 'icon': Icons.check_circle, 'color': Colors.orange},
                        ];

                        final activity = activities[index];

                        return AnimatedContainer(
                          duration: Duration(milliseconds: 300 + (index * 100)),
                          curve: Curves.easeInOut,
                          child: Row(
                            children: [
                              Container(
                                padding: const EdgeInsets.all(8),
                                decoration: BoxDecoration(
                                  color: activity['color'] as Color,
                                  shape: BoxShape.circle,
                                ),
                                child: Icon(
                                  activity['icon'] as IconData,
                                  color: Colors.white,
                                  size: 20,
                                ),
                              ),
                              const SizedBox(width: 16),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      activity['title'] as String,
                                      style: const TextStyle(
                                        fontWeight: FontWeight.bold,
                                        fontSize: 16,
                                      ),
                                    ),
                                    const SizedBox(height: 4),
                                    Text(
                                      activity['subtitle'] as String,
                                      style: TextStyle(
                                        color: Colors.grey[600],
                                        fontSize: 14,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              Text(
                                activity['time'] as String,
                                style: TextStyle(
                                  color: Colors.grey[500],
                                  fontSize: 12,
                                ),
                              ),
                            ],
                          ),
                        );
                      },
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildInfoRow(IconData icon, String text) {
    return Row(
      children: [
        Icon(
          icon,
          color: Colors.grey[600],
          size: 20,
        ),
        const SizedBox(width: 12),
        Expanded(
          child: Text(
            text,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey[800],
            ),
          ),
        ),
      ],
    );
  }
}

// Add Client Screen
class AddClientScreen extends StatelessWidget {
  const AddClientScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Add New Client'),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // Personal Information Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 500),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Personal Information',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Full Name',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.person),
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Email Address',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.email),
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Phone Number',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.phone),
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Address',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.location_on),
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            // Policy Information Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 700),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Policy Information',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      decoration: const InputDecoration(
                        labelText: 'Policy Type',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.policy),
                      ),
                      items: const [
                        DropdownMenuItem(value: 'life', child: Text('Life Insurance')),
                        DropdownMenuItem(value: 'auto', child: Text('Auto Insurance')),
                        DropdownMenuItem(value: 'home', child: Text('Home Insurance')),
                        DropdownMenuItem(value: 'health', child: Text('Health Insurance')),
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
                        labelText: 'Premium Amount',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.payments),
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Policy Start Date',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.calendar_today),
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
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            // Additional Information Section
            AnimatedContainer(
              duration: const Duration(milliseconds: 900),
              curve: Curves.easeInOut,
              child: Container(
                padding: const EdgeInsets.all(16.0),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.grey.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    )
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Additional Information',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      decoration: const InputDecoration(
                        labelText: 'Notes',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.note),
                      ),
                      maxLines: 3,
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: CheckboxListTile(
                            title: const Text('Send Welcome Email'),
                            value: true,
                            onChanged: (value) {},
                          ),
                        ),
                        Expanded(
                          child: CheckboxListTile(
                            title: const Text('Send SMS Notification'),
                            value: false,
                            onChanged: (value) {},
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            // Action Buttons
            AnimatedContainer(
              duration: const Duration(milliseconds: 1100),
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
                      child: const Text('Cancel'),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.pop(context);
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(
                            content: Text('Client added successfully'),
                            backgroundColor: Colors.green,
                          ),
                        );
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.blue,
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                        ),
                      ),
                      child: const Text('Add Client'),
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

// Notification Screen
class NotificationScreen extends StatelessWidget {
  const NotificationScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifications'),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.done_all),
            onPressed: () {},
          ),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16.0),
        itemCount: 10,
        itemBuilder: (context, index) {
          return AnimatedContainer(
            duration: Duration(milliseconds: 300 + (index * 50)),
            curve: Curves.easeInOut,
            child: NotificationCard(index: index),
          );
        },
      ),
    );
  }
}

class NotificationCard extends StatelessWidget {
  final int index;

  const NotificationCard({super.key, required this.index});

  @override
  Widget build(BuildContext context) {
    final notifications = [
      {'title': 'Policy Renewal Reminder', 'subtitle': 'John Smith\'s life insurance policy is due for renewal in 7 days', 'time': '2 hours ago', 'icon': Icons.refresh, 'color': Colors.orange, 'read': false},
      {'title': 'New Message', 'subtitle': 'You have a new message from Sarah Johnson', 'time': '5 hours ago', 'icon': Icons.message, 'color': Colors.blue, 'read': false},
      {'title': 'Payment Received', 'subtitle': 'Monthly premium payment received from Michael Brown', 'time': '1 day ago', 'icon': Icons.payment, 'color': Colors.green, 'read': true},
      {'title': 'Appointment Scheduled', 'subtitle': 'Client meeting with Emily Davis scheduled for tomorrow at 10:00 AM', 'time': '1 day ago', 'icon': Icons.calendar_today, 'color': Colors.purple, 'read': true},
      {'title': 'Claim Update', 'subtitle': 'Auto claim #CLM-45892 has been processed successfully', 'time': '2 days ago', 'icon': Icons.check_circle, 'color': Colors.teal, 'read': true},
      {'title': 'New Client Assigned', 'subtitle': 'Robert Wilson has been assigned to you as a new client', 'time': '3 days ago', 'icon': Icons.person_add, 'color': Colors.indigo, 'read': true},
      {'title': 'Policy Expiring Soon', 'subtitle': 'Jennifer Taylor\'s auto insurance policy will expire in 15 days', 'time': '3 days ago', 'icon': Icons.warning, 'color': Colors.red, 'read': true},
      {'title': 'Commission Payment', 'subtitle': 'Your commission payment for last month has been processed', 'time': '4 days ago', 'icon': Icons.account_balance, 'color': Colors.amber, 'read': true},
      {'title': 'Training Session', 'subtitle': 'New product training session scheduled for next week', 'time': '5 days ago', 'icon': Icons.school, 'color': Colors.cyan, 'read': true},
      {'title': 'System Maintenance', 'subtitle': 'System maintenance scheduled for this weekend', 'time': '1 week ago', 'icon': Icons.build, 'color': Colors.grey, 'read': true},
    ];

    final notification = notifications[index];
    final isRead = notification['read'] as bool;

    return Card(
      margin: const EdgeInsets.only(bottom: 16),
      elevation: isRead ? 1 : 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
      ),
      color: isRead ? Colors.white : Colors.blue.withValues(alpha: 0.05),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: notification['color'] as Color,
                shape: BoxShape.circle,
              ),
              child: Icon(
                notification['icon'] as IconData,
                color: Colors.white,
                size: 20,
              ),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    notification['title'] as String,
                    style: TextStyle(
                      fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                      fontSize: 16,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    notification['subtitle'] as String,
                    style: TextStyle(
                      color: Colors.grey[600],
                      fontSize: 14,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    notification['time'] as String,
                    style: TextStyle(
                      color: Colors.grey[500],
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
                decoration: BoxDecoration(
                  color: Colors.blue,
                  shape: BoxShape.circle,
                ),
              ),
          ],
        ),
      ),
    );
  }
}