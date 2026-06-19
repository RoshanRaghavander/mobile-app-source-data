import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';
import {SwiperFlatList} from 'react-native-swiper-flatlist';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {ticketListData} from '../../../api/constant';
import {getHeight, moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CText from '../../../components/common/CText';
import CDivider from '../../../components/common/CDivider';
import images from '../../../assets/images';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function Ticket({navigation}) {
  const color = useSelector(state => state.theme.theme);

  const onPressDirection = () => {
    navigation.navigate(StackNav.Direction);
  };

  const RenderInfo = ({title, text, title1, text1}) => {
    return (
      <View style={localStyles.topContentStyle}>
        <View style={localStyles.contentStyle}>
          <CText type={'r14'} color={color.grayScale5} numberOfLines={1}>
            {title}
          </CText>
          <CText type={'b14'} style={styles.mt10} numberOfLines={1}>
            {text}
          </CText>
        </View>
        <View style={localStyles.contentStyle}>
          <CText type={'r14'} color={color.grayScale5} numberOfLines={1}>
            {title1}
          </CText>
          <CText type={'b14'} numberOfLines={1} style={styles.mt10}>
            {text1}
          </CText>
        </View>
      </View>
    );
  };

  const renderItemTicket = ({item}) => {
    return (
      <View style={localStyles.topMainContent}>
        <TouchableOpacity
          style={[
            localStyles.topContainerStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}>
          <Image source={item.img} style={localStyles.imgContainer} />
          <CText
            type={'b24'}
            numberOfLines={2}
            style={localStyles.textContentStyle}>
            {item.title}
          </CText>
          <CDivider
            style={[
              localStyles.dividerStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
          />
          <RenderInfo
            title={strings.date}
            text={item.date}
            title1={strings.times}
            text1={item.time}
          />
          <RenderInfo
            title={strings.gate}
            text={item.gate}
            title1={strings.seat}
            text1={item.seat}
            style={localStyles.bottomContainer}
          />
        </TouchableOpacity>
        <View
          style={[
            localStyles.bottomBoxStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}>
          <Image
            source={color.dark ? images.barCodeDark : images.barCodeLight}
            style={localStyles.imgBarCodeStyle}
          />
        </View>
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.ticket} />
      <View style={styles.flex}>
        <SwiperFlatList
          data={ticketListData}
          renderItem={renderItemTicket}
          contentContainerStyle={styles.ph20}
          showPagination
          paginationStyle={[
            localStyles.paginationStyle,
            {backgroundColor: color.dark ? color.white : color.black},
          ]}
          paginationStyleItem={localStyles.bottomIndicatorStyle}
          paginationStyleItemActive={[
            localStyles.paginationStyleItemActive,
            {
              backgroundColor: color.primary,
            },
          ]}
          paginationDefaultColor={color.dark ? color.white : color.black}
        />
      </View>
      <CButton
        textType={'b20'}
        title={strings.direction}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onPressDirection}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  topContainerStyle: {
    width: screenWidth - moderateScale(40),
    borderWidth: moderateScale(1),
    ...styles.mt30,
    ...styles.mr25,
    borderTopRightRadius: moderateScale(48),
    borderTopLeftRadius: moderateScale(48),
    borderBottomLeftRadius: moderateScale(15),
    borderBottomRightRadius: moderateScale(15),
    borderRadius: moderateScale(1),
    ...styles.p20,
  },
  imgContainer: {
    width: screenWidth - moderateScale(80),
    height: getHeight(160),
    borderRadius: moderateScale(40),
  },
  textContentStyle: {
    width: '60%',
    ...styles.mt10,
  },
  dividerStyle: {
    borderWidth: moderateScale(1),
    borderStyle: 'dashed',
    ...styles.mv30,
  },
  topContentStyle: {
    ...styles.flexRow,
    ...styles.mb25,
  },
  bottomBoxStyle: {
    width: screenWidth - moderateScale(40),
    borderWidth: moderateScale(1),
    borderBottomRightRadius: moderateScale(48),
    borderBottomLeftRadius: moderateScale(48),
    borderTopLeftRadius: moderateScale(15),
    borderTopRightRadius: moderateScale(15),
    ...styles.center,
    ...styles.p20,
  },
  imgBarCodeStyle: {
    width: screenWidth - moderateScale(90),
    height: getHeight(50),
    resizeMode: 'cover',
  },
  bottomIndicatorStyle: {
    width: moderateScale(19),
    height: moderateScale(6),
    ...styles.mh0,
  },
  containerStyle: {
    ...styles.rowCenter,
    width: moderateScale(57),
    height: moderateScale(6),
    borderRadius: moderateScale(28),
    ...styles.selfCenter,
    ...styles.mv20,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  contentStyle: {
    width: '50%',
  },
  paginationStyleItemActive: {
    width: moderateScale(24),
  },
  paginationStyle: {
    bottom: getHeight(20),
    ...styles.rowCenter,
    width: moderateScale(57),
    height: moderateScale(6),
    borderRadius: moderateScale(28),
    ...styles.selfCenter,
  },
  topMainContent: {
    width: screenWidth,
  },
});
