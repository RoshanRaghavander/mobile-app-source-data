import {FlatList, StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useEffect, useState} from 'react';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CInput from '../../../components/common/CInput';
import {moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {
  CloseDarkIcon,
  CloseLightIcon,
  FilterDarkIcon,
  FilterLightIcon,
  SearchDarkIcon,
  SearchLightIcon,
} from '../../../assets/svgs';
import CText from '../../../components/common/CText';
import {searchDataList} from '../../../api/constant';
import EventListComponent from '../../../components/HomeComponent/EventListComponent';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function Search({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(24);
  const [search, setSearch] = useState();
  const [searchData, setSearchData] = useState(searchDataList);

  const onChangeTextSearch = item => {
    setSearch(item);
  };

  const onPressFilter = () => {
    navigation.navigate(StackNav.FilterScreen);
  };

  const onpressClose = () => {
    setSearch('');
  };

  useEffect(() => {
    filterData();
  }, [search]);

  const filterData = () => {
    if (!!search) {
      const filteredData = searchDataList.filter(item =>
        item.title.toLowerCase().includes(search.toLowerCase()),
      );
      setSearchData(filteredData);
    } else {
      setSearchData(searchDataList);
    }
  };

  const InsideLeftIcon = () => {
    return color.dark ? <SearchDarkIcon /> : <SearchLightIcon />;
  };

  const RightAccessory = () => {
    return (
      <TouchableOpacity style={styles.p10} onPress={onpressClose}>
        {search ? (
          color.dark ? (
            <CloseDarkIcon height={iconScale} width={iconScale} />
          ) : (
            <CloseLightIcon height={iconScale} width={iconScale} />
          )
        ) : null}
      </TouchableOpacity>
    );
  };

  const renderItemSearch = ({item}) => {
    return <EventListComponent item={item} />;
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.search} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <View style={localStyles.mainContainerStyle}>
          <CInput
            placeHolder={strings.search}
            inputContainerStyle={[
              localStyles.textInputStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
            insideLeftIcon={InsideLeftIcon}
            rightAccessory={RightAccessory}
            value={search}
            onChangeText={onChangeTextSearch}
          />
          <TouchableOpacity
            style={[
              localStyles.likeBtnStyle,
              {backgroundColor: color.dark ? color.white : color.black},
            ]}
            onPress={onPressFilter}>
            {color.dark ? <FilterLightIcon /> : <FilterDarkIcon />}
          </TouchableOpacity>
        </View>
        {!search ? (
          <CText type={'b32'} style={styles.mb25} numberOfLines={1}>
            {strings.SuggestedEvents}
          </CText>
        ) : null}
        <FlatList
          data={searchData}
          renderItem={renderItemSearch}
          showsVerticalScrollIndicator={false}
          pagingEnabled
          keyExtractor={(item, index) => index.toString()}
        />
      </CKeyBoardAvoidWrapper>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  textInputStyle: {
    width: screenWidth - 100,
    height: moderateScale(48),
    borderRadius: moderateScale(16),
  },
  likeBtnStyle: {
    width: moderateScale(48),
    height: moderateScale(48),
    borderRadius: moderateScale(16),
    ...styles.center,
    ...styles.ml20,
  },
  IconStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
  },
  mainContainerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mt10,
    ...styles.mb40,
  },
});
