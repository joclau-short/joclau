/**
 * Comparador de contas à ordem sem comissão de manutenção.
 * Cada linha tem de ter fonte. Atualizar `verificado` sempre que se revê.
 * Regra: se não está confirmado numa fonte, fica "Confirmar" — nunca inventar.
 */
export const VERIFICADO = '2026-11-29';

export type Conta = {
  id: string; // id da oferta em src/data/ofertas.ts
  nome: string;
  plano: string;
  tipo: string;
  manutencao: string;
  ibanPT: 'Sim' | 'Não' | 'Confirmar';
  cartaoFisico: string;
  levantamentos: string;
  destaque: string;
  atencao: string;
  ideal: string;
  fontes: { nome: string; url: string }[];
};

export const CONTAS: Conta[] = [
  {
    id: 'activobank',
    nome: 'ActivoBank',
    plano: 'Conta à ordem',
    tipo: 'Banco português (grupo Millennium bcp)',
    manutencao: '0 €',
    ibanPT: 'Sim',
    cartaoFisico: 'Débito sem custos',
    levantamentos: 'Rede Multibanco',
    destaque: 'Banco português 100% digital, com MB WAY e transferências nacionais sem custos',
    atencao: 'Algumas vantagens dependem de campanhas ou de domiciliar o ordenado. O preçário mudou a 1 de novembro de 2026: confirma antes de abrir.',
    ideal: 'Conta principal em Portugal, com ordenado e débitos diretos',
    fontes: [
      { nome: 'Rankia — Melhores bancos online em Portugal', url: 'https://www.rankia.pt/bancos/melhores-bancos-online-em-portugal/' },
      { nome: '4gnews — Bancos com conta a custo zero', url: 'https://4gnews.pt/ainda-pagas-manutencao-bancaria-estes-bancos-portugueses-permitem-ter-uma-conta-a-custo-zero/' },
    ],
  },
  {
    id: 'moey',
    nome: 'Moey!',
    plano: 'Conta Moey!',
    tipo: 'Banco digital português (Grupo Crédito Agrícola)',
    manutencao: '0 €',
    ibanPT: 'Sim',
    cartaoFisico: 'Primeiro cartão sem custos',
    levantamentos: 'Rede Multibanco',
    destaque: 'IBAN PT, MB WAY sem custos e cartões virtual e físico',
    atencao: 'Sem balcões próprios: o apoio é feito pela app.',
    ideal: 'Quem quer uma conta portuguesa só na app',
    fontes: [{ nome: 'Literacia Financeira — Revolut vs Moey em 2026', url: 'https://www.literaciafinanceira.pt/artigos/revolut-vs-moey' }],
  },
  {
    id: 'revolut',
    nome: 'Revolut',
    plano: 'Standard',
    tipo: 'Banco europeu com sucursal em Portugal',
    manutencao: '0 €',
    ibanPT: 'Sim',
    cartaoFisico: 'Grátis (paga-se a entrega)',
    levantamentos: 'Sem comissão em euros no EEE; noutros casos até 200 € ou 5 levantamentos por mês',
    destaque: 'Muito forte em pagamentos no estrangeiro, câmbios e contas partilhadas',
    atencao: 'Câmbios sem comissão adicional até 1000 € por mês no plano Standard e taxa extra ao fim de semana.',
    ideal: 'Viagens, compras online e dia a dia',
    fontes: [
      { nome: 'Revolut — Comissões Standard (Portugal)', url: 'https://cdn.revolut.com/terms_and_conditions/pdf/comiss_es_para_clientes_particulares_standard_8c859b1b_2.2.3_1787647528_pt.pdf' },
      { nome: 'Revolut — Comparação de planos', url: 'https://revolut.com/pt-PT/our-pricing-plans' },
    ],
  },
  {
    id: 'trade-republic',
    nome: 'Trade Republic',
    plano: 'Conta',
    tipo: 'Banco alemão com sucursal em Portugal',
    manutencao: '0 €',
    ibanPT: 'Sim',
    cartaoFisico: 'Confirmar',
    levantamentos: 'Sem comissão acima de 100 € (à data do anúncio)',
    destaque: 'Juros sobre o saldo e investimento na mesma app',
    atencao: 'As taxas de juro acompanham o BCE e mudam com frequência. Investir tem risco.',
    ideal: 'Quem quer pôr o saldo a render e investir',
    fontes: [{ nome: '4gnews — Trade Republic lança IBAN português', url: 'https://4gnews.pt/trade-republica-lanca-iban-portugues-e-juros-na-conta-a-ordem-que-vais-querer/' }],
  },
  {
    id: 'wise',
    nome: 'Wise',
    plano: 'Conta pessoal',
    tipo: 'Instituição de pagamento (não é banco)',
    manutencao: '0 €',
    ibanPT: 'Não',
    cartaoFisico: '7 € (pagamento único)',
    levantamentos: 'Até 250 € por mês grátis',
    destaque: 'Dados de conta em várias moedas e câmbio ao valor real',
    atencao: 'Não concede crédito e não substitui uma conta principal em Portugal.',
    ideal: 'Receber e enviar dinheiro noutras moedas',
    fontes: [
      { nome: 'Literacia Financeira — Análise à Wise em Portugal', url: 'https://www.literaciafinanceira.pt/artigos/analise-wise-portugal' },
      { nome: 'Wise — Cartão', url: 'https://wise.com/pt/card/' },
    ],
  },
  {
    id: 'n26',
    nome: 'N26',
    plano: 'Standard',
    tipo: 'Banco digital alemão',
    manutencao: '0 €',
    ibanPT: 'Não',
    cartaoFisico: 'Confirmar (envio pode ter custo)',
    levantamentos: '3 por mês grátis na zona euro',
    destaque: 'App muito simples e rápida',
    atencao: 'IBAN alemão e integração mais limitada com serviços portugueses como o MB WAY.',
    ideal: 'Segunda conta simples',
    fontes: [{ nome: 'Literacia Financeira — Contas sem comissões em 2026', url: 'https://www.literaciafinanceira.pt/artigos/contas-bancarias-sem-comissoes' }],
  },
];
