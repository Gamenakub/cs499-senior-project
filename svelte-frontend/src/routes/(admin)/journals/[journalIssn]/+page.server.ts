import { getJournalByIssn } from '$lib/api/journals';
import { getIssuesByJournalIssn } from '$lib/api/issues';

import type { PageServerLoad } from './$types';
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
        
        const journal = await getJournalByIssn(journalIssn);
        const issues = await getIssuesByJournalIssn(journalIssn);
        
        return {
            journal,
            issues
        };
    } catch (err: any) {
        
    }
}
