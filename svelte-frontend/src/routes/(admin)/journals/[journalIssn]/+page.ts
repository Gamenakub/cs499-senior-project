import type { PageLoad } from './issues/$types';
import { getJournalByIssn } from '$lib/api/journals';
import { getIssuesByJournalIssn } from '$lib/api/issues';

export const load: PageLoad = async ({ params }) => {
  const journalIssn = params.journalIssn;

  const journal = await getJournalByIssn(journalIssn);
  const issues = await getIssuesByJournalIssn(journalIssn);

  return {
    journal,
    issues
  };
};
