import {
  FlatList,
  Image,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import Octicons from 'react-native-vector-icons/Octicons';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import CInput from '../../../components/common/CInput';
import {moderateScale, screenWidth} from '../../../common/constants';
import CButton from '../../../components/common/CButton';
import {voucherList} from '../../../api/constant';
import CText from '../../../components/common/CText';

export default function Voucher() {
  const color = useSelector(state => state.theme.theme);
  const [select, setSelect] = useState('');
  const [code, setCode] = useState('');

  const onpressSelect = item => {
    setSelect(item);
  };

  const onChangeTextCode = item => {
    setCode(item);
  };

  const renderItem = ({item}) => {
    return (
      <TouchableOpacity style={styles.mv20} onPress={() => onpressSelect(item)}>
        <View style={localStyles.contentStyle}>
          <Image
            source={color.dark ? item.imgDark : item.imgLight}
            style={localStyles.imgContainer}
          />
          <View style={localStyles.manageContaint}>
            <CText type={'b16'} numberOfLines={1}>
              {item.title}
            </CText>
            <CText type={'r14'} numberOfLines={2}>
              {item.des}
            </CText>
            <CText type={'r10'} color={color.redColor} numberOfLines={1}>
              {item.date}
            </CText>
          </View>
          <TouchableOpacity>
            <Octicons
              name={'check-circle-fill'}
              color={
                select !== item
                  ? color.grayScale5
                  : color.dark
                  ? color.white
                  : color.black
              }
              size={moderateScale(20)}
            />
          </TouchableOpacity>
        </View>
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.voucher} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <View style={styles.rowSpaceBetween}>
          <CInput
            placeHolder={strings.insertCode}
            inputContainerStyle={[
              localStyles.textInputStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
            value={code}
            onChangeText={onChangeTextCode}
          />
          <CButton
            title={strings.apply}
            containerStyle={localStyles.containerStyle}
            textType={'b16'}
          />
        </View>
        <FlatList data={voucherList} renderItem={renderItem} />
      </CKeyBoardAvoidWrapper>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  textInputStyle: {
    width: screenWidth - moderateScale(150),
    height: moderateScale(48),
    borderRadius: moderateScale(16),
  },
  containerStyle: {
    height: moderateScale(48),
    width: moderateScale(100),
  },
  imgContainer: {
    height: moderateScale(96),
    width: moderateScale(96),
  },
  contentStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
  },
  manageContaint: {
    ...styles.p20,
    width: '65%',
  },
});
