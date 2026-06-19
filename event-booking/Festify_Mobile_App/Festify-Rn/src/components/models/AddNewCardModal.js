import {
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import ActionSheet from 'react-native-actions-sheet';
import Ionicons from 'react-native-vector-icons/Ionicons';
import {useSelector} from 'react-redux';
import {useNavigation} from '@react-navigation/native';

//custom imports
import CText from '../common/CText';
import strings from '../../i18n/strings';
import {moderateScale, screenWidth} from '../../common/constants';
import {styles} from '../../themes';
import images from '../../assets/images';
import {StackNav} from '../../navigation/NavigationKeys';

export default function AddNewCardModal(props) {
  const color = useSelector(state => state.theme.theme);
  const navigation = useNavigation();
  const {SheetRef} = props;

  const onPressClose = () => {
    SheetRef?.current?.hide();
  };

  const onpressScan = () => {
    SheetRef?.current?.hide();
    navigation.navigate(StackNav.AddNewCardAR);
  };

  const onpressManually = () => {
    SheetRef?.current?.hide();
    navigation.navigate(StackNav.AddNewCard);
  };

  const RenderSelectMap = ({image, onPress, title, style}) => {
    return (
      <TouchableOpacity
        style={[localStyles.mainContainer, style]}
        onPress={onPress}>
        <ImageBackground
          source={image}
          style={localStyles.imgStyle}
          imageStyle={{borderRadius: moderateScale(16)}}>
          <View
            style={[
              localStyles.containerStyle,
              {backgroundColor: color.dark ? color.black : color.white},
            ]}>
            <CText type={'b14'}>{title}</CText>
          </View>
        </ImageBackground>
      </TouchableOpacity>
    );
  };

  return (
    <ActionSheet
      ref={SheetRef}
      containerStyle={[
        styles.p25,
        {
          backgroundColor: color.dark ? color.black : color.white,
        },
      ]}>
      <View style={styles.rowSpaceBetween}>
        <CText type={'b20'}>{strings.addNewCard}</CText>
        <TouchableOpacity onPress={onPressClose}>
          <Ionicons
            name={'close'}
            size={moderateScale(24)}
            color={color.dark ? color.white : color.black}
          />
        </TouchableOpacity>
      </View>
      <View style={styles.rowSpaceBetween}>
        <RenderSelectMap
          image={images.manually}
          title={strings.default}
          onPress={onpressManually}
          style={{
            borderColor: color.dark ? color.black : color.white,
          }}
        />
        <RenderSelectMap
          image={images.scan}
          title={strings.ar}
          onPress={onpressScan}
          style={{
            borderColor: color.dark ? color.black : color.white,
          }}
        />
      </View>
    </ActionSheet>
  );
}

const localStyles = StyleSheet.create({
  imgStyle: {
    height: moderateScale(100),
    width: screenWidth / 2.5,
    borderRadius: moderateScale(16),
  },
  mainContainer: {
    ...styles.mv30,
    borderWidth: moderateScale(1.5),
    borderRadius: moderateScale(18),
  },
  containerStyle: {
    position: 'absolute',
    bottom: moderateScale(0),
    width: screenWidth / 2.5,
    ...styles.center,
    borderTopLeftRadius: moderateScale(10),
    borderTopRightRadius: moderateScale(10),
    borderBottomLeftRadius: moderateScale(16),
    borderBottomRightRadius: moderateScale(16),
    ...styles.pv10,
  },
});
