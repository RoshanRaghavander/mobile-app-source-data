import 'package:dotted_line/dotted_line.dart';
import '/widgets/no_data_found/no_data_found_widget.dart';
import 'package:intl/intl.dart';
import 'package:material_symbols_icons/symbols.dart';

import '/backend/utils/custom_loading_api.dart';

import '/controller/drawer/dashboard/history/history_controller.dart';

import '../../../../../utils/basic_screen_imports.dart';
import '../../../../../widgets/history/pickup_history_card_widget.dart';

class DeliveryHistoryScreen extends StatelessWidget {
  DeliveryHistoryScreen({super.key});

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
    var data = controller.transactionHistoryModel.data.deliveryOrders;
    return data.isEmpty
        ? const NoDataFoundWidget()
        : ListView.builder(
            itemCount: data.length,
            itemBuilder: (context, index) => Column(
                  children: [
                    GestureDetector(
                      onTap: () {
                        controller.toggleExpansion(index);
                      },
                      child: PickupHistoryCard(
                        date: controller.isDateValid(data[index].scheduleDate)
                            ? DateFormat("dd-MMM-yyyy")
                                .parse(data[index].scheduleDate)
                                .day
                                .toString()
                            : DateFormat("dd")
                                .format(
                                  DateFormat("dd-MM-yyyy")
                                      .parse(data[index].scheduleDate),
                                )
                                .toString(),
                        month: controller.isDateValid(data[index].scheduleDate)
                            ? DateFormat("MMM")
                                .format(
                                  DateFormat("dd-MMM-yyyy")
                                      .parse(data[index].scheduleDate),
                                )
                                .toString()
                            : DateFormat("MMM")
                                .format(
                                  DateFormat("dd-MM-yyyy")
                                      .parse(data[index].scheduleDate),
                                )
                                .toString(),
                        status: data[index].status,
                        pickupId: data[index].trx,
                        amount:
                            "${double.parse(data[index].payable.toString().replaceAll(",", "")).toStringAsFixed(2)} ${data[index].payableCurrency}",
                      ),
                    ),
                    Obx(
                      () {
                        final isExpanded =
                            controller.expandedIndex.value == index;

                        return AnimatedOpacity(
                          curve: Curves.easeInExpo,
                          duration: const Duration(milliseconds: 1000),
                          opacity: isExpanded ? 1.0 : 0.0,
                          child: Transform.translate(
                            offset: Offset(0, isExpanded ? 0 : 50),
                            child: isExpanded
                                ? Container(
                                    decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(
                                          Dimensions.radius),
                                      color: CustomColor
                                          .primaryInputTextFieldColor
                                          .withValues(alpha:0.75),
                                    ),
                                    padding: EdgeInsets.all(
                                        Dimensions.paddingSize * 0.5),
                                    child: Column(
                                      children: [
                                        _amountDetailsWidget(
                                            context,
                                            Strings.scheduleTime,
                                            data[index].scheduleTime,
                                            Symbols.schedule),
                                        _amountDetailsWidget(
                                            context,
                                            Strings.name,
                                            data[index].name,
                                            Symbols.person),
                                        _amountDetailsWidget(
                                            context,
                                            Strings.phone,
                                            data[index].phone,
                                            Symbols.phone),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.address,
                                          data[index].address,
                                          Symbols.location_on,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.shortAddress,
                                          data[index].shortaddress ?? '',
                                          Symbols.location_on,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.fullAddress,
                                          data[index].fulladdress ?? '',
                                          Symbols.location_on,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.paymentType,
                                          data[index]
                                                  .paymentType
                                                  .contains("cash")
                                              ? "Cash On Delivery"
                                              : "Online Payment",
                                          Symbols.account_balance,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.requestAmount,
                                          double.parse(data[index]
                                                  .requestAmount
                                                  .toString())
                                              .toStringAsFixed(2),
                                          Symbols.universal_currency,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.charge,
                                          double.parse(
                                                  data[index].charge.toString())
                                              .toStringAsFixed(2),
                                          Symbols.universal_currency,
                                        ),
                                        _amountDetailsWidget(
                                          context,
                                          Strings.totalPayable,
                                          double.parse(data[index].payable)
                                              .toStringAsFixed(2),
                                          Symbols.universal_currency,
                                        ),
                                      ],
                                    ),
                                  )
                                : Container(),
                          ),
                        );
                      },
                    ),
                  ],
                ));
  }

  Column _amountDetailsWidget(
      BuildContext context, String title, data, IconData icon) {
    return Column(
      children: [
        Row(
          mainAxisAlignment: mainSpaceBet,
          children: [
            Row(
              children: [
                CircleAvatar(
                  backgroundColor:
                      CustomColor.primaryLightColor.withValues(alpha:0.1),
                  child: Icon(
                    icon,
                    color: CustomColor.primaryLightColor,
                  ),
                ),
                horizontalSpace(Dimensions.widthSize),
                SizedBox(
                  width: title.length > 12 ? Dimensions.widthSize * 10 :null,
                  child: TitleHeading4Widget(text: title),
                ),
              ],
            ),

            TitleHeading4Widget(textAlign: TextAlign.center, text: data, textOverflow: TextOverflow.ellipsis, maxLines: 1,),

          ],
        ),
        verticalSpace(Dimensions.heightSize),
        const DottedLine(
          lineThickness: 0.75,
          dashLength: 4.0,
          dashColor: Colors.grey,
        ),
        verticalSpace(Dimensions.heightSize),
        // Divider()
      ],
    );
  }
}
