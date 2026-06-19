import {
  FlatList,
  Image,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useRef} from 'react';
import Octicons from 'react-native-vector-icons/Octicons';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import {moderateScale, screenWidth} from '../../../common/constants';
import CText from '../../../components/common/CText';
import {AddcardList, recentlyCardList} from '../../../api/constant';
import AddNewCardModal from '../../../components/models/AddNewCardModal';

export default function PaymentCard() {
  const color = useSelector(state => state.theme.theme);
  const selectRef = useRef(null);

  const onPressAddCard = () => {
    selectRef?.current?.show();
  };

  const renderItem = ({item}) => {
    return (
      <Image
        source={color.dark ? item.imgDark : item.imgLight}
        style={localStyles.topImgStyle}
      />
    );
  };

  const ListHeaderComponent = () => {
    return (
      <TouchableOpacity
        style={[localStyles.manageStyle, {borderColor: color.primary}]}
        onPress={onPressAddCard}>
        <View style={localStyles.contentStyle}>
          <Octicons
            name={'plus'}
            size={moderateScale(20)}
            color={color.dark ? color.white : color.black}
            style={styles.mr10}
          />
          <CText type={'b20'} numberOfLines={1}>
            {strings.addCard}
          </CText>
        </View>
      </TouchableOpacity>
    );
  };

  const renderAddCardItem = ({item}) => {
    return (
      <Image
        source={color.dark ? item.imgDark : item.imgLight}
        style={localStyles.topImgStyle}
      />
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.paymentCard} />
      <View style={styles.ph20}>
        <FlatList
          data={AddcardList}
          renderItem={renderAddCardItem}
          horizontal
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
          ListHeaderComponent={ListHeaderComponent}
        />
        <CText type={'b20'} numberOfLines={1}>
          {strings.recentlyUsedCard}
        </CText>
        <FlatList
          data={recentlyCardList}
          renderItem={renderItem}
          horizontal
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
        />
      </View>
      <AddNewCardModal SheetRef={selectRef} />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  manageStyle: {
    ...styles.mv20,
    width: moderateScale(50),
    height: moderateScale(192),
    borderWidth: moderateScale(1),
    borderStyle: 'dashed',
    borderRadius: moderateScale(24),
    ...styles.flexCenter,
    ...styles.mr20,
  },
  imgStyle: {
    height: moderateScale(192),
    borderRadius: moderateScale(30),
  },
  mainContainer: {
    ...styles.flexRow,
    ...styles.itemsCenter,
    gap: moderateScale(30),
    ...styles.mv20,
  },
  topImgStyle: {
    width: screenWidth - moderateScale(70),
    height: moderateScale(210),
    borderRadius: moderateScale(30),
    ...styles.mr10,
    ...styles.mv20,
  },
  contentStyle: {
    transform: [{rotate: '90deg'}],
    width: moderateScale(150),
    ...styles.center,
    ...styles.flexRow,
  },
});
