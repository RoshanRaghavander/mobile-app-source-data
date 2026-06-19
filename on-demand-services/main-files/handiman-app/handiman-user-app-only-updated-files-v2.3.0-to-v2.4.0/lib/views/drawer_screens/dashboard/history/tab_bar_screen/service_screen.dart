import '/backend/utils/custom_loading_api.dart';
import '/language/language_controller.dart';
import '/widgets/no_data_found/no_data_found_widget.dart';

import '/controller/drawer/dashboard/history/history_controller.dart';

import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/history/service_widget.dart';

class ServiceHistoryScreen extends StatelessWidget {
  ServiceHistoryScreen({super.key});

  final controller = Get.put(HistoryController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Obx(() => controller.isLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  StatelessWidget _bodyWidget(BuildContext context) {
    var data = controller.transactionHistoryModel.data.serviceOrders;
    return data.isEmpty
        ? const NoDataFoundWidget()
        : ListView.builder(
            padding:
                EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 1.7),
            itemCount: data.length,
            itemBuilder: (context, index) => ServiceWidget(
              isShowingButton: true,
              text1: Strings.order,
              text2:
                  "${Strings.expertWillArrive} ${data[index].serviceOrders.scheduleTime}",
              text3: data[index].serviceInfo.isEmpty
                  ? ""
                  : data[index].serviceInfo.first.serviceName,
              text4: data[index].serviceOrders.serviceType,
              order: "#${data[index].trx}",
              status: data[index].status,
              placed:
                  '${Get.find<LanguageController>().getTranslation(Strings.placedOn)} ${data[index].serviceOrders.scheduleDate.toString()}',
              price:
                  '${double.parse(data[index].serviceInfo.toString().isEmpty ? "0.00" : data[index].serviceInfo.first.singlePrice.toString()).toStringAsFixed(2)} ${data[index].payableCurrency.toString()}',
              quantity:
                  '${Get.find<LanguageController>().getTranslation(Strings.qty)} ${data[index].serviceInfo.toString().isEmpty ? "" : data[index].serviceInfo.first.quantity.toString()}',
            ),
          );
  }
}
