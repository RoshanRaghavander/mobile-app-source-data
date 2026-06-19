// ev_station_model.dart
import 'package:google_maps_flutter/google_maps_flutter.dart';

class EVStationModel {
  final String? placeId;
  final String? name;
  final String? address;

  final double? lat;
  final double? lng;

  final double? rating;
  final int? totalRatings;

  // Opening hours
  final bool? openNow;
  final List<String>? weekdayText;

  // EV Options
  final int? connectorCount;
  final List<String>? connectorTypes;

  // Distance (calculated manually)
  double distanceKm;

  LatLng get latLng => LatLng(lat!, lng!);

  EVStationModel({
    this.placeId,
    this.name,
    this.address,
    this.lat,
    this.lng,
    this.rating,
    this.totalRatings,
    this.openNow,
    this.weekdayText,
    this.connectorCount,
    this.connectorTypes,
    this.distanceKm = 0,
  });

  factory EVStationModel.fromNearbyJson(Map<String, dynamic> json) {
    return EVStationModel(
      placeId: json["id"] ?? "",
      name: json["displayName"]?["text"] ?? "Unknown",
      address: json["formattedAddress"] ?? "",
      lat: json["location"]?["latitude"]?.toDouble() ?? 0.0,
      lng: json["location"]?["longitude"]?.toDouble() ?? 0.0,
      rating: json["rating"]?.toDouble(),
      totalRatings: json["userRatingCount"],
      openNow: json["regularOpeningHours"]?["openNow"],
      weekdayText: json["regularOpeningHours"]?["weekdayDescriptions"] != null
          ? List<String>.from(json["regularOpeningHours"]["weekdayDescriptions"])
          : null,
      connectorCount: json["evChargingOptions"]?["connectorCount"],
      connectorTypes:
          json["evChargingOptions"]?["connectorTypes"] != null ? List<String>.from(json["evChargingOptions"]["connectorTypes"]) : null,
    );
  }

  factory EVStationModel.fromDetailsJson(Map<String, dynamic> json) {
    return EVStationModel(
      placeId: json["id"] ?? "",
      name: json["displayName"]?["text"] ?? "Unknown",
      address: json["formattedAddress"] ?? "",
      lat: json["location"]?["latitude"]?.toDouble() ?? 0.0,
      lng: json["location"]?["longitude"]?.toDouble() ?? 0.0,
      connectorCount: json["evChargingOptions"]?["connectorCount"],
      connectorTypes:
          json["evChargingOptions"]?["connectorTypes"] != null ? List<String>.from(json["evChargingOptions"]["connectorTypes"]) : null,
    );
  }
}
