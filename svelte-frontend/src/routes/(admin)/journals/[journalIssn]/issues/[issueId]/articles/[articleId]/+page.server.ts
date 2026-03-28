import type { PageServerLoad } from './$types';
import { getJournalByIssn } from '$lib/api/journals';
import { getIssuesByJournalIssn } from '$lib/api/issues';
import { getArticleById } from '$lib/api/articles';
import apiClient from '$lib/server/api-client.server';

export const load: PageServerLoad = async ({ params }) => {

    try {
        // const response = await apiClient.get('/artists');  // เรียกข้อมูลจาก API GET /api/artists
    
        // if (response.status === 200) {
        //     return {
		    //         artists: response.data.data,
		    //         pagination: response.data.meta
		    //     };
        // }

        const journalIssn = params.journalIssn;
        const issueId = Number(params.issueId);
        const articleId = Number(params.articleId);

        const journal = await getJournalByIssn(journalIssn);

        const issues = await getIssuesByJournalIssn(journalIssn);
        const issue = issues.find((i) => i.id === issueId) ?? null;

        const article = await getArticleById(articleId);

        if (!article) {
            throw new Error('Article not found');
        }

        return {
            journal,
            issue,
            article
        };
    } catch (err: any) {
        
    }
}
