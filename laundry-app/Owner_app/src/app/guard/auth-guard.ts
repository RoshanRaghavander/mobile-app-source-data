import { inject } from '@angular/core';
import { CanActivateFn } from '@angular/router';
import { UtilService } from '../services/util-service';

export const authGuard: CanActivateFn = (route, state) => {
  const util = inject(UtilService);
  const uid = localStorage.getItem('uid');
  if (uid && uid !== null && uid !== 'null') {
    return true;
  }
  util.navigateRoot('/login');
  return false;
};
