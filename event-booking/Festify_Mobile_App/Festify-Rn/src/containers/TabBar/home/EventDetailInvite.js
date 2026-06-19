import {FlatList, View} from 'react-native';
import React from 'react';

//custom import
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {listFriendData} from '../../../api/constant';
import {styles} from '../../../themes';
import EventListFriendComponent from '../../../components/HomeComponent/EventListFriendComponent';

export default function EventDetailInvite() {
  const renderItem = ({item}) => {
    return <EventListFriendComponent item={item} />;
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.listFriend} />
      <View style={styles.mv30}>
        <FlatList
          data={[...listFriendData, ...listFriendData]}
          renderItem={renderItem}
          showsVerticalScrollIndicator={false}
          pagingEnabled
          keyExtractor={(item, index) => index.toString()}
          contentContainerStyle={styles.p20}
        />
      </View>
    </CSafeAreaView>
  );
}
