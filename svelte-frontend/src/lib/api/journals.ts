export type Journal = {
  issn: string;
  name_en: string;
  name_th: string;
  created_at: string;
  updated_at: string;
};

const mockJournals: Journal[] = [
  {
    issn: "1234-5678",
    name_en: "AI Research Journal",
    name_th: "วารสารวิจัยปัญญาประดิษฐ์",
    created_at: "2023-01-01",
    updated_at: "2024-01-01"
  },
  {
    issn: "8765-4321",
    name_en: "Computer Science Review",
    name_th: "วารสารทบทวนวิทยาการคอมพิวเตอร์",
    created_at: "2023-02-01",
    updated_at: "2024-02-01"
  }
];

export async function getJournals(): Promise<Journal[]> {
  return mockJournals;
}

export async function getJournalByIssn(
  issn: string
): Promise<Journal | undefined> {
  return mockJournals.find((j) => j.issn === issn);
}
