import type { PageLoad } from './$types';
import { getJournals } from '$lib/api/journals';

export const load: PageLoad = async () => {
  const journals = await getJournals();

  return {
    journals
  };
};
