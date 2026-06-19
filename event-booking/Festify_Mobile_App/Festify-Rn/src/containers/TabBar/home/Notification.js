import {
  FlatList,
  Image,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import Feather from 'react-native-vector-icons/Feather';
import {moderateScale} from '../../../common/constants';
import {NotificationData} from '../../../api/constant';
import CText from '../../../components/common/CText';
import {styles} from '../../../themes';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function Notification({navigation}) {
  const color = useSelector(state => state.theme.theme);

  const onPressSearch = () => {
    navigation.navigate(StackNav.SearchNotification);
  };

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onPressSearch}>
        <Feather
          name={'search'}
          size={moderateScale(22)}
          color={color.dark ? color.white : color.black}
        />
      </TouchableOpacity>
    );
  };

  const renderItem = ({item}) => {
    return (
      <View style={styles.mv20}>
        <View style={styles.flexRow}>
          <Image source={item.img} />
          <View style={localStyles.mainContainer}>
            <View style={styles.rowSpaceBetween}>
              <CText type={'b14'} numberOfLines={1}>
                {item.name}
              </CText>
              <CText type={'r10'} numberOfLines={1}>
                {item.time}
              </CText>
            </View>
            <CText type={'r14'} numberOfLines={2}>
              {item.about}
            </CText>
            {item.confirm ? (
              <View style={localStyles.topContainer}>
                <CButton
                  containerStyle={localStyles.containerStyle}
                  title={item.confirm}
                  textType={'b14'}
                />
                <CButton
                  containerStyle={[
                    localStyles.BtnContainerStyle,
                    {
                      borderColor: color.dark ? color.white : color.black,
                    },
                  ]}
                  title={item.delete}
                  bgColor={color.backgroundColor}
                  color={color.dark ? color.white : color.black}
                  textType={'b14'}
                />
              </View>
            ) : null}
          </View>
        </View>
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.notification} rightIcon={<RightIcon />} />
      <FlatList
        data={NotificationData}
        renderItem={renderItem}
        contentContainerStyle={styles.p20}
        pagingEnabled
        showsHorizontalScrollIndicator={false}
        keyExtractor={(item, index) => index.toString()}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  mainContainer: {
    ...styles.flex,
    ...styles.ml10,
    gap: moderateScale(10),
  },
  containerStyle: {
    width: '45%',
    height: moderateScale(40),
  },
  BtnContainerStyle: {
    width: '45%',
    height: moderateScale(40),
    borderWidth: moderateScale(1),
  },
  topContainer: {
    ...styles.rowSpaceBetween,
    ...styles.mt10,
  },
});
