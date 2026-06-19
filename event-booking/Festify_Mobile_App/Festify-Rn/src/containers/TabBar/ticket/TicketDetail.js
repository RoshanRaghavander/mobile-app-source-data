import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';
import Ionicons from 'react-native-vector-icons/Ionicons';

// Custom import
import {getHeight, moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CText from '../../../components/common/CText';
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {StackNav, TabNav} from '../../../navigation/NavigationKeys';
import CButton from '../../../components/common/CButton';
import images from '../../../assets/images';
import CDivider from '../../../components/common/CDivider';
import CancelTicketModal from '../../../components/models/CancelTicketModal';

export default function TicketDetail({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [modalVisible, setModalVisible] = React.useState(false);

  const onPressOpenModal = () => setModalVisible(true);

  const onPressContinue = () => {
    setModalVisible(false);
    navigation.navigate(TabNav.TicketScreen);
  };

  const onPressModalClose = () => setModalVisible(false);

  const onPressDirection = () => {
    navigation.navigate(StackNav.Direction);
  };

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onPressOpenModal} style={styles.ph10}>
        <Ionicons
          name={'trash-outline'}
          size={moderateScale(26)}
          color={color.textColor}
        />
      </TouchableOpacity>
    );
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

  const RenderItemTicket = ({item}) => {
    return (
      <View style={localStyles.topMainContent}>
        <TouchableOpacity
          style={[
            localStyles.topContainerStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}>
          <Image
            source={images.eventAttend4}
            style={localStyles.imgContainer}
          />
          <CText
            type={'b24'}
            numberOfLines={2}
            style={localStyles.textContentStyle}>
            {'Glowing Art Performance'}
          </CText>
          <CDivider
            style={[
              localStyles.dividerStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
          />
          <RenderInfo
            title={strings.date}
            text={'23 . 06 . 2023'}
            title1={strings.times}
            text1={'22 : 00 PM'}
          />
          <RenderInfo
            title={strings.gate}
            text={'Zephyrus'}
            title1={strings.seat}
            text1={'F2 - Festival 2'}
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
      <CHeader title={strings.ticketDetail} rightIcon={<RightIcon />} />
      <View style={styles.flex}>
        <RenderItemTicket />
      </View>
      <CButton
        textType={'b20'}
        title={strings.direction}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onPressDirection}
      />
      <CancelTicketModal
        visible={modalVisible}
        onPressContinue={onPressContinue}
        onPressModalClose={onPressModalClose}
        // isRegister={isRegister}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  topContainerStyle: {
    borderWidth: moderateScale(1),
    ...styles.mt30,
    borderTopRightRadius: moderateScale(48),
    borderTopLeftRadius: moderateScale(48),
    borderBottomLeftRadius: moderateScale(15),
    borderBottomRightRadius: moderateScale(15),
    borderRadius: moderateScale(1),
    ...styles.p20,
    ...styles.selfCenter,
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
    ...styles.selfCenter,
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
    ...styles.selfCenter,
    ...styles.ph20,
  },
});
