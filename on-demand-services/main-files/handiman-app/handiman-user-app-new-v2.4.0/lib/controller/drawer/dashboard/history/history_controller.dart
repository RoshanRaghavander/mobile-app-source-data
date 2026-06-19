import '../../../../backend/model/dashboard/transaction_history_model.dart';
import '../../../../backend/services/dashboard/history_api_services.dart';
import '../../../../backend/utils/api_method.dart';
import '../../../../utils/basic_screen_imports.dart';

class HistoryController extends GetxController with HistoryApiServices {
  @override
  void onInit() {
    super.onInit();
    transactionHistoryGetProcess();
  }

  final RxInt expandedIndex = 100.obs;

  String processString(String str) {
    if (str.isEmpty) {
      return '';
    }
    String noUnderscores = str.replaceAll(RegExp(r'_'), ' ');
    List<String> words = noUnderscores.split(' ');
    words =
        words.map((word) => word[0].toUpperCase() + word.substring(1)).toList();
    return words.join(' ');
  }

  // showing details
  void toggleExpansion(int index) {
    if (expandedIndex.value == index) {
      expandedIndex.value = -1; // Close if already open
    } else {
      expandedIndex.value = index; // Open the selected item
    }
  }

  /// >> set loading process & TransactionHistory Model
  final _isLoading = false.obs;
  late TransactionHistoryModel _transactionHistoryModel;

  /// >> get loading process & TransactionHistory Model
  bool get isLoading => _isLoading.value;

  TransactionHistoryModel get transactionHistoryModel =>
      _transactionHistoryModel;

  ///* Get TransactionHistory in process
  Future<TransactionHistoryModel> transactionHistoryGetProcess() async {
    _isLoading.value = true;
    update();
    await transactionHistoryGetProcessApi().then((value) {
      _transactionHistoryModel = value!;
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _transactionHistoryModel;
  }

  bool isDateValid(String date) {
    RegExp regExp1 = RegExp(r'^\d{1,2}-[A-Za-z]{3}-\d{4}$');

    // Regular expression to match the format 12-02-24
    debugPrint(regExp1.hasMatch(date).toString());
    return regExp1.hasMatch(date);
  }

  String getMonthFromString(String dateString) {
    // Split the string into year, month, and day
    List<int> dateParts = dateString.split('-').map(int.parse).toList();
    int year = dateParts[0];
    int month = dateParts[1];
    int day = dateParts[2];

    // Create a DateTime object
    DateTime date = DateTime(year, month, day);

    // Get the month as a string
    String monthName = date.month.toString();

    return monthName;
  }
}
