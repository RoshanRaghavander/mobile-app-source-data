// ignore_for_file: prefer_interpolation_to_compose_strings, avoid_print

import 'dart:convert';
import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/image_gallery_model.dart';

class ImageGalleyRepo {
  static Server server = Server();
  static ImageGalleryModel imageGalleryModelData = ImageGalleryModel();

  static Future<ImageGalleryModel?> getImageGallery() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.imageGallery,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          imageGalleryModelData = ImageGalleryModel.fromJson(jsonResponse);
          return imageGalleryModelData;
        }
      });
      return imageGalleryModelData;
    } catch (e) {
      print(e);
    }
    return null;
  }
}
