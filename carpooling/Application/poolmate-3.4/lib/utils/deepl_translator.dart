// import 'dart:convert';
// import 'package:http/http.dart' as http;
// import 'package:poolmate/constant/constant.dart';

// class DeeplTranslator {
//   static const String _baseUrl = 'https://api-free.deepl.com/v2/translate';

//   static Future<String> translate({
//     required String text,
//     required String targetLang,
//   }) async {
//     try {
//       final response = await http.post(
//         Uri.parse(_baseUrl),
//         headers: {
//           'Authorization': 'DeepL-Auth-Key ${Constant.apiKeyOfDeepl}',
//           'Content-Type': 'application/x-www-form-urlencoded',
//         },
//         body: {
//           'text': text,
//           'target_lang': targetLang.toUpperCase(),
//         },
//       );

//       if (response.statusCode == 200) {
//         final data = jsonDecode(response.body);
//         return data['translations'][0]['text'];
//       }
//       return text;
//     } catch (_) {
//       return text;
//     }
//   }
// }
