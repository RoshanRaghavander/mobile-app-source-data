import 'package:cloud_firestore/cloud_firestore.dart' hide Constant;
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/model/payment_method_model.dart';
import 'package:poolmate/model/user_model.dart';
import 'package:poolmate/model/wallet_transaction_model.dart';
import 'package:poolmate/model/withdraw_method_model.dart';
import 'package:poolmate/model/withdraw_model.dart';
import 'package:poolmate/utils/fire_store_utils.dart';

class WalletController extends GetxController {
  RxBool isLoading = true.obs;

  Rx<TextEditingController> withdrawalAmountController = TextEditingController().obs;
  Rx<TextEditingController> noteController = TextEditingController().obs;

  RxInt selectedValue = 0.obs;

  Rx<PaymentModel> paymentModel = PaymentModel().obs;

  RxInt selectedTabIndex = 0.obs;

  @override
  void onInit() {
    // TODO: implement onInit
    getUserData();
    getTraction();
    super.onInit();
  }

  Rx<UserModel> userModel = UserModel().obs;
  RxList transactionList = <WalletTransactionModel>[].obs;
  RxList withdrawList = <WithdrawModel>[].obs;

  Rx<WithdrawMethodModel> withdrawMethodModel = WithdrawMethodModel().obs;

  Future<void> getUserData() async {
    await FireStoreUtils.getPayment().then((value) {
      if (value != null) {
        paymentModel.value = value;
        // paymentModel.value.mtnMomo = Constant.mtnMomo;
        // paymentModel.value.phonePe = Constant.phonePe;
        // paymentModel.value.cashfree = Constant.cashfree;
        // paymentModel.value.instamojo = Constant.instamojo;
        // paymentModel.value.foloosi = Constant.foloosi;
        // paymentModel.value.payMongo = Constant.payMongo;
      }
    });

    await FireStoreUtils.getWithdrawMethod().then(
      (value) {
        if (value != null) {
          withdrawMethodModel.value = value;
        }
      },
    );

    isLoading.value = false;
    update();
  }

  Future<void> getTraction() async {
    await FireStoreUtils.getUserProfile(FireStoreUtils.getCurrentUid()).then((value) {
      if (value != null) {
        userModel.value = value;
      }
    });

    await FireStoreUtils.getWalletTransaction().then((value) {
      if (value != null) {
        transactionList.value = value;
      }
    });

    await FireStoreUtils.getWithDrawRequest().then((value) {
      if (value != null) {
        withdrawList.value = value;
      }
    });
    update();
  }

  RxString amount = "0.0".obs;
  RxString paymentType = "".obs;

  Future<void> walletTopUp() async {
    ShowToastDialog.showLoader("Please wait");
    // Validate amount
    if (double.parse(amount.value) <= 0.0) {
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast("Please enter a valid amount.");
      return;
    }

    try {
      final transactionModel = WalletTransactionModel(
        id: Constant.getUuid(),
        amount: amount.value,
        createdDate: Timestamp.now(),
        paymentType: paymentType.value,
        transactionId: DateTime.now().millisecondsSinceEpoch.toString(),
        userId: FireStoreUtils.getCurrentUid(),
        isCredit: true,
        note: "Wallet Topup",
      );

      // Step 1: Add transaction
      final isTransactionAdded = await FireStoreUtils.setWalletTransaction(transactionModel);
      if (isTransactionAdded == false) {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Failed to add transaction.");
        return;
      }

      final isWalletUpdated = await FireStoreUtils.updateUserWallet(amount: amount.value);
      if (isWalletUpdated == false) {
        ShowToastDialog.closeLoader();
        ShowToastDialog.showToast("Wallet update failed.");
        return;
      }

      // Step 3: Refresh data in parallel
      ShowToastDialog.showLoader("Please wait");
      await Future.wait([
        getUserData(),
        getTraction(),
      ]);
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast("Amount added to your wallet successfully.");
    } catch (e, stackTrace) {
      debugPrint("walletTopUp error: $e");
      debugPrint("stackTrace: $stackTrace");
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast("Something went wrong. Please try again.");
    }
  }
}
