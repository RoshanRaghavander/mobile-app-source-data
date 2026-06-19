// Library Imports
import {
  FlatList,
  Image,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import CText from '../../../components/common/CText';
import strings from '../../../i18n/strings';
import {SettingDarkIcon, SettingLightIcon} from '../../../assets/svgs';
import {moderateScale, screenWidth} from '../../../common/constants';
import {profileEventAttended} from '../../../api/constant';
import {styles} from '../../../themes';
import CButton from '../../../components/common/CButton';
import images from '../../../assets/images';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function ProfileScreen({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(40);
  const LightIconScale = moderateScale(24);

  const onPressSetting = () => navigation.navigate(StackNav.Setting);

  const onPressShare = () => navigation.navigate(StackNav.ShareProfile);

  const onPressEditProfile = () => navigation.navigate(StackNav.EditProfile);
  const onPressEvent = () => {
    navigation.navigate(StackNav.EventDetail);
  };

  const LeftTitle = () => {
    return <CText type={'B20'}>{strings.profile}</CText>;
  };

  const RightTitle = () => {
    return (
      <TouchableOpacity onPress={onPressSetting}>
        {colors.dark ? (
          <SettingDarkIcon width={iconScale} height={iconScale} />
        ) : (
          <SettingLightIcon width={LightIconScale} height={LightIconScale} />
        )}
      </TouchableOpacity>
    );
  };

  const renderItem = ({item, index}) => {
    return (
      <TouchableOpacity onPress={onPressEvent}>
      <ImageBackground
        source={item.img}
        resizeMode="cover"
        imageStyle={{borderRadius: moderateScale(24)}}
        style={localStyles.imageStyle}>
        <View
          style={[
            localStyles.dateContainer,
            {
              borderColor: colors.textRevertColor,
            },
          ]}>
          <CText type={'r12'} color={colors.white}>
            {item.date}
          </CText>
        </View>
        <CText type={'b14'} color={colors.white}>
          {item.title}
        </CText>
      </ImageBackground>
      </TouchableOpacity>
    );
  };

  const RenderHeaderComponent = () => {
    return (
      <View>
        <Image source={images.userPic} style={localStyles.userPicStyle} />
        <CText type={'B20'} align={'center'} style={styles.mb30}>
          {'John Doe'}
        </CText>
        <View style={localStyles.btnContainer}>
          <CButton
            title={strings.edit}
            textType={'b16'}
            color={colors.textColor}
            containerStyle={[
              localStyles.cancelBtnContainer,
              {
                borderColor: colors.textColor,
              },
            ]}
            bgColor={colors.backgroundColor}
            onPress={onPressEditProfile}
          />
          <CButton
            title={strings.share}
            textType={'b16'}
            color={colors.textColor}
            containerStyle={[
              localStyles.cancelBtnContainer,
              {
                borderColor: colors.textColor,
              },
            ]}
            bgColor={colors.backgroundColor}
            onPress={onPressShare}
          />
        </View>
        <CText type={'B20'} style={styles.mv10}>
          {strings.eventAttended}
        </CText>
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader leftIcon={<LeftTitle />} rightIcon={<RightTitle />} />
      <FlatList
        data={profileEventAttended}
        renderItem={renderItem}
        keyExtractor={(item, index) => index.toString()}
        showsVerticalScrollIndicator={false}
        numColumns={2}
        contentContainerStyle={localStyles.contentContainerStyle}
        columnWrapperStyle={styles.justifyBetween}
        ListHeaderComponent={<RenderHeaderComponent />}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imageStyle: {
    height: moderateScale(140),
    width: screenWidth / 2 - moderateScale(30),
    borderRadius: moderateScale(10),
    ...styles.justifyBetween,
    ...styles.p10,
  },
  contentContainerStyle: {
    gap: moderateScale(20),
    ...styles.ph20,
    paddingBottom: moderateScale(100),
  },
  dateContainer: {
    borderRadius: moderateScale(8),
    borderWidth: moderateScale(1),
    ...styles.p5,
    ...styles.selfEnd,
  },
  btnContainer: {
    ...styles.mb40,
    ...styles.rowSpaceAround,
  },
  cancelBtnContainer: {
    height: moderateScale(48),
    width: '45%',
    borderWidth: moderateScale(1),
  },
  userPicStyle: {
    height: moderateScale(104),
    width: moderateScale(104),
    borderRadius: moderateScale(24),
    ...styles.selfCenter,
    ...styles.mb30,
    resizeMode: 'cover',
  },
});
