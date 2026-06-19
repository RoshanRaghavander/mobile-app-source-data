import '../../backend/model/bottom_nav_bar/home/search_submit_model.dart';
import '../../utils/basic_screen_imports.dart';
import '/backend/local_storage/local_storage.dart';
import '../../backend/model/bottom_nav_bar/home/home_model.dart';
import '../../backend/model/bottom_nav_bar/home/search_get_model.dart';
import '../../backend/services/bottom_nav_bar/home_api_services.dart';
import '../../backend/utils/api_method.dart';

class HomeController extends GetxController with HomeApiServices {
  List<String> area = [];
  List<String> areaId = [];
  List<String> type = [];
  List<String> typeId = [];
  RxString selectArea = "Select".obs;
  RxString selectAreaId = "Select".obs;
  RxString selectType = "Select".obs;
  RxString selectTypeId = "Select".obs;
  final searchController = TextEditingController();

  @override
  void onInit() {
    super.onInit();
    searchGetGetProcess(LocalStorage.getLanguage().first);
    homeGetProcess(LocalStorage.getLanguage().first);
  }

  /// >> set loading process & Home Model
  final _isHomeLoading = false.obs;
  late HomeModel _homeModel;

  /// >> get loading process & Home Model
  bool get isHomeLoading => _isHomeLoading.value;

  HomeModel get homeModel => _homeModel;

  ///* Get Home in process  GLOBAL INDEX
  Future<HomeModel> homeGetProcess(String ln) async {
    _isHomeLoading.value = true;
    update();
    await homeGetProcessApi(ln).then((value) {
      _homeModel = value!;
      // debugPrint(_homeModel.data)
      _isHomeLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    // _isHomeLoading.value = false;
    update();
    return _homeModel;
  }

  /// >> set loading process & SearchGet Model
  final _isSearchLoading = false.obs;
  late SearchGetModel _searchGetModel;

  /// >> get loading process & SearchGet Model
  bool get isSearchLoading => _isSearchLoading.value;

  SearchGetModel get searchGetModel => _searchGetModel;

  ///* Get SearchGet in process
  Future<SearchGetModel> searchGetGetProcess(String ln) async {
    _isSearchLoading.value = true;
    update();
    await HomeApiServices.searchGetGetProcessApi(ln).then((value) {
      _searchGetModel = value!;
      area.clear();
      areaId.clear();
      type.clear();
      typeId.clear();
      for (int i = 0; i < searchGetModel.data.state.length; i++) {
        area.add(searchGetModel.data.state[i].name);
        areaId.add(searchGetModel.data.state[i].id.toString());
        type.add(searchGetModel.data.state[i].city["name"] ?? "");
        typeId.add(searchGetModel.data.state[i].city['id'].toString());
      }

      _isSearchLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isSearchLoading.value = false;
    update();
    return _searchGetModel;
  }

  /// >> set loading process & SearchSubmit Model
  final _isSearchSubmitLoading = false.obs;
  late SearchSubmitModel _searchSubmitModel;

  /// >> get loading process & SearchSubmit Model
  bool get isSearchSubmitLoading => _isSearchSubmitLoading.value;

  SearchSubmitModel get searchSubmitModel => _searchSubmitModel;

  ///* Get SearchSubmit in process
  Future<SearchSubmitModel> searchSubmitGetProcess(
      String state, city, service, ln) async {
    _isSearchSubmitLoading.value = true;
    update();
    await HomeApiServices.searchSubmitGetProcessApi(state, city, service, ln)
        .then((value) {
      _searchSubmitModel = value!;
      _isSearchSubmitLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isSearchSubmitLoading.value = false;
    update();
    return _searchSubmitModel;
  }

  void typeListFillUpProcess() {
    type.clear();
    for (int i = 0; i < area.length; i++) {
      debugPrint("working ");
      if (area[i] == selectArea.value) {
        for (int j = 0; j < searchGetModel.data.state.length; j++) {
          debugPrint("🎮🕹️👾 ${searchGetModel.data.state[i].city['name']}");
          type.add(searchGetModel.data.state[i].city['name']);
        }
        debugPrint("💯🚀🎯 ${type.first}");
        break;
      }
    }
  }
}
