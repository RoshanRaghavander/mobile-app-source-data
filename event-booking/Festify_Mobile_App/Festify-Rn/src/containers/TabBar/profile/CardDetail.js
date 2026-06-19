import {Image, StyleSheet, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

// Custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import images from '../../../assets/images';
import {moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CButton from '../../../components/common/CButton';

export default function CardDetail({navigation}) {
  const color = useSelector(state => state.theme.theme);

  const onPressDelete = () => {
    navigation.goBack();
  };

  return (
    <CSafeAreaView style={styles.justifyBetween}>
      <CHeader title={strings.cardDetail} />
      <View style={styles.ph20}>
        <Image
          source={color.dark ? images.visaCardDark1 : images.visaCardLight1}
          style={localStyles.imagesStyle}
        />
        <Image
          source={color.dark ? images.swapDark : images.swapLight}
          style={localStyles.contentStyle}
        />
      </View>
      <CButton
        textType={'b20'}
        title={strings.deleteCard}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.redColor}
        onPress={onPressDelete}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imagesStyle: {
    width: screenWidth - moderateScale(40),
    height: moderateScale(220),
    borderRadius: moderateScale(24),
  },
  contentStyle: {
    width: screenWidth - moderateScale(40),
    height: moderateScale(55),
    ...styles.mv50,
    resizeMode: 'contain',
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
});
