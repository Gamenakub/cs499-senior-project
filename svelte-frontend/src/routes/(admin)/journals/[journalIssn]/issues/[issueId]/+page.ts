import type { PageLoad } from './$types';
import { getJournalByIssn } from '$lib/api/journals';
import { getIssuesByJournalIssn } from '$lib/api/issues';
import { getArticlesByIssueId } from '$lib/api/articles';

export const load: PageLoad = async ({ params }) => {
  const journalIssn = params.journalIssn;
  const issueId = Number(params.issueId);

  const journal = await getJournalByIssn(journalIssn);

  const issues = await getIssuesByJournalIssn(journalIssn);
  const issue = issues.find((i) => i.id === issueId) ?? null;

  const articles = await getArticlesByIssueId(issueId);

  return {
    journal,
    issue,
    articles
  };
};
