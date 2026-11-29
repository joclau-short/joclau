/**
 * Registo central de links de saída (afiliados e sites oficiais).
 *
 * Cada oferta gera uma página /ir/<id>/ que redireciona para o parceiro
 * (noindex e bloqueada no robots.txt). Nos artigos usa-se sempre o
 * link /ir/<id>/, nunca o URL do parceiro diretamente. Quando um
 * programa for aprovado, troca-se o URL aqui e todo o site fica atualizado.
 *
 * `aprovado: false` = ainda sem link de afiliado (aponta para o site oficial).
 * `url: ''` = ainda sem URL; a página /ir/ manda o visitante para o hub do segmento.
 */
export type Oferta = {
  id: string;
  marca: string;
  segmento: string;
  rede: 'Tradedoubler' | 'Awin' | 'Impact' | 'Direto' | 'Por definir' | 'Sem programa';
  url: string;
  aprovado: boolean;
};

export const OFERTAS: Oferta[] = [
  { id: 'cofidis-seguros', marca: 'Cofidis Seguros', segmento: 'financas', rede: 'Tradedoubler', url: 'https://www.cofidis.pt/', aprovado: false },
  { id: 'cofidis-credito', marca: 'Cofidis Crédito', segmento: 'financas', rede: 'Tradedoubler', url: 'https://www.cofidis.pt/', aprovado: false },
  { id: 'revolut', marca: 'Revolut', segmento: 'financas', rede: 'Por definir', url: 'https://www.revolut.com/pt-PT/', aprovado: false },
  { id: 'revolut-business', marca: 'Revolut Business', segmento: 'financas', rede: 'Por definir', url: 'https://www.revolut.com/pt-PT/business/', aprovado: false },
  { id: 'trade-republic', marca: 'Trade Republic', segmento: 'financas', rede: 'Por definir', url: 'https://traderepublic.com/pt-pt', aprovado: false },
  { id: 'activobank', marca: 'ActivoBank', segmento: 'financas', rede: 'Sem programa', url: 'https://www.activobank.pt/', aprovado: false },
  { id: 'moey', marca: 'Moey!', segmento: 'financas', rede: 'Sem programa', url: 'https://www.moey.pt/', aprovado: false },
  { id: 'wise', marca: 'Wise', segmento: 'financas', rede: 'Por definir', url: 'https://wise.com/pt/', aprovado: false },
  { id: 'n26', marca: 'N26', segmento: 'financas', rede: 'Por definir', url: 'https://n26.com/pt-pt', aprovado: false },
  { id: 'iati-seguros', marca: 'IATI Seguros', segmento: 'viagens', rede: 'Tradedoubler', url: '', aprovado: false },
  { id: 'allianz-travel', marca: 'Allianz Travel', segmento: 'viagens', rede: 'Awin', url: '', aprovado: false },
  { id: 'getyourguide', marca: 'GetYourGuide', segmento: 'viagens', rede: 'Tradedoubler', url: 'https://www.getyourguide.pt/', aprovado: false },
];

export const ofertaPorId = (id: string) => OFERTAS.find((o) => o.id === id);
