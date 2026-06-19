import {
  Image,
  ImageBackground,
  SafeAreaView,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useRef, useState} from 'react';
import Ionicons from 'react-native-vector-icons/Ionicons';
import {useSelector} from 'react-redux';

//custom imports
import images from '../../../assets/images';
import {moderateScale, screenWidth} from '../../../common/constants';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import CText from '../../../components/common/CText';
import CDivider from '../../../components/common/CDivider';
import SelectMap from '../../../components/models/SelectMap';
import {BackDarkIcon, BackLightIcon} from '../../../assets/svgs';

export default function Direction() {
  const color = useSelector(state => state.theme.theme);
  const selectRef = useRef(null);
  const [byRoad, setByRoad] = useState('');

  const onPressMap = () => {
    selectRef?.current?.show();
  };

  const ByRoadDirection = itm => {
    setByRoad(itm);
  };

  const RenderIntro = ({title, text, style}) => {
    return (
      <View style={[styles.flex, style]}>
        <CText
          type={'b20'}
          align={'center'}
          color={color.black}
          numberOfLines={1}>
          {title}
        </CText>
        <CText
          type={'r12'}
          numberOfLines={1}
          color={color.black}
          align={'center'}>
          {text}
        </CText>
      </View>
    );
  };

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onPressMap}>
        <Ionicons
          name={'map-outline'}
          size={moderateScale(22)}
          color={!!byRoad ? color.white : color.black}
        />
      </TouchableOpacity>
    );
  };

  return (
    <SafeAreaView>
      <ImageBackground
        source={!!byRoad ? images.roadImage : images.direction}
        style={localStyles.imageBgStyle}>
        <CHeader
          title={strings.direction}
          rightIcon={<RightIcon />}
          color={!!byRoad ? color.white : color.black}
          Icon={!!byRoad ? <BackDarkIcon /> : <BackLightIcon />}
        />
        <View style={!!byRoad ? localStyles.bottomContainer : null}>
          {!!byRoad ? (
            <Image
              source={images.direction}
              style={localStyles.directionImgStyle}
            />
          ) : null}
          <View
            style={[
              !!byRoad ? localStyles.byRoadStyle : localStyles.mainContainer,
              {backgroundColor: color.primary},
            ]}>
            <RenderIntro
              title={strings.directionTime}
              text={strings.turnRight}
              style={styles.flex0}
            />
            <CDivider style={{backgroundColor: color.white}} />
            <View style={styles.rowSpaceBetween}>
              <RenderIntro title={strings.arrivalTime} text={strings.arrival} />
              <CDivider
                style={[
                  localStyles.dividerStyle,
                  {backgroundColor: color.white},
                ]}
              />
              <RenderIntro title={strings.min} text={strings.minute} />
              <RenderIntro title={strings.totalKm} text={strings.km} />
            </View>
          </View>
        </View>
      </ImageBackground>
      <SelectMap SheetRef={selectRef} ByRoadDirection={ByRoadDirection} />
    </SafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imageBgStyle: {
    width: screenWidth,
    height: '100%',
    ...styles.justifyBetween,
  },
  mainContainer: {
    width: screenWidth - moderateScale(40),
    borderRadius: moderateScale(24),
    ...styles.selfCenter,
    ...styles.p20,
    ...styles.mb20,
  },
  dividerStyle: {
    width: moderateScale(1),
    height: moderateScale(16),
  },
  directionImgStyle: {
    width: moderateScale(112),
    height: moderateScale(125),
    borderRadius: moderateScale(32),
    ...styles.mb20,
  },
  byRoadStyle: {
    width: screenWidth - moderateScale(170),
    borderRadius: moderateScale(24),
    ...styles.p10,
    ...styles.mb20,
  },
  bottomContainer: {
    ...styles.rowSpaceBetween,
    ...styles.ph20,
  },
});
