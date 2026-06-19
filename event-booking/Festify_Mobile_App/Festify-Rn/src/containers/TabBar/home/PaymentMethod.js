import {
  FlatList,
  Image,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useState} from 'react';
import SimpleLineIcons from 'react-native-vector-icons/SimpleLineIcons';
import Octicons from 'react-native-vector-icons/Octicons';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import images from '../../../assets/images';
import CText from '../../../components/common/CText';
import {moderateScale, screenWidth} from '../../../common/constants';
import {cardList} from '../../../api/constant';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function PaymentMethod({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [isDescShow, setIsDescShow] = useState('');

  const onPressAddCard = () => {
    navigation.navigate(StackNav.AddNewCard);
  };

  const onPressShow = itm => {
    console.log('aaa>>', itm);
    setIsDescShow(itm);
  };
  const RenderPayment = ({name, img, description, imgBg, onPress}) => {
    return (
      <View style={styles.ph20}>
        <TouchableOpacity style={localStyles.mainContainer} onPress={onPress}>
          <View style={localStyles.contentStyle}>
            <ImageBackground source={imgBg} style={localStyles.imgBgStyle}>
              {isDescShow == name ? (
                <View
                  style={[
                    localStyles.activeDotStyle,
                    {backgroundColor: color.primary},
                  ]}
                />
              ) : null}
            </ImageBackground>
            <Image source={img} style={localStyles.imgStyle} />
            <CText type={'b18'} style={styles.ml15} numberOfLines={1}>
              {name}
            </CText>
          </View>
          <SimpleLineIcons
            name={!isDescShow ? 'arrow-right' : 'arrow-down'}
            size={moderateScale(20)}
            color={color.dark ? color.white : color.black}
            style={styles.mr5}
          />
        </TouchableOpacity>
        {name == strings.creditCard && (
          <View style={localStyles.textContainer}>
            {!!description && description}
          </View>
        )}
      </View>
    );
  };

  const renderItemCard = ({item}) => {
    return (
      <Image
        source={color.dark ? item.imgDark : item.imgLight}
        style={localStyles.topImgStyle}
      />
    );
  };

  const CardDetail = ({data}) => {
    return (
      <FlatList
        data={data}
        renderItem={renderItemCard}
        horizontal
        showsHorizontalScrollIndicator={false}
        keyExtractor={(item, index) => index.toString()}
      />
    );
  };

  return (
    <CSafeAreaView style={localStyles.mainContentStyle}>
      <View>
        <CHeader title={strings.PaymentMethod} />
        <RenderPayment
          name={strings.paypal}
          img={images.paypal}
          imgBg={color.dark ? images.radioDark : images.radioLight}
          onPress={() => onPressShow(strings.paypal)}
        />
        <RenderPayment
          name={strings.creditCard}
          img={color.dark ? images.visaDark : images.visaLight}
          description={<CardDetail data={cardList} />}
          imgBg={color.dark ? images.radioDark : images.radioLight}
          onPress={() => onPressShow(strings.creditCard)}
        />
        <TouchableOpacity
          style={localStyles.manageStyle}
          onPress={onPressAddCard}>
          <Octicons
            name={'plus'}
            size={moderateScale(20)}
            color={color.dark ? color.white : color.black}
            style={styles.mr5}
          />
          <CText type={'b20'} numberOfLines={1}>
            {strings.addNewCard}
          </CText>
        </TouchableOpacity>
      </View>
      <CButton
        textType={'b20'}
        title={strings.apply}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  contentStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
  },
  imgStyle: {
    ...styles.ml20,
    width: moderateScale(72),
    height: moderateScale(40),
  },
  mainContainer: {
    ...styles.rowSpaceBetween,
    ...styles.mv25,
  },
  textContainer: {
    ...styles.mh15,
  },
  topImgStyle: {
    width: screenWidth - moderateScale(70),
    height: moderateScale(210),
    borderRadius: moderateScale(30),
    ...styles.mr10,
  },
  manageStyle: {
    ...styles.rowCenter,
    ...styles.mv20,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  mainContentStyle: {
    height: '100%',
    ...styles.justifyBetween,
  },
  activeDotStyle: {
    width: moderateScale(12),
    height: moderateScale(12),
    borderRadius: moderateScale(6),
  },
  imgBgStyle: {
    width: moderateScale(28),
    height: moderateScale(28),
    ...styles.center,
  },
});
