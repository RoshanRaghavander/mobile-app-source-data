// Library Imports
import {Image, StyleSheet, View} from 'react-native';
import React from 'react';
import Swiper from 'react-native-swiper';
import {useSelector} from 'react-redux';

//Local Imports
import CText from '../components/common/CText';
import images from '../assets/images';
import {styles} from '../themes';
import {
  APP_OPEN_FIRST_TIME,
  getHeight,
  moderateScale,
} from '../common/constants';
import {StackNav} from '../navigation/NavigationKeys';
import {setAsyncStorageData} from '../utils/helpers';
import CButton from '../components/common/CButton';

const OnBoarding = ({navigation}) => {
  const colors = useSelector(state => state.theme.theme);

  const OnBoardingData = {
    tutorialText1: {
      id: 1,
      title: 'We will take care',
      desc: 'of tickets, transfers and a cool place for event.',
      image: images.onBoardingLight1,
      btnTitle: 'Next',
      onPress: () => onPressNext(),
    },
    tutorialText2: {
      id: 2,
      title: 'Flexible payment',
      desc: 'credit card, transfers and cryptocurrency.',
      image: images.onBoardingLight2,
      btnTitle: 'Next',
      onPress: () => onPressNext(),
    },
    tutorialText3: {
      id: 3,
      title: 'Relax & Enjoy',
      desc: 'explore culture, hang out, participate in big events.',
      image: images.onBoardingLight3,
      btnTitle: 'Get Started',
      onPress: () => onPressGetStarted(),
    },
  };

  const TutorialItem = ({bgImage, header, btnPress, btnTitle}) => {
    return (
      <View
        style={[
          localStyles.tutorialContainer,
          {backgroundColor: colors.backgroundColor},
        ]}>
        <Image source={bgImage.image} style={localStyles.tutorialImage} />
        <View style={localStyles.headerContainer}>
          <CText numberOfLines={1} type={'b36'} align={'center'}>
            {header.title}
          </CText>
          <CText
            numberOfLines={2}
            style={[styles.mt10, styles.mb20]}
            type={'r18'}
            align={'center'}>
            {header.desc}
          </CText>
        </View>
        <CButton
          textType={'b20'}
          title={btnTitle.btnTitle}
          onPress={btnPress.onPress}
          containerStyle={localStyles.btnContainerStyle}
          bgColor={colors.primary}
        />
      </View>
    );
  };

  const onPressGetStarted = async () => {
    await setAsyncStorageData(APP_OPEN_FIRST_TIME, 'firstTimeOpen');
    navigation.reset({
      index: 0,
      routes: [{name: StackNav.Auth}],
    });
  };

  const onPressNext = () => {
    swiper.scrollBy(1);
  };

  return (
    <Swiper
      ref={ref => (swiper = ref)}
      showsButtons={false}
      loop={false}
      activeDotStyle={[
        localStyles.activeDotStyle,
        {backgroundColor: colors.dark ? colors.white : colors.darkGray},
      ]}
      dotStyle={[
        localStyles.dotStyle,
        {backgroundColor: colors.dark ? colors.primaryDark : colors.slateGray},
      ]}
      paginationStyle={localStyles.paginationStyle}>
      <TutorialItem
        bgImage={OnBoardingData.tutorialText1}
        header={OnBoardingData.tutorialText1}
        btnPress={OnBoardingData.tutorialText1}
        btnTitle={OnBoardingData.tutorialText1}
      />
      <TutorialItem
        bgImage={OnBoardingData.tutorialText2}
        header={OnBoardingData.tutorialText2}
        btnPress={OnBoardingData.tutorialText2}
        btnTitle={OnBoardingData.tutorialText2}
      />
      <TutorialItem
        bgImage={OnBoardingData.tutorialText3}
        header={OnBoardingData.tutorialText3}
        btnPress={OnBoardingData.tutorialText3}
        btnTitle={OnBoardingData.tutorialText3}
      />
    </Swiper>
  );
};

export default OnBoarding;

const localStyles = StyleSheet.create({
  tutorialContainer: {
    ...styles.flex,
    ...styles.justifyCenter,
  },
  tutorialImage: {
    resizeMode: 'contain',
    height: '65%',
    width: '70%',
    ...styles.selfCenter,
    ...styles.flex,
  },
  paginationStyle: {
    bottom: getHeight(290),
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  dotStyle: {
    width: moderateScale(8),
    height: moderateScale(8),
    borderRadius: moderateScale(10),
    ...styles.mh5,
  },
  activeDotStyle: {
    width: moderateScale(25),
    height: moderateScale(8),
  },
  headerContainer: {
    ...styles.mh15,
    ...styles.itemsCenter,
    ...styles.justifyEnd,
  },
});
