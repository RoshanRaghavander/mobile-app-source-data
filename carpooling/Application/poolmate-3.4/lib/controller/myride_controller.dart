import 'package:get/get.dart';
import 'package:poolmate/model/booking_model.dart';
import 'package:poolmate/utils/fire_store_utils.dart';

class MyRideController extends GetxController {
  @override
  void onInit() {
    // TODO: implement onInit
    getBookedRight();
    super.onInit();
  }

  RxBool isLoading = true.obs;
  RxList<BookingModel> myBooking = <BookingModel>[].obs;
  RxList<BookingModel> publisherBooking = <BookingModel>[].obs;

  Future<void> getBookedRight() async {
    isLoading.value = true;
    await FireStoreUtils.getMyBooking().then((value) {
      myBooking.value = value;
    });

    await FireStoreUtils.getPublishes().then((value) {
      publisherBooking.value = value;
    });
    isLoading.value = false;
  }
}
