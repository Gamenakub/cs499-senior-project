import type { PageServerLoad } from './$types';

interface Article {
  id: string;
  title: string;
  author: string;
  journal: string;
  year: number;
  abstract: string;
}

const ARTICLES: Article[] = [
  {
    id: '1',
    title: 'Impact of AI Integration in Modern Thai Agricultural Supply Chains',
    author: 'Somchai Pattana',
    journal: 'Thai Journal of Technology',
    year: 2024,
    abstract:
      'This study explores the recent shift towards automated logistics in Northern Thailand...'
  },
  {
    id: '2',
    title: "Digital Transformation in Bangkok's Financial Sector",
    author: 'Anong Siriwan',
    journal: 'Asian Economics Quarterly',
    year: 2023,
    abstract:
      'Since 2020, the adoption of mobile banking in Thailand has outpaced many regional competitors...'
  }
];

export const load: PageServerLoad = async () => {
  return {
    articles: ARTICLES,
    suggested: {
      broader: ['Computer Science', 'Information Technology', 'Digital Transformation'],
      narrower: [
        'Neural Networks',
        'Deep Learning',
        'Natural Language Processing',
        'Computer Vision'
      ],
      related: [
        'Artificial Intelligence',
        'Machine Learning',
        'Data Mining',
        'Software Engineering'
      ]
    }
  };
};