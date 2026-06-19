import {StyleSheet, Text, View} from 'react-native';
import React from 'react';
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';

export default function ScanQr() {
  return (
    <CSafeAreaView>
      <CHeader title={strings.scanQr} />
    </CSafeAreaView>
  );
}

const styles = StyleSheet.create({});
