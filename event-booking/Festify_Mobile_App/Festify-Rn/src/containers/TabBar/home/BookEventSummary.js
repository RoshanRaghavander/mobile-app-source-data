import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

//custom import
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import images from '../../../assets/images';
import {moderateScale} from '../../../common/constants';
import CText from '../../../components/common/CText';
import CDivider from '../../../components/common/CDivider';
import {
  ArrowRightDark,
  ArrowRightLight,
  CardDarkIcon,
  CardLightIcon,
  TicketDarkIcon,
  TicketLightIcon,
} from '../../../assets/svgs';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function BookEventSummary({navigation}) {
  const color = useSelector(state => state.theme.theme);

  const onpressTicket = () => {
    navigation.navigate(StackNav.Ticket);
  };

  const onPressPayNow = () => {
    navigation.navigate(StackNav.PaymentMethod);
  };

  const RenderBookDetail = ({
    title,
    text,
    style,
    color,
    type = 'r10',
    type1 = 'b12',
  }) => {
    return (
      <View style={style}>
        <CText
          numberOfLines={1}
          type={type}
          style={localStyles.titleContent}
          color={color}>
          {title}
        </CText>
        <CText numberOfLines={1} type={type1} style={styles.mt10} color={color}>
          {text}
        </CText>
      </View>
    );
  };

  const RenderTicketDetail = ({title, Icon, onPress}) => {
    return (
      <TouchableOpacity
        style={[
          localStyles.ticketStyle,
          {borderColor: color.dark ? color.white : color.black},
        ]}
        onPress={onPress}>
        <View style={localStyles.contentStyle}>
          {Icon}
          <CText numberOfLines={1} type={'b14'} style={styles.ml10}>
            {title}
          </CText>
        </View>
        {color.dark ? <ArrowRightDark /> : <ArrowRightLight />}
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.summary} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <View
          style={[
            localStyles.mainContentStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}>
          <View style={localStyles.contentStyle}>
            <Image source={images.eventAttend4} style={localStyles.imgStyle} />
            <CText
              type={'b18'}
              numberOfLines={1}
              style={[styles.ml10, styles.flex]}>
              {strings.ticketName} {strings.ticketName} {strings.ticketName}
            </CText>
          </View>
          <CDivider />
          <RenderBookDetail
            title={strings.summaryName}
            text={strings.summaryTime}
          />
          <RenderBookDetail title={strings.location} text={strings.korean} />
          <CText numberOfLines={1} type={'r10'} style={styles.mt15}>
            {strings.seats}
          </CText>
          <RenderBookDetail
            title={strings.seatsf1}
            text={strings.seatsF1Price}
            style={localStyles.containerStyle}
          />
          <RenderBookDetail
            title={strings.seatsf2}
            text={strings.seatsF2Price}
            style={localStyles.containerStyle}
          />
          <RenderBookDetail
            title={strings.seatsf3}
            text={strings.seatsF3Price}
            style={localStyles.containerStyle}
          />
          <RenderBookDetail title={strings.name} text={strings.summaryuser} />
          <RenderBookDetail title={strings.phoneNumber} text={strings.number} />
        </View>
        <RenderTicketDetail
          title={strings.aBCD12}
          Icon={color.dark ? <TicketDarkIcon /> : <TicketLightIcon />}
          onPress={onpressTicket}
        />
        <RenderTicketDetail
          title={strings.paymentbycard}
          Icon={color.dark ? <CardDarkIcon /> : <CardLightIcon />}
        />

        <View
          style={[
            localStyles.boxStyle,
            {backgroundColor: color.dark ? color.white : color.black},
          ]}>
          <RenderBookDetail
            title={strings.subTotal}
            text={strings.total}
            style={localStyles.containerBoxStyle}
            color={color.dark ? color.black : color.white}
            type={'r14'}
            type1={'b16'}
          />
          <RenderBookDetail
            title={strings.discount}
            text={strings.discountPrice}
            style={localStyles.containerBoxStyle}
            color={color.dark ? color.black : color.white}
            type={'r14'}
            type1={'b16'}
          />
          <CDivider style={localStyles.lineStyle} />
          <RenderBookDetail
            title={strings.totalPrice}
            text={strings.totalPriceAmount}
            style={localStyles.containerBoxStyle}
            color={color.dark ? color.black : color.white}
            type={'b20'}
            type1={'b24'}
          />
        </View>
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.payNow}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onPressPayNow}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imgStyle: {
    height: moderateScale(40),
    width: moderateScale(40),
    borderRadius: moderateScale(20),
  },
  mainContentStyle: {
    borderRadius: moderateScale(16),
    borderWidth: moderateScale(1),
    ...styles.p15,
    ...styles.justifyCenter,
    ...styles.mv30,
    gap: moderateScale(10),
  },
  contentStyle: {
    ...styles.flexRow,
    ...styles.flex,
    ...styles.itemsCenter,
  },
  containerStyle: {
    ...styles.rowSpaceBetween,
  },
  ticketStyle: {
    borderRadius: moderateScale(16),
    borderWidth: moderateScale(1),
    ...styles.p15,
    ...styles.mv10,
    ...styles.rowSpaceBetween,
  },
  boxStyle: {
    borderRadius: moderateScale(40),
    ...styles.mv15,
    ...styles.p20,
    ...styles.justifyCenter,
  },
  lineStyle: {
    borderStyle: 'dashed',
    borderWidth: moderateScale(1),
  },
  containerBoxStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mv5,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  titleContent: {
    ...styles.mt10,
    ...styles.flex,
  },
});
