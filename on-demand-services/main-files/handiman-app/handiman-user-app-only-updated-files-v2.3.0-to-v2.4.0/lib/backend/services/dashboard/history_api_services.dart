import '../../model/dashboard/transaction_history_model.dart';
import '../../utils/api_method.dart';
import '../../utils/custom_snackbar.dart';
import '../api_endpoint.dart';

mixin HistoryApiServices {
  ///* Get TransactionHistory api services
  Future<TransactionHistoryModel?> transactionHistoryGetProcessApi() async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        ApiEndpoint.transactionHistoryURL,
        showResult: true,
      );
      if (mapResponse != null) {
        TransactionHistoryModel result =
            TransactionHistoryModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from TransactionHistory api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
}
