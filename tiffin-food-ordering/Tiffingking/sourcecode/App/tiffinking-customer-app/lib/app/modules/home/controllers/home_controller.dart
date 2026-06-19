import 'package:tiffinking/app/data/model/response/why_best_model.dart';
import 'package:tiffinking/app/data/repository/banner_repo.dart';
import 'package:tiffinking/app/data/repository/image_galley_repo.dart';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import '../../../data/api/server.dart';
import '../../../data/model/response/about_us_model.dart';
import '../../../data/model/response/banner_model.dart';
import '../../../data/model/response/category_model.dart';
import '../../../data/model/response/faq_model.dart';
import '../../../data/model/response/image_gallery_model.dart';
import '../../../data/model/response/item_model.dart';
import '../../../data/model/response/meal_days_model.dart';
import '../../../data/model/response/order_mode.dart';
import '../../../data/repository/about_us_repo.dart';
import '../../../data/repository/category_repo.dart';
import '../../../data/repository/faq_repo.dart';
import '../../../data/repository/featured_item_repo.dart';
import '../../../data/repository/item_repo.dart';
import '../../../data/repository/my_order_repo.dart';
import '../../../data/repository/popular_item_repo.dart';

class HomeController extends GetxController {
  static Server server = Server();
  List<OrdersData> activeOrderData = <OrdersData>[];
  List<CategoryData> categoryDataList = <CategoryData>[];
  List<ItemData> itemDataList = <ItemData>[];
  List<ItemData> popularItemDataList = <ItemData>[];
  List<ItemData> featuredItemDataList = <ItemData>[];
  List<Days> daysdataList = <Days>[];

  BannerModel bannerData = BannerModel();
  AboutUsModel aboutUsData = AboutUsModel();
  List<WhyBest> whyBestDataList = <WhyBest>[];
  List<FAQ> faqDataList = <FAQ>[];
  List<Images> imageList = <Images>[];

  String firstHalf = '';
  String secondHalf = '';

  bool loader = false;
  bool banner = false;
  bool aboutUs = false;
  bool whyBest = false;
  bool faq = false;
  bool image = false;
  bool address = false;
  bool menuLoader = false;
  bool featuredLoader = false;
  bool offerLoader = false;
  bool popularLoader = false;
  bool activeOrderLoader = false;
  int selectedBranchIndex = 0;

  @override
  void onInit() {
    final box = GetStorage();
    getImageGallery();
    getBanner();
    getAboutUs();
    getWhyBest();
    getFaqs();
    getCategoryList();
    getPopularItemDataList();
    getFeaturedItemDataList();
    getMealDaysList();
    getItemDataList();
    if (box.read('isLogedIn') == true && box.read('isLogedIn') != null) {
      getActiveOrderList();
    }
    super.onInit();
  }

  setSelectedBranchIndex(int index) {
    selectedBranchIndex = index;
    update();
  }

  getAboutUs() async {
    aboutUs = true;
    update();
    var aboutUsInfo = await AboutUsRepo.getAboutUs();
    if (aboutUsInfo != null) {
      aboutUsData = aboutUsInfo;
      aboutUs = false;
      update();
    } else {
      aboutUs = false;
      update();
    }
  }

  getImageGallery() async {
    image = true;
    update();
    var imageInfo = await ImageGalleyRepo.getImageGallery();
    if (imageInfo != null) {
      imageList = imageInfo.data!;
      image = false;
      update();
    } else {
      image = false;
      update();
    }
  }

  getWhyBest() async {
    whyBest = true;
    update();
    var whyBestInfo = await AboutUsRepo.getWhyBest();
    if (whyBestInfo != null) {
      whyBestDataList = whyBestInfo.data!;
      whyBest = false;
      update();
    } else {
      whyBest = false;
      update();
    }
  }

  getBanner() async {
    loader = true;
    update();
    var banner = await BannerRepo.getBanner();
    if (banner != null) {
      bannerData = banner;
      String title = bannerData.data?.title ?? '';

      List<String> words = title.split(' ');
      int mid = (words.length / 2).round();

      firstHalf = '${words.sublist(0, mid).join(' ')} ';
      secondHalf = words.sublist(mid).join(' ');

      loader = false;
      update();
    } else {
      loader = false;
      update();
    }
  }

  getFaqs() async {
    faq = true;
    update();
    var faqInfo = await FaqRepo.getFaqs();
    if (faqInfo != null) {
      faqDataList = faqInfo.data!;
      faq = false;
      update();
    } else {
      faq = false;
      update();
    }
  }

  getCategoryList() async {
    menuLoader = true;
    update();
    var categoryData = await CategoryRepo.getCategory();
    if (categoryData != null) {
      categoryDataList = categoryData.data!;
      menuLoader = false;
      update();
    } else {
      menuLoader = false;
      update();
    }
  }

  getItemDataList() async {
    var itemData = await ItemRepo.getItem();
    if (itemData != null) {
      itemDataList = itemData.data!;
      update();
    } else {
      update();
    }
  }

  getMealDaysList() async {
    var mealDaysData = await ItemRepo.getMealDays();
    if (mealDaysData != null) {
      daysdataList = mealDaysData.data!;
      update();
    } else {
      update();
    }
  }

  getPopularItemDataList() async {
    popularLoader = true;
    update();
    var popularItemData = await PopularItemRepo.getPopularItem();
    if (popularItemData != null) {
      popularItemDataList = popularItemData.data!;
      popularLoader = false;
      update();
    } else {
      update();
    }
  }

  getFeaturedItemDataList() async {
    featuredLoader = true;
    update();
    var featuredItemData = await FeaturedItemRepo.getFeaturedItem();
    if (featuredItemData != null) {
      featuredItemDataList = featuredItemData.data!;
      update();
      featuredLoader = false;
      update();
    } else {
      update();
    }
  }

  getActiveOrderList() async {
    var activeOrder = await MyOrderRepo.getActiveOrder();
    if (activeOrder != null) {
      activeOrderData = activeOrder.data!;
      update();
    } else {}
  }
}
