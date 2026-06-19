//App colors
const LightColor = {
  light: 'light',
  backgroundColor: '#FFFFFF',
  textColor: '#131313',
  textRevertColor: '#F4F4F6',
  btnColor3: '#EEEEEE',
  inputBg: '#FAFAFA',
  dark3: '#FFEDF0',
  iconColor: '#9E9E9E',
  bColor: '#EEEEEE',
  btnColor1: '#FFFFFF',
  subTextColor: '#6C6D80',
};

const DarkColor = {
  dark: 'dark',
  backgroundColor: '#131313',
  textColor: '#F4F4F6',
  textRevertColor: '#131313',
  btnColor3: '#1F222A',
  inputBg: '#1F222A',
  dark3: '#35383F',
  iconColor: '#616161',
  bColor: '#35383F',
  btnColor1: '#1F222A',
  subTextColor: '#B6B6C0',
};

// Common colors
export const commonColor = {
  white: '#FFFFFF',
  black: '#000000',
  primary: '#D1E50C',
  primaryDark: '#9DAC09',
  grayScale: '#FAFAFA',
  grayScale1: '#F5F5F5',
  grayScale2: '#EEEEEE',
  grayScale3: '#E0E0E0',
  grayScale4: '#BDBDBD',
  grayScale5: '#9E9E9E',
  grayScale6: '#757575',
  grayScale7: '#616161',
  grayScale8: '#424242',
  grayScale9: '#212121',
  primaryTransparent: '#FF4D6714',
  placeHolderColor: '#9E9E9E',
  borderColor: '#35383F',
  inputFocusColor: '#FF4D6714',
  tranparent: '#00000000',
  darkBg: '#181A20',
  redColor: '#F75555',
  lightRed: '#FF5C74',
  lightGray: '#7575751F',
  orange: '#FB9400',
  blue: '#246BFD',
  gray: '#35383F99',
  yellow: '#FFD300',
  darkColor: '#1F222A',
  modalBg: '#00000099',
  darkGray: '#131313',
  slateGray: '#6C6D80',
};

export const colors = {
  light: {
    ...LightColor,
    ...commonColor,
  },

  dark: {
    ...DarkColor,
    ...commonColor,
  },
};
