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
import Ionicons from 'react-native-vector-icons/Ionicons';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import {StackNav} from '../../../navigation/NavigationKeys';
import CText from '../../../components/common/CText';
import CButton from '../../../components/common/CButton';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import {moderateScale, screenWidth} from '../../../common/constants';
import {profileEventAttended} from '../../../api/constant';
import LogOutSheet from '../../../components/models/LogOutSheet';
import { useNavigation } from '@react-navigation/native';

export default function FriendProfile({route}) {
  const {item} = route.params;
  const navigation = useNavigation();
  const colors = useSelector(state => state.theme.theme);
  const logOutRef = React.useRef();

  const onPressSetting = () => logOutRef.current?.show();

  const onPressShare = () => navigation.navigate(StackNav.ShareProfile);

  const onPressEditProfile = () => navigation.navigate(StackNav.EditProfile);

  const RightTitle = () => {
    return (
      <TouchableOpacity onPress={onPressSetting}>
        <Ionicons
          name="ellipsis-horizontal"
          size={moderateScale(24)}
          color={colors.textColor}
        />
      </TouchableOpacity>
    );
  };

  const renderItem = ({item, index}) => {
    return (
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
    );
  };

  const RenderHeaderComponent = () => {
    return (
      <View>
        <Image source={item?.img} style={localStyles.userPicStyle} />
        <CText type={'B20'} align={'center'} style={styles.mb30}>
          {item?.name}
        </CText>
        <View style={localStyles.btnContainer}>
          <CButton
            title={strings.message}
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
      <CHeader title={item?.name} rightIcon={<RightTitle />} />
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
      <LogOutSheet SheetRef={logOutRef} />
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
