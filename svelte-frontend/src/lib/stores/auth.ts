import { writable } from 'svelte/store';
import { browser } from '$app/environment';

function createAuth() {
  const { subscribe, set } = writable<boolean>(false);

  return {
    subscribe,
    login: () => {
      if (browser) {
        localStorage.setItem('admin', '1');
      }
      set(true);
    },
    logout: () => {
      if (browser) {
        localStorage.removeItem('admin');
      }
      set(false);
    },
    init: () => {
      if (browser) {
        set(localStorage.getItem('admin') === '1');
      }
    }
  };
}

export const auth = createAuth();
