import type { PageServerLoad } from './$types'

const ARTICLES = [
  {
    id: "1",
    title: "Impact of AI Integration in Modern Thai Agricultural Supply Chains",
    authors: ["Somchai Pattana"],
    journal: "Thai Journal of Technology",
    year: 2024,
    doi: "10.1234/ai.2024.001",
    keywords: ["AI", "Supply Chain", "Agriculture"],
    abstract:
      "This study explores the recent shift towards automated logistics in Northern Thailand...",
    url: "https://example.com/article.pdf"
  },
  {
    id: "2",
    title: "Digital Transformation in Bangkok's Financial Sector",
    authors: ["Anong Siriwan"],
    journal: "Asian Economics Quarterly",
    year: 2023,
    doi: "10.1234/fin.2023.002",
    keywords: ["FinTech", "Digital Banking"],
    abstract:
      "Since 2020, the adoption of mobile banking in Thailand has outpaced many regional competitors...",
    url: "https://example.com/article2.pdf"
  }
]

export const load: PageServerLoad = async ({ params }) => {

  const article = ARTICLES.find(a => a.id === params.id)

  if (!article) {
    return {
      status: 404
    }
  }

  return {
    article
  }

}