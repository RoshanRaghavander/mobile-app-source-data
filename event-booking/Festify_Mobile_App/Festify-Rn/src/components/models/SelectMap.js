import {
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useState} from 'react';
import ActionSheet from 'react-native-actions-sheet';
import Ionicons from 'react-native-vector-icons/Ionicons';
import {useSelector} from 'react-redux';

//custom imports
import CText from '../common/CText';
import strings from '../../i18n/strings';
import {moderateScale, screenWidth} from '../../common/constants';
import {styles} from '../../themes';
import images from '../../assets/images';

export default function SelectMap(props) {
  const color = useSelector(state => state.theme.theme);
  const {SheetRef, ByRoadDirection} = props;
  const [select, setSelect] = useState(false);

  const onPressClose = () => {
    SheetRef?.current?.hide();
  };

  const onPressAR = () => {
    ByRoadDirection('item');
    SheetRef?.current?.hide();
    setSelect(true);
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
        <CText type={'b20'}>{strings.selectMap}</CText>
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
          image={images.selectMap}
          title={strings.default}
          style={{
            borderColor: !select
              ? color.primary
              : color.dark
              ? color.black
              : color.white,
          }}
        />
        <RenderSelectMap
          image={images.arImage}
          title={strings.ar}
          onPress={onPressAR}
          style={{
            borderColor: !!select
              ? color.primary
              : color.dark
              ? color.black
              : color.white,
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
