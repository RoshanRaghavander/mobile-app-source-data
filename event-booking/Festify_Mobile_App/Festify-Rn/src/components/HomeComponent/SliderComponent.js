import {ImageBackground, StyleSheet, View} from 'react-native';
import React from 'react';
import MultiSlider from '@ptomasroos/react-native-multi-slider';
import {useSelector} from 'react-redux';

// custom import

import {moderateScale, screenWidth} from '../../common/constants';
import {styles} from '../../themes';
import CText from '../common/CText';
import {SliderDarkIcon, SliderLightIcon} from '../../assets/svgs';

export default function SliderComponent(props) {
  const {startPoint, maxValue, title, subTitle1, onValuesChange} = props;
  const colors = useSelector(state => state.theme.theme);

  const customMarker = event => {
    return (
      <View>
        <ImageBackground style={localStyles.silderTextStyle}>
          {colors.dark ? <SliderLightIcon /> : <SliderDarkIcon />}
          <CText
            color={colors.dark ? colors.black : colors.white}
            type={'r14'}
            style={localStyles.textStyle}>
            {subTitle1 ? subTitle1 : ''}
            {event.currentValue}
          </CText>
        </ImageBackground>
        <View style={localStyles.markerContainer}>
          <View
            style={[
              localStyles.sliderLength,
              {
                backgroundColor: colors.dark ? colors.white : colors.black,
                borderColor: colors.primary5,
              },
            ]}
          />
        </View>
      </View>
    );
  };

  return (
    <View>
      <CText type={'b20'} style={[styles.mt10, styles.mb50]}>
        {title}
      </CText>
      <MultiSlider
        sliderLength={screenWidth - moderateScale(24) * moderateScale(2)}
        values={startPoint}
        min={0}
        max={maxValue}
        onValuesChange={onValuesChange}
        step={1}
        markerOffsetY={20}
        selectedStyle={{
          backgroundColor: colors.dark ? colors.white : colors.black,
        }}
        trackStyle={[
          localStyles.sliderContainer,
          {backgroundColor: colors.grayScale6},
        ]}
        customMarker={customMarker}
      />
    </View>
  );
}

const localStyles = StyleSheet.create({
  sliderContainer: {
    height: moderateScale(6),
    borderRadius: moderateScale(6),
  },
  markerContainer: {
    height: moderateScale(55),
    ...styles.center,
    ...styles.justifyStart,
  },
  sliderLength: {
    height: moderateScale(16),
    width: moderateScale(16),
    borderRadius: moderateScale(8),
  },
  silderTextStyle: {
    ...styles.center,
    position: 'absolute',
    top: moderateScale(-40),
    left: moderateScale(-10),
  },
  silderArrowStyle: {
    height: moderateScale(12),
    width: moderateScale(12),
  },
  textStyle: {
    position: 'absolute',
    bottom: moderateScale(15),
  },
});
