import {FlatList} from 'react-native';
import React from 'react';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import EventListFriendComponent from '../../../components/HomeComponent/EventListFriendComponent';
import CHeader from '../../../components/common/CHeader';
import {listFriendData} from '../../../api/constant';
import {styles} from '../../../themes';

export default function ListFriend() {
  const renderItem = ({item}) => {
    return <EventListFriendComponent item={item} isFrd={true} />;
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.listFriend} />
      <FlatList
        data={[...listFriendData, ...listFriendData]}
        renderItem={renderItem}
        showsVerticalScrollIndicator={false}
        pagingEnabled
        keyExtractor={(item, index) => index.toString()}
        contentContainerStyle={styles.p20}
      />
    </CSafeAreaView>
  );
}
