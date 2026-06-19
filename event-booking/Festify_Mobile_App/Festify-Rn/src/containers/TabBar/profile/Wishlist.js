import {
  FlatList,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';
import Swipeable from 'react-native-gesture-handler/Swipeable';
import {GestureHandlerRootView} from 'react-native-gesture-handler';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import {searchDataList} from '../../../api/constant';
import CText from '../../../components/common/CText';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import {SaveDarkIcon, SaveLightIcon} from '../../../assets/svgs';
import {moderateScale} from '../../../common/constants';

export default function Wishlist() {
  const colors = useSelector(state => state.theme.theme);
  const [data, setData] = useState(searchDataList);

  const onpressUnSave = val => {
    setData(data.filter(item => item.id !== val));
  };

  const renderItem = ({item}) => {
    return (
      <GestureHandlerRootView>
        <Swipeable renderRightActions={() => leftSwipe(item)}>
          <TouchableOpacity style={localStyles.mainContentStyle}>
            <ImageBackground
              source={item.img}
              style={localStyles.trendingImgStyle}
              imageStyle={{borderRadius: moderateScale(32)}}>
              <CText type={'b14'} color={colors.white} numberOfLines={1}>
                {item.month}
              </CText>
              <CText type={'b18'} color={colors.white} numberOfLines={1}>
                {item.date}
              </CText>
            </ImageBackground>
            <View style={{width: '50%'}}>
              <CText type={'b18'} numberOfLines={2}>
                {item.title}
              </CText>
              <View style={localStyles.iconStyle}>
                <CText
                  type={'r12'}
                  numberOfLines={1}
                  color={colors.dark ? colors.white : colors.grayScale5}>
                  {item.time}
                </CText>
                <CText
                  type={'r12'}
                  numberOfLines={1}
                  style={styles.ml30}
                  color={colors.dark ? colors.white : colors.grayScale5}>
                  {item.location}
                </CText>
              </View>
            </View>
          </TouchableOpacity>
        </Swipeable>
      </GestureHandlerRootView>
    );
  };

  const HeaderComponent = () => {
    return (
      <CText type={'b32'} style={styles.mb25} numberOfLines={1}>
        {strings.listEvent}
      </CText>
    );
  };

  const leftSwipe = item => {
    return (
      <TouchableOpacity
        style={[
          localStyles.rightAction,
          {backgroundColor: colors.dark ? '#bfbfbf' : colors.black},
        ]}
        onPress={() => {
          onpressUnSave(item.id);
        }}>
        {colors.dark ? <SaveDarkIcon /> : <SaveLightIcon />}
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.wishlist} />
      <FlatList
        data={data}
        renderItem={renderItem}
        ListHeaderComponent={<HeaderComponent />}
        contentContainerStyle={styles.ph20}
        keyExtractor={(item, index) => item.id}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  rightAction: {
    width: '20%',
    zindex: -1,
    ...styles.center,
    height: moderateScale(104),
    backgroundColor: '#ffffff',
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 2,
    },
    borderRadius: moderateScale(16),
    shadowOpacity: 0.25,
    shadowRadius: 3.84,
    elevation: 5,
    height: moderateScale(104),
  },
  trendingImgStyle: {
    width: moderateScale(104),
    height: moderateScale(104),
    ...styles.center,
    ...styles.mr15,
  },
  mainContentStyle: {
    ...styles.flexRow,
    ...styles.mb15,
  },
  iconStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
    ...styles.mt10,
  },
});
