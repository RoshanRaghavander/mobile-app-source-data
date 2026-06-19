import 'package:flutter/material.dart';
import 'package:insuranceapp/Constants/colors.dart';
import 'package:insuranceapp/views/splash/splashscreen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  // This widget is the root of your application.
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Insurance App',
      theme: ThemeData(

          scaffoldBackgroundColor: AppColors.bgColor,
        appBarTheme: AppBarTheme(
          backgroundColor: AppColors.bgColor,
        )

      ),
      home: SplashScreen(),
    );
  }
}
