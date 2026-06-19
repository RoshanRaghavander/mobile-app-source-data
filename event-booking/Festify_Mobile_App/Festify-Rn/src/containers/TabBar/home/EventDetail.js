import {
  FlatList,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
  Image,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import {eventDetailList, userImgData} from '../../../api/constant';
import {moderateScale, screenWidth} from '../../../common/constants';
import CText from '../../../components/common/CText';
import {
  BoxDarkIcon,
  BoxLightIcon,
  ClockIcon,
  ClockLightIcon,
  CompanyIcon,
  InviteDarkIcon,
  InviteLightIcon,
  LocationDarkIcon,
  LocationLightIcon,
} from '../../../assets/svgs';
import images from '../../../assets/images';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function EventDetail({navigation}) {
  const color = useSelector(state => state.theme.theme);

  const onpressRightIcon = () => {
    navigation.navigate(StackNav.EventDetailInvite);
  };

  const onPressCompany = () => {
    navigation.navigate(StackNav.EventDetailOrganizer);
  };

  const onpessBookEvent = () => {
    navigation.navigate(StackNav.BookEvent);
  };

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onpressRightIcon}>
        {color.dark ? <InviteDarkIcon /> : <InviteLightIcon />}
      </TouchableOpacity>
    );
  };

  const renderImgContainer = ({item, index}) => {
    return (
      <View
        style={{
          zIndex: 10,
          left: moderateScale(index * -10),
        }}>
        <Image
          source={item}
          style={[
            localStyles.userImgStyle,
            {borderColor: color.dark ? color.black : color.white},
          ]}
        />
      </View>
    );
  };

  const renderItem = ({item}) => {
    return (
      <TouchableOpacity>
        <ImageBackground
          source={item.img}
          style={localStyles.imgStyle}
          imageStyle={{borderRadius: moderateScale(48)}}>
          <View
            style={[
              localStyles.dateContainer,
              {
                borderColor: color.textRevertColor,
              },
            ]}>
            <CText type={'r12'} color={color.white} numberOfLines={1}>
              {item.date}
            </CText>
          </View>
          <View style={localStyles.eventDataStyle}>
            <CText
              type={'b24'}
              color={color.white}
              numberOfLines={2}
              style={localStyles.lineStyle}>
              {item.title}
            </CText>
          </View>
        </ImageBackground>
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.eventDetail} rightIcon={<RightIcon />} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <FlatList
          data={eventDetailList}
          renderItem={renderItem}
          horizontal
          pagingEnabled
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
        />
        <View style={localStyles.mainContentStyle}>
          <TouchableOpacity
            style={localStyles.contentStyle}
            onPress={onPressCompany}>
            <CompanyIcon />
            <CText type={'r14'} numberOfLines={2}>
              {strings.by} <CText type={'b16'}>{strings.companyName}</CText>
            </CText>
          </TouchableOpacity>
          <TouchableOpacity
            style={[
              localStyles.likeBtnStyle,
              {backgroundColor: color.dark ? color.white : color.black},
            ]}>
            {color.dark ? <BoxDarkIcon /> : <BoxLightIcon />}
          </TouchableOpacity>
        </View>
        <View style={localStyles.IconStyle}>
          {color.dark ? (
            <ClockIcon width={moderateScale(12)} height={moderateScale(12)} />
          ) : (
            <ClockLightIcon
              width={moderateScale(12)}
              height={moderateScale(12)}
            />
          )}
          <CText type={'b14'} style={styles.ml10} numberOfLines={1}>
            {strings.time}
          </CText>
        </View>
        <View style={localStyles.IconStyle}>
          {color.dark ? (
            <LocationDarkIcon
              width={moderateScale(12)}
              height={moderateScale(12)}
            />
          ) : (
            <LocationLightIcon
              width={moderateScale(12)}
              height={moderateScale(12)}
            />
          )}
          <CText type={'b14'} style={styles.ml10} numberOfLines={1}>
            {strings.singapore}
          </CText>
        </View>
        <View style={localStyles.eventPriceStyle}>
          <FlatList
            data={userImgData}
            renderItem={renderImgContainer}
            keyExtractor={(item, index) => index.toString()}
            horizontal
            showsHorizontalScrollIndicator={false}
            estimatedItemSize={5}
          />
          <CText type={'b24'} numberOfLines={1}>
            {strings.eventPrice}
          </CText>
        </View>
        <CText type={'b32'} numberOfLines={1}>
          {strings.description}
        </CText>
        <View style={localStyles.IconStyle}>
          <CText
            type={'r14'}
            numberOfLines={3}
            style={localStyles.descriptionStyle}
            color={color.grayScale5}>
            {strings.descriptionTxt}
          </CText>
          <CText type={'b14'} style={styles.selfEnd} numberOfLines={1}>
            {strings.more}
          </CText>
        </View>
        <CText type={'b32'} style={styles.mt30} numberOfLines={1}>
          {strings.location}
        </CText>
        <Image source={images.map} style={localStyles.imageMapStyle} />
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.bookEvent}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onpessBookEvent}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imgStyle: {
    height: moderateScale(320),
    width: screenWidth - 60,
    ...styles.mr15,
    ...styles.mt25,
    ...styles.p30,
  },
  dateContainer: {
    borderRadius: moderateScale(16),
    borderWidth: moderateScale(1),
    ...styles.p10,
    ...styles.selfEnd,
  },
  eventDataStyle: {
    ...styles.flex,
    ...styles.justifyEnd,
  },
  lineStyle: {
    lineHeight: moderateScale(36),
  },
  likeBtnStyle: {
    width: moderateScale(48),
    height: moderateScale(48),
    borderRadius: moderateScale(16),
    ...styles.center,
    ...styles.ml20,
  },
  mainContentStyle: {
    ...styles.flexRow,
    ...styles.justifyBetween,
    ...styles.mt25,
    ...styles.mb15,
  },
  contentStyle: {
    width: moderateScale(226),
    ...styles.flexRow,
    gap: moderateScale(15),
  },
  IconStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
    ...styles.mt5,
  },
  eventPriceStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mt25,
    ...styles.mb30,
  },
  descriptionStyle: {
    width: '85%',
  },
  imageMapStyle: {
    height: moderateScale(152),
    width: screenWidth - 40,
    borderRadius: moderateScale(24),
    ...styles.mb15,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  bottomContainer: {
    width: moderateScale(40),
    height: moderateScale(40),
    borderRadius: moderateScale(20),
    ...styles.center,
  },
  userImgStyle: {
    height: moderateScale(40),
    width: moderateScale(40),
    borderRadius: moderateScale(20),
    borderWidth: moderateScale(3),
  },
});
