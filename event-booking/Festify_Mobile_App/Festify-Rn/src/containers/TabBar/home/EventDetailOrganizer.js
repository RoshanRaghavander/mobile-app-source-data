import {
  FlatList,
  Image,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import CText from '../../../components/common/CText';
import {MessageDarkIcon, MessageLightIcon} from '../../../assets/svgs';
import {styles} from '../../../themes';
import images from '../../../assets/images';
import {moderateScale, screenWidth} from '../../../common/constants';
import strings from '../../../i18n/strings';
import {listEventData} from '../../../api/constant';

export default function EventDetailOrganizer() {
  const color = useSelector(state => state.theme.theme);

  const RightIcon = () => {
    return (
      <TouchableOpacity>
        {color.dark ? <MessageDarkIcon /> : <MessageLightIcon />}
      </TouchableOpacity>
    );
  };

  const renderItem = ({item, index}) => {
    return (
      <ImageBackground
        source={item.img}
        resizeMode="cover"
        imageStyle={{borderRadius: moderateScale(24)}}
        style={localStyles.imageStyle}>
        <View
          style={[
            localStyles.dateContainer,
            {
              borderColor: color.textRevertColor,
            },
          ]}>
          <CText type={'r12'} color={color.white}>
            {item.date}
          </CText>
        </View>
        <CText type={'b14'} color={color.white}>
          {item.title}
        </CText>
      </ImageBackground>
    );
  };

  const RenderListComponent = () => {
    return (
      <View>
        <CHeader title={strings.eventDetail} rightIcon={<RightIcon />} />
        <Image source={images.comapny} style={localStyles.companyImgStyle} />
        <CText numberOfLines={1} type={'b32'} style={styles.mt40}>
          {strings.about}
        </CText>
        <CText numberOfLines={8} type={'r14'} style={styles.mt10}>
          {strings.companyDes1}
        </CText>
        <CText numberOfLines={5} type={'r14'} style={styles.mt5}>
          {strings.companyDes2}
        </CText>
        <CText numberOfLines={1} type={'b32'} style={styles.mt40}>
          {strings.listEvent}
        </CText>
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <FlatList
        data={listEventData}
        renderItem={renderItem}
        keyExtractor={(item, index) => index.toString()}
        showsVerticalScrollIndicator={false}
        numColumns={2}
        contentContainerStyle={localStyles.contentContainerStyle}
        columnWrapperStyle={styles.justifyBetween}
        ListHeaderComponent={<RenderListComponent />}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  companyImgStyle: {
    height: moderateScale(200),
    width: screenWidth - 40,
    borderRadius: moderateScale(32),
    ...styles.mt10,
  },
  imageStyle: {
    height: moderateScale(140),
    width: screenWidth / 2 - moderateScale(30),
    borderRadius: moderateScale(10),
    ...styles.justifyBetween,
    ...styles.p10,
  },
  contentContainerStyle: {
    gap: moderateScale(20),
    ...styles.pb40,
    ...styles.ph20,
  },
  dateContainer: {
    borderRadius: moderateScale(8),
    borderWidth: moderateScale(1),
    ...styles.p5,
    ...styles.selfEnd,
  },
});
