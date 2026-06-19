import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';

export const locationGuard: CanActivateFn = (route, state) => {
  const router = inject(Router);
  const location = localStorage.getItem('location');
  if (location && location !== 'null') {
    return true;
  }
  router.navigate(['/location']);
  return false;
};
