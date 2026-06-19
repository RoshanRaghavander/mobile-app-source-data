import {
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

// Custom Imports
import CSafeAreaView from '../../components/common/CSafeAreaView';
import images from '../../assets/images';
import {styles} from '../../themes';
import CText from '../../components/common/CText';
import {
  getHeight,
  moderateScale,
  screenHeight,
  screenWidth,
} from '../../common/constants';
import CButton from '../../components/common/CButton';
import {
  AppleDarkIcon,
  AppleLightIcon,
  FbDarkIcon,
  FbLightIcon,
  GoogleDarkIcon,
  GoogleLightIcon,
} from '../../assets/svgs';
import {StackNav} from '../../navigation/NavigationKeys';

export default function Connect({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(20);

  const onPressSignUp = () =>
    navigation.navigate(StackNav.Register, {
      isRegister: true,
    });

  const onPressLogIn = () =>
    navigation.navigate(StackNav.Register, {
      isRegister: false,
    });

  return (
    <CSafeAreaView>
      <ImageBackground
        resizeMode="contain"
        source={images.connectBg}
        style={localStyles.bgImage}>
        <View style={localStyles.welcomeContainer}>
          <CText
            type={'b28'}
            align={'center'}
            color={colors.textColor}
            style={localStyles.welcomeText}>
            {'Welcome to the'}
          </CText>
          <CText
            type={'b32'}
            align={'center'}
            color={colors.textColor}
            style={localStyles.welcomeText}>
            {'Festify'}
          </CText>
        </View>
      </ImageBackground>
      <View style={localStyles.bottomContainer}>
        <CButton
          title={strings.signUp}
          containerStyle={styles.mb20}
          onPress={onPressSignUp}
        />
        <CButton
          title={strings.continueWithGoogle}
          containerStyle={[
            localStyles.socialBtn,
            {
              borderColor: colors.textColor,
            },
          ]}
          bgColor={colors.backgroundColor}
          color={colors.textColor}
          style={styles.ml20}
          frontIcon={
            colors.dark ? (
              <GoogleDarkIcon height={iconScale} width={iconScale} />
            ) : (
              <GoogleLightIcon height={iconScale} width={iconScale} />
            )
          }
        />
        <CButton
          title={strings.continueWithFacebook}
          containerStyle={[
            localStyles.socialBtn,
            {
              borderColor: colors.textColor,
            },
          ]}
          bgColor={colors.backgroundColor}
          color={colors.textColor}
          style={styles.ml20}
          frontIcon={
            colors.dark ? (
              <FbDarkIcon height={iconScale} width={iconScale} />
            ) : (
              <FbLightIcon height={iconScale} width={iconScale} />
            )
          }
        />
        <CButton
          title={strings.continueWithApple}
          containerStyle={[
            localStyles.socialBtn,
            {
              borderColor: colors.textColor,
            },
          ]}
          bgColor={colors.backgroundColor}
          color={colors.textColor}
          style={styles.ml20}
          frontIcon={
            colors.dark ? (
              <AppleDarkIcon height={iconScale} width={iconScale} />
            ) : (
              <AppleLightIcon height={iconScale} width={iconScale} />
            )
          }
        />
        <TouchableOpacity
          onPress={onPressLogIn}
          style={localStyles.signUpContainer}>
          <CText type={'r16'}>{strings.AlreadyHaveAccount}</CText>

          <CText type={'r16'} color={colors.primary}>
            {strings.logIn}
          </CText>
        </TouchableOpacity>
      </View>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  bgImage: {
    height: screenHeight - getHeight(280),
    width: screenWidth - moderateScale(40),
    ...styles.selfCenter,
    ...styles.mt20,
    ...styles.center,
  },
  welcomeContainer: {
    ...styles.center,
    zIndex: 1,
  },
  bottomContainer: {
    ...styles.mh20,
    position: 'absolute',
    bottom: moderateScale(20),
    left: 0,
    right: 0,
  },
  socialBtn: {
    ...styles.mb20,
    borderWidth: moderateScale(1),
  },
  signUpContainer: {
    ...styles.rowCenter,
  },
});
