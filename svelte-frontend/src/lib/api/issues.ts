export type Issue = {
  id: number;
  journal_issn: string;
  issue_en: string;
  issue_th: string;
  published_at: string;
  updated_at: string;
};

const mockIssues: Issue[] = [
  {
    id: 1,
    journal_issn: "1234-5678",
    issue_en: "Artificial Intelligence in Healthcare",
    issue_th: "ปัญญาประดิษฐ์ในระบบสาธารณสุข",
    published_at: "2023-06-01",
    updated_at: "2024-01-15"
  },
  {
    id: 2,
    journal_issn: "1234-5678",
    issue_en: "Machine Learning Applications",
    issue_th: "การประยุกต์ใช้แมชชีนเลิร์นนิง",
    published_at: "2024-02-10",
    updated_at: "2024-02-20"
  },
  {
    id: 3,
    journal_issn: "8765-4321",
    issue_en: "Distributed Systems Review",
    issue_th: "การทบทวนระบบกระจาย",
    published_at: "2024-01-05",
    updated_at: "2024-01-30"
  }
];

export async function getIssuesByJournalIssn(
  journalIssn: string
): Promise<Issue[]> {
  return mockIssues.filter((i) => i.journal_issn === journalIssn);
}
