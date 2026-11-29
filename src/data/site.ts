export const SITE = {
  nome: 'Joclau',
  url: 'https://joclau.com',
  slogan: 'Compara, escolhe e poupa',
  descricao:
    'Comparadores, guias e calculadoras gratuitas para escolher melhor contas bancárias, seguros, energia, tecnologia, viagens e mobilidade em Portugal.',
  idioma: 'pt-PT',
  email: 'geral@joclau.com',
  responsavel: 'Cláudio Couto',
  responsavelBio:
    'Fundador e editor do Joclau, a partir do Norte de Portugal. Escreve sobre finanças pessoais, seguros e mobilidade com foco em contas feitas, custos reais e fontes oficiais.',
};

export type Segmento = {
  slug: string;
  nome: string;
  curto: string;
  descricao: string;
  cor: string;
  icone: string;
};

/** Os hubs do site. A ordem aqui é a ordem do menu. */
export const SEGMENTOS: Segmento[] = [
  {
    slug: 'financas',
    nome: 'Finanças e Seguros',
    curto: 'Finanças',
    descricao: 'Contas bancárias, cartões, crédito, poupança e seguros explicados sem letra miudinha.',
    cor: '#1d4ed8',
    icone: 'landmark',
  },
  {
    slug: 'casa',
    nome: 'Casa e Energia',
    curto: 'Casa',
    descricao: 'Luz, gás, internet e eletrodomésticos: tudo o que pesa na fatura da casa.',
    cor: '#d97706',
    icone: 'house',
  },
  {
    slug: 'auto',
    nome: 'Auto e Mobilidade',
    curto: 'Auto',
    descricao: 'Seguro automóvel, combustível, elétricos e TVDE, com contas feitas.',
    cor: '#dc2626',
    icone: 'car',
  },
  {
    slug: 'tecnologia',
    nome: 'Tecnologia',
    curto: 'Tecnologia',
    descricao: 'Telemóveis, computadores e gadgets: o que vale a pena e os teus direitos.',
    cor: '#7c3aed',
    icone: 'laptop',
  },
  {
    slug: 'viagens',
    nome: 'Viagens',
    curto: 'Viagens',
    descricao: 'Seguros, direitos de passageiro e dicas para viajar sem pagar a mais.',
    cor: '#0891b2',
    icone: 'plane',
  },
];

export const segmentoPorSlug = (slug: string) => SEGMENTOS.find((s) => s.slug === slug);

/** Chamada para ação na lateral dos artigos, por tema. */
export const CTA_POR_SEGMENTO: Record<string, { titulo: string; texto: string; url: string; botao: string }> = {
  financas: { titulo: 'Compara contas lado a lado', texto: 'Comissões, IBAN português, cartão e levantamentos de 6 contas, com fontes.', url: '/comparadores/contas-bancarias/', botao: 'Comparar contas' },
  casa: { titulo: 'Quanto gasta cada aparelho?', texto: 'Calcula o custo de cada eletrodoméstico por mês e por ano.', url: '/ferramentas/consumo-eletrodomesticos/', botao: 'Calcular consumo' },
  auto: { titulo: 'Elétrico ou combustão?', texto: 'Compara o custo por km e vê quanto poupavas por ano.', url: '/ferramentas/custo-por-km/', botao: 'Calcular custo por km' },
  tecnologia: { titulo: 'Equipamento avariado?', texto: 'Os bens novos têm 3 anos de garantia. Vê o que podes exigir à loja.', url: '/tecnologia/garantia-tres-anos-direitos/', botao: 'Ver os teus direitos' },
  viagens: { titulo: 'Voo atrasado ou cancelado?', texto: 'Podes ter direito a uma indemnização entre 250 € e 600 €.', url: '/viagens/voo-atrasado-cancelado-direitos/', botao: 'Ver os teus direitos' },
};
