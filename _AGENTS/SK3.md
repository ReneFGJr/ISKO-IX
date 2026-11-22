# PROMPT COMPLETO DE VIBE CODING
# Ferramenta “Planeje sua viagem para o IX ISKO Brasil 2027”

## 1. CONTEXTO DO PROJETO

Implementar no site oficial do IX ISKO Brasil 2027 uma ferramenta interativa de planejamento de viagens destinada aos participantes do congresso.

*Site:* https://isko.org.br/isko2027/public/index.php

*Evento:* IX ISKO Brasil 2027

*Cidade:* São Carlos, São Paulo, Brasil.

*Local:* Universidade Federal de São Carlos (UFSCar) — Campus São Carlos.

A ferramenta deverá permitir que participantes provenientes de qualquer cidade do Brasil identifiquem alternativas de deslocamento, comparem modalidades de transporte, consultem rotas e simulem despesas individuais e compartilhadas.

O sistema deverá ser responsivo, acessível e visualmente integrado ao site.

### Diretriz fundamental

Antes de iniciar a implementação, examine a arquitetura e o código existentes, identificando as tecnologias utilizadas, a estrutura das páginas, os componentes de navegação, os estilos e as dependências.

Não suponha que o site utiliza determinada tecnologia. Adapte a implementação ao ambiente efetivamente encontrado.

Não recrie o site, não altere sua identidade visual, não remova funcionalidades e não modifique conteúdos não relacionados à ferramenta.

---

## 2. LOCALIZAÇÃO E ESTRUTURA DA FERRAMENTA

Integrar a ferramenta à página existente *“O evento”, criando ou reutilizando uma subárea intitulada *“Como chegar”**.

A estrutura de navegação deverá seguir a hierarquia:

*O evento → Como chegar → Planeje sua viagem*

Dentro da ferramenta, organizar as funcionalidades nas seguintes seções:

1. Origem da viagem
2. Opções de transporte
3. Aeroportos próximos
4. Transporte rodoviário
5. Aluguel de carro
6. Simulador de custo por pessoa
7. Como chegar à UFSCar
8. Mapas e trajetos
9. Links úteis

Essas seções podem ser apresentadas em abas, cartões ou blocos expansíveis, conforme a arquitetura visual existente.

### Regras de integração

- Não criar um novo item no menu principal.
- Não criar uma página independente fora da estrutura “O evento”.
- Reutilizar a área “Como chegar”, caso já exista.
- Evitar a duplicação de conteúdos.
- Preservar menus, links, cabeçalho e rodapé.
- Criar uma âncora ou URL direta e estável para compartilhar a ferramenta.
- Garantir que os usuários possam retornar facilmente às demais seções de “O evento”.

---

## 3. APRESENTAÇÃO DA FERRAMENTA

Título principal:

*Planeje sua viagem para o IX ISKO Brasil 2027*

Subtítulo:

Saiba como chegar à Universidade Federal de São Carlos (UFSCar), partindo de qualquer região do Brasil. Compare opções de transporte, consulte trajetos e estime os custos de sua viagem.

Apresentar uma interface organizada em etapas.

### Etapa 1 — Selecione sua origem

Criar três campos dependentes:

*Região de origem*
- Norte
- Nordeste
- Centro-Oeste
- Sudeste
- Sul

*Estado de origem*
- Listar dinamicamente os estados pertencentes à região selecionada.
- Incluir o Distrito Federal.

*Cidade de origem*
- Permitir pesquisa e seleção de municípios brasileiros.
- Utilizar preferencialmente a API de Localidades do IBGE ou uma base oficial equivalente.
- Filtrar os municípios conforme o estado selecionado.
- Permitir busca por digitação.
- Tratar problemas de conexão com a fonte de dados.

Adicionar o botão principal:

*Encontrar opções de viagem*

Ao selecionar a origem, o sistema deverá gerar orientações personalizadas sem recarregar a página.

---

## 4. IDENTIFICAÇÃO DAS MELHORES ALTERNATIVAS

A ferramenta deverá avaliar três modalidades principais:

- Avião combinado com transporte terrestre.
- Ônibus rodoviário.
- Automóvel próprio ou alugado.

As recomendações deverão considerar o município de origem, a região geográfica, a proximidade dos aeroportos, a distância até São Carlos e a viabilidade das conexões terrestres.

Não recomendar automaticamente um avião para cidades próximas de São Carlos.

Não apresentar uma alternativa como a mais rápida ou econômica sem dados suficientes para demonstrar essa conclusão.

### Recomendações iniciais por região

*Região Sul*

Para municípios do Rio Grande do Sul, Santa Catarina e Paraná, sugerir a pesquisa de voos para Campinas/Viracopos e comparar com Congonhas.

Considerar viagens terrestres para origens onde essa modalidade seja competitiva.

*Região Sudeste*

Para municípios de São Paulo, Rio de Janeiro, Minas Gerais e Espírito Santo, avaliar inicialmente a viabilidade de transporte rodoviário ou carro.

Para origens distantes, sugerir a comparação de voos para Campinas, Congonhas e outros aeroportos pertinentes.

*Região Centro-Oeste*

Para Goiás, Mato Grosso, Mato Grosso do Sul e Distrito Federal, apresentar a pesquisa de voos para Campinas, Guarulhos, Congonhas e Ribeirão Preto.

Considerar também alternativas rodoviárias.

*Região Nordeste*

Para os nove estados nordestinos, recomendar a pesquisa de voos para Campinas e Guarulhos, com conexões quando necessárias.

Apresentar Congonhas ou Ribeirão Preto como alternativas quando houver itinerários convenientes.

*Região Norte*

Para os sete estados da Região Norte, sugerir a pesquisa de conexões aéreas para Campinas e Guarulhos.

Avaliar outras alternativas conforme o município de origem.

Todas essas recomendações são regras iniciais de orientação, não resultados de disponibilidade em tempo real.

---

## 5. AEROPORTOS DE REFERÊNCIA

Considerar quatro aeroportos principais:

| Aeroporto | Código IATA | Distância indicativa até São Carlos |
|---|---|---|
| Campinas — Viracopos | VCP | 140–160 km |
| Ribeirão Preto — Leite Lopes | RAO | 100–110 km |
| São Paulo — Congonhas | CGH | 230–250 km |
| São Paulo — Guarulhos | GRU | 260–280 km |

Utilizar esses valores somente como referências iniciais.

Para cálculos efetivos, utilizar distâncias rodoviárias verificadas e o destino específico.

### Cartão de cada aeroporto

Apresentar:

- Nome completo.
- Sigla IATA.
- Cidade.
- Distância aproximada até a UFSCar.
- Tempo estimado de viagem terrestre.
- Alternativas de transporte até São Carlos.
- Possibilidade de aluguel de carro.
- Botão para consultar voos.
- Botão para visualizar a rota até a universidade.

A ferramenta deverá permitir comparar diferentes aeroportos.

### Pesquisa de passagens aéreas

Incluir links para:

- Google Flights — https://www.google.com/travel/flights
- Azul — https://www.voeazul.com.br
- LATAM — https://www.latamairlines.com
- GOL — https://www.voegol.com.br

Quando tecnicamente possível, permitir a abertura da pesquisa com origem, destino e datas previamente definidos, usando apenas parâmetros oficialmente suportados.

Não inventar voos, horários, preços ou disponibilidade.

---

## 6. TRANSPORTE RODOVIÁRIO

Criar uma seção denominada:

*Chegando de ônibus*

A ferramenta deverá apresentar alternativas rodoviárias, especialmente para municípios próximos ou com boas conexões com São Carlos.

Considerar como pontos de conexão:

- Terminal Rodoviário de Campinas.
- Terminal Rodoviário de Ribeirão Preto.
- Terminal Rodoviário do Tietê, em São Paulo.
- Terminal Rodoviário de Araraquara.
- Terminal Rodoviário de São Carlos.

### Informações por trajeto

Apresentar:

- Cidade de embarque.
- Rodoviária de origem, quando conhecida.
- Cidade ou terminal de conexão.
- Rodoviária de São Carlos como ponto de chegada.
- Duração aproximada, quando disponível.
- Necessidade de conexões.
- Link para pesquisa de passagens.
- Orientação sobre como seguir da rodoviária até a UFSCar.

Incluir links para:

- ClickBus — https://www.clickbus.com.br
- Viação Cometa — https://www.viacaocometa.com.br

Apresentar empresas como alternativas de pesquisa, verificando a existência de operação para o trajeto selecionado.

Não apresentar horários ou tarifas sem consulta atualizada.

---

## 7. ALUGUEL DE CARRO

Criar a seção:

*Prefere alugar um carro?*

Texto introdutório:

O aluguel de automóveis pode oferecer maior flexibilidade de deslocamento entre o aeroporto, a hospedagem e a UFSCar. Compartilhar um veículo com outros participantes também pode reduzir os custos individuais da viagem.

### Funcionalidades

Permitir que o participante selecione o local de retirada do veículo:

- Aeroporto de Viracopos.
- Aeroporto de Ribeirão Preto.
- Aeroporto de Congonhas.
- Aeroporto de Guarulhos.
- Outra cidade ou endereço informado.

Apresentar:

- Distância rodoviária até a UFSCar.
- Tempo aproximado de percurso.
- Estimativa de combustível.
- Custos de pedágios, quando conhecidos.
- Opções para pesquisa de locadoras.
- Link para navegação no Google Maps.

### Locadoras para consulta

- Localiza — https://www.localiza.com
- Movida — https://www.movida.com.br
- Unidas — https://www.unidas.com.br

Verificar a existência de unidades de retirada nos locais indicados.

Não afirmar disponibilidade, preço, categoria de veículo ou horário de funcionamento sem verificação.

Incluir os botões:

*Pesquisar aluguel de carro*

*Ver rota até a UFSCar*

*Simular custo por pessoa*

---

## 8. SIMULADOR INTERATIVO DE CUSTOS

Dentro da seção de aluguel de carro, criar um simulador expansível com o título:

*Simule o custo do aluguel por pessoa*

Subtítulo:

Calcule quanto custaria alugar um carro e dividir as despesas com outros participantes do IX ISKO Brasil 2027.

O simulador deverá apresentar campos editáveis e resultados atualizados automaticamente.

### 8.1. Informações da viagem

Campos:

- Local de retirada do veículo.
- Local de devolução do veículo.
- Data e hora da retirada.
- Data e hora da devolução.
- Número de diárias.
- Tipo de viagem: somente ida ou ida e volta.
- Categoria ou capacidade do veículo.
- Número de participantes.

A quantidade de participantes deverá variar de 1 até a capacidade permitida do veículo.

Calcular automaticamente as diárias conforme o período informado, quando aplicável, permitindo ajuste de acordo com a cotação da locadora.

Alertar que devoluções em locais distintos podem gerar taxas adicionais.

### 8.2. Despesas do aluguel

Campos monetários:

- Valor da diária (R$).
- Número de diárias.
- Seguros adicionais (R$).
- Taxas da locadora (R$).
- Taxa de devolução em outra cidade (R$), quando aplicável.
- Estacionamento (R$).
- Outras despesas (R$).

### 8.3. Despesas de deslocamento

Campos:

- Distância rodoviária em quilômetros.
- Tipo de percurso: ida ou ida e volta.
- Consumo médio do automóvel, em km/l.
- Preço do combustível, em R$/litro.
- Valor dos pedágios.
- Distância adicional de deslocamentos locais.

Permitir edição manual dos valores.

Caso a distância seja preenchida automaticamente, identificar sua fonte e informar que se trata de uma estimativa.

### 8.4. Fórmulas

*Custo do aluguel*

Aluguel = diária × número de diárias

*Custo do combustível*

Combustível = (distância total ÷ consumo médio) × preço por litro

*Custo total*

Total = aluguel + combustível + pedágios + seguros + taxas + estacionamento + outras despesas

*Custo individual*

Custo por pessoa = total ÷ número de participantes

Em viagens de ida e volta, calcular adequadamente a quilometragem dos dois trajetos.

Não duplicar automaticamente despesas fixas.

Impedir valores negativos, divisão por zero ou quantidades de participantes incompatíveis com a capacidade do veículo.

### 8.5. Resultados apresentados

Criar um painel denominado:

*Estimativa de custos da sua viagem*

Apresentar em destaque:

*Custo total estimado: R$ ...*

*Custo estimado por pessoa: R$ ...*

Abaixo, discriminar:

- Aluguel.
- Combustível.
- Pedágios.
- Seguros e taxas.
- Estacionamento.
- Despesas adicionais.
- Quantidade de participantes.

Todos os valores deverão ser apresentados no formato monetário brasileiro.

### 8.6. Comparação por número de participantes

Criar uma tabela ou gráfico dinâmico para demonstrar como o custo individual varia de acordo com o tamanho do grupo.

Exibir resultados para 1, 2, 3, 4 ou mais pessoas, respeitando a lotação do veículo.

Os resultados deverão ser recalculados automaticamente quando o usuário modificar os campos.

### 8.7. Botões

Adicionar:

- *Calcular custo por pessoa*
- *Limpar simulação*
- *Copiar resultado*
- *Pesquisar locadoras*
- *Ver trajeto no mapa*

O botão “Copiar resultado” deverá produzir um resumo textual contendo todos os custos e o valor individual.

Adicionar o aviso:

Esta simulação é apenas uma estimativa. Tarifas, combustível, pedágios e condições de aluguel deverão ser confirmados antes da contratação.

Não utilizar preços fictícios como se fossem cotações reais.

---

## 9. COMO CHEGAR À UFSCAR — LOCAL DO EVENTO

Criar uma seção destacada:

*Como chegar à UFSCar*

Identificação:

*Universidade Federal de São Carlos (UFSCar)*

Campus São Carlos

Rodovia Washington Luís (SP-310), km 235.

São Carlos — SP.

CEP 13565-905.

### 9.1. Destino final

O sistema deverá considerar a UFSCar como destino final de todas as opções de viagem.

Exemplo:

Porto Alegre → Aeroporto de Viracopos → São Carlos → UFSCar.

Outro exemplo:

Belo Horizonte → Rodoviária de São Carlos → UFSCar.

Outro exemplo:

Recife → Aeroporto de Guarulhos → Retirada de carro alugado → UFSCar.

Não encerrar as instruções simplesmente na chegada à cidade.

### 9.2. Entradas da universidade

Informar:

*Acesso Sul*

Rodovia Washington Luís (SP-310), km 235.

*Acesso Norte*

Rodovia Engenheiro Thales de Lorena Peixoto Júnior (SP-318), km 238.

As entradas deverão ser representadas no mapa quando suas localizações forem verificadas.

Não recomendar uma entrada específica sem considerar o prédio do congresso e eventuais restrições de acesso.

### 9.3. Transporte público urbano

Criar um cartão:

*Chegando à UFSCar de ônibus urbano*

Apresentar informações sobre as linhas que atendem à universidade.

Utilizar como referências a verificar:

- Linha 01 — Pacaembu × UFSCar (Área Sul), via Bela Vista.
- Linha 53 — Jóquei Clube × Maria Stella Fagá, via UFSCar.
- Linha 64 — Estação Norte × UFSCar (USE).

Verificar se essas linhas e itinerários permanecem ativos antes de publicá-los.

Quando disponíveis, apresentar:

- Ponto de embarque próximo da Rodoviária de São Carlos.
- Linha recomendada.
- Ponto de desembarque no campus.
- Tempo aproximado do trajeto.
- Link para horários oficiais.

Não inventar horários, tarifas ou frequências.

### 9.4. Circular interno da UFSCar

Criar uma subseção:

*Deslocamento dentro do campus*

Informar a possibilidade de transporte circular interno, desde que o serviço esteja confirmado para as datas do evento.

A UFSCar possui referência institucional à Linha 70 — Circular UFSCar.

Caso esteja em funcionamento, apresentar seu percurso e os pontos próximos ao local do congresso.

Não garantir funcionamento durante o evento sem confirmação.

### 9.5. Táxi e aplicativos

Criar um cartão:

*Táxi ou transporte por aplicativo*

Permitir consultar rotas com origem em:

- Rodoviária de São Carlos.
- Centro da cidade.
- Hotel informado pelo participante.
- Aeroportos selecionados.
- Outros pontos definidos pelo usuário.

Adicionar botão:

*Traçar rota até a UFSCar*

Não inventar preços ou garantir disponibilidade de transporte por aplicativo.

### 9.6. Carro próprio ou alugado

Integrar o acesso à UFSCar com o simulador de aluguel.

Permitir traçar rotas a partir dos quatro aeroportos e da hospedagem.

Informar sobre estacionamento apenas mediante confirmação das áreas disponíveis e das normas da universidade.

### 9.7. Local específico do congresso

Criar uma configuração administrativa para registrar:

- Nome do prédio.
- Auditório ou sala principal.
- Entrada recomendada.
- Coordenadas verificadas.
- Ponto de desembarque.
- Referência ao estacionamento.
- Observações de acessibilidade.

Enquanto o local interno não estiver confirmado, utilizar o Campus São Carlos como referência, sem inventar um prédio ou auditório.

---

## 10. DESLOCAMENTOS ENTRE HOSPEDAGEM E UFSCAR

Adicionar uma funcionalidade opcional denominada:

*Como chegar do seu hotel ao evento*

Permitir que o participante informe o nome ou endereço da hospedagem.

Apresentar opções de trajeto:

- Caminhada, quando viável.
- Ônibus urbano.
- Táxi ou aplicativo.
- Carro próprio ou alugado.

Incluir um botão para abrir a rota no Google Maps.

O endereço da hospedagem deverá ser utilizado somente para montar a consulta de rota, sem armazenamento permanente.

Não apresentar estimativas de tempo de caminhada, distância ou custo sem dados adequados.

---

## 11. INTEGRAR OS DESLOCAMENTOS LOCAIS AO SIMULADOR

Adicionar ao simulador de aluguel de carro uma opção:

*Incluir deslocamentos entre a hospedagem e a UFSCar*

Campos adicionais:

- Distância de ida entre hospedagem e campus.
- Número de dias do congresso.
- Número de viagens de ida e volta.
- Despesas adicionais de estacionamento.
- Outros deslocamentos locais, quando aplicável.

Incorporar esses valores ao cálculo total.

Exemplo:

Aeroporto → São Carlos → Hotel → UFSCar → Hotel → Aeroporto.

Separar as despesas em:

1. Deslocamento entre aeroporto e São Carlos.
2. Deslocamentos locais durante o congresso.
3. Retorno ao aeroporto.

Evitar contabilizar duas vezes os mesmos trechos ou custos.

Atualizar o custo por pessoa automaticamente.

---

## 12. MAPA INTERATIVO

Criar um mapa dentro da ferramenta utilizando Google Maps, OpenStreetMap ou tecnologia compatível com o site.

O mapa deverá incluir:

*Aeroportos*
- Viracopos.
- Ribeirão Preto.
- Congonhas.
- Guarulhos.

*Pontos rodoviários*
- Rodoviária de Campinas.
- Rodoviária de Ribeirão Preto.
- Terminal Rodoviário do Tietê.
- Rodoviária de Araraquara.
- Rodoviária de São Carlos.

*Destino*
- UFSCar — Campus São Carlos.
- Acesso Sul.
- Acesso Norte.
- Prédio do congresso, quando confirmado.

### Interatividade

Permitir:

- Selecionar o aeroporto de chegada.
- Visualizar a localização da UFSCar.
- Consultar a rota rodoviária.
- Abrir instruções no Google Maps.
- Selecionar a rodoviária de chegada.
- Consultar a rota desde a hospedagem.
- Alternar entre deslocamento de carro e outras modalidades disponíveis.

Não utilizar coordenadas fictícias.

Caso não exista integração com uma API de mapas, oferecer links externos funcionais, sem comprometer a ferramenta.

### Mapa oficial da UFSCar

Incluir link para:

https://www.orbis.ufscar.br/pt-br/mapa-campus-sao-carlos

Botão:

*Consultar mapa do campus*

---

## 13. COMPARAÇÃO DE ALTERNATIVAS

Criar uma seção denominada:

*Compare suas opções de viagem*

Quando houver dados suficientes, apresentar uma tabela com:

| Modalidade | Custo estimado | Tempo estimado | Observações |
|---|---|---|---|
| Avião + ônibus | Conforme consulta | Conforme rota | Pode exigir conexão |
| Ônibus rodoviário | Conforme consulta | Conforme rota | Pode exigir transferência |
| Avião + carro alugado | Conforme simulação | Conforme rota | Permite dividir despesas |
| Carro próprio | Conforme simulação | Conforme rota | Inclui combustível e pedágios |

Não preencher preços ou tempos arbitrários.

Caso somente parte dos dados esteja disponível, exibir claramente quais valores foram calculados e quais dependem de consulta externa.

Evitar classificar uma opção como a melhor apenas por critérios regionais genéricos.

Permitir ao participante comparar:

- Menor custo conhecido.
- Menor duração conhecida.
- Menor número de conexões conhecidas.
- Flexibilidade de deslocamento.
- Possibilidade de compartilhar despesas.

---

## 14. TRANSPORTE COMPARTILHADO E TRASLADOS

Criar uma seção informativa denominada:

*Transporte compartilhado*

Apresentar possibilidades de:

- Compartilhamento de carro alugado.
- Compartilhamento de táxi ou transporte por aplicativo.
- Traslados contratados coletivamente.
- Traslado oficial do congresso, caso confirmado.

Caso a organização disponibilize traslado oficial, permitir informar:

- Aeroporto ou ponto de embarque.
- Datas.
- Horários.
- Local de desembarque.
- Valor, quando aplicável.
- Procedimentos de reserva.

Não anunciar serviços que ainda não estejam confirmados.

Não criar automaticamente sistemas públicos de caronas, cadastros de passageiros ou compartilhamento de dados pessoais.

---

## 15. RESUMO PERSONALIZADO DA VIAGEM

Ao final do planejamento, apresentar uma seção:

*Seu roteiro para o IX ISKO Brasil 2027*

O resumo deverá reunir:

- Município e estado de origem.
- Modalidade de transporte escolhida.
- Aeroporto de chegada, quando aplicável.
- Rodoviária de conexão, quando aplicável.
- Meio de transporte até São Carlos.
- Meio de transporte até a UFSCar.
- Localização do campus.
- Estimativa de custo, quando disponível.
- Estimativa de custo por pessoa, quando utilizada.
- Links para mapas e serviços de transporte.

Adicionar os botões:

*Copiar roteiro*

*Imprimir roteiro*

*Recomeçar planejamento*

Opcionalmente, permitir gerar um PDF do roteiro utilizando os recursos já disponíveis no site.

Não armazenar os dados do participante sem necessidade.

---

## 16. LINKS ÚTEIS

Criar uma área organizada de links externos.

### Passagens aéreas

Google Flights:
https://www.google.com/travel/flights

Azul:
https://www.voeazul.com.br

LATAM:
https://www.latamairlines.com

GOL:
https://www.voegol.com.br

### Transporte rodoviário

ClickBus:
https://www.clickbus.com.br

Viação Cometa:
https://www.viacaocometa.com.br

### Aluguel de veículos

Localiza:
https://www.localiza.com

Movida:
https://www.movida.com.br

Unidas:
https://www.unidas.com.br

### Mapas

Google Maps:
https://www.google.com/maps

Mapa oficial da UFSCar:
https://www.orbis.ufscar.br/pt-br/mapa-campus-sao-carlos

Todos os links devem ser verificados e abertos de maneira segura.

---

## 17. IDENTIDADE VISUAL

A ferramenta deverá seguir rigorosamente a identidade visual do IX ISKO Brasil 2027.

Reutilizar:

- Paleta de cores existente.
- Tipografia do site.
- Estilos de botões.
- Espaçamento entre elementos.
- Bordas e cartões.
- Padrões de títulos e subtítulos.
- Estilo de ícones, quando disponível.

Evitar uma interface que pareça pertencer a outro site.

### Responsividade

*Desktop:* apresentar campos e cartões organizados em colunas, quando adequado.

*Tablet:* reorganizar automaticamente a estrutura.

*Celular:* utilizar coluna única, campos amplos, botões acessíveis e cartões expansíveis.

Manter o mapa funcional em telas pequenas.

---

## 18. ACESSIBILIDADE

Implementar a ferramenta conforme as diretrizes WCAG 2.2, nível AA, sempre que aplicáveis.

Garantir:

- Navegação completa por teclado.
- Foco visível.
- Contraste adequado.
- Identificação acessível dos campos.
- Mensagens de validação compreensíveis.
- Resultados dinâmicos comunicados a leitores de tela.
- Botões com nomes acessíveis.
- Compatibilidade com dispositivos móveis.
- Alternativa textual para informações apresentadas exclusivamente em mapas.

Não depender apenas de cores para transmitir informações.

---

## 19. REQUISITOS TÉCNICOS E SEGURANÇA

Utilizar preferencialmente as tecnologias e dependências já presentes no projeto.

### Organização

Separar:

- Dados de aeroportos.
- Dados de rodoviárias.
- Regras de recomendação.
- Fórmulas de cálculo.
- Componentes de interface.
- Integrações com mapas.
- Configurações administrativas.

### Segurança

- Validar entradas.
- Evitar injeção de código.
- Utilizar URLs externas seguras.
- Não expor chaves privadas de APIs.
- Não criar armazenamento desnecessário de dados pessoais.
- Respeitar as regras de privacidade e a LGPD.
- Utilizar tratamento apropriado de erros.

### APIs externas

Verificar as condições de utilização das APIs de localidades, mapas, rotas e outros serviços.

Não presumir que serviços externos sejam gratuitos ou permitam consultas ilimitadas.

Se não houver uma integração configurada, oferecer uma alternativa funcional baseada em links e informações verificadas.

### Manutenção

Permitir alterar facilmente:

- Aeroportos.
- Distâncias de referência.
- Rodoviárias.
- Links.
- Locadoras.
- Informações sobre transporte urbano.
- Dados de traslados.
- Local específico do congresso dentro da UFSCar.

Evitar colocar essas configurações diretamente em múltiplos componentes.

---

## 20. TESTES OBRIGATÓRIOS

Antes de concluir, executar testes das funcionalidades.

### Seleção de origem

- Testar todas as cinco regiões.
- Testar diferentes estados.
- Testar municípios próximos e distantes.
- Testar a integração com dados do IBGE.

### Transporte

- Testar recomendações aéreas.
- Testar alternativas rodoviárias.
- Testar seleção de aeroportos.
- Testar links das locadoras.
- Testar rotas até a UFSCar.

### Simulador

- Testar um participante.
- Testar dois participantes.
- Testar grupos de quatro ou mais pessoas.
- Testar diferentes números de diárias.
- Testar viagens de ida e volta.
- Testar taxas adicionais.
- Testar deslocamentos entre hotel e universidade.
- Verificar cálculos e arredondamentos.
- Testar entradas inválidas e campos vazios.

### Navegação

- Confirmar que a ferramenta permanece dentro de “O evento”.
- Verificar a navegação até “Como chegar”.
- Testar a âncora ou URL compartilhável.
- Verificar responsividade.
- Testar navegação por teclado.
- Confirmar que as funcionalidades anteriores do site permanecem intactas.

---

## 21. RESULTADO ESPERADO

Entregar uma ferramenta interativa, funcional, acessível e integrada ao site do IX ISKO Brasil 2027.

O participante deverá conseguir:

1. Selecionar sua cidade de origem em qualquer região brasileira.
2. Consultar alternativas aéreas e rodoviárias.
3. Comparar aeroportos próximos de São Carlos.
4. Identificar possibilidades de aluguel de carro.
5. Calcular custos totais e individuais de locação.
6. Simular compartilhamento de despesas entre participantes.
7. Incluir deslocamentos entre hospedagem e universidade.
8. Consultar rotas e mapas.
9. Receber orientações para chegar à UFSCar.
10. Copiar ou imprimir um roteiro personalizado.

### Restrições finais

*Não criar uma nova página fora da estrutura “O evento”.*

*Não adicionar itens ao menu principal.*

*Não modificar conteúdos não relacionados à ferramenta.*

*Não inventar preços, horários, rotas, serviços ou disponibilidade.*

*Não substituir funcionalidades anteriormente implementadas.*

### Entrega técnica

Ao finalizar, apresentar:

- Arquivos criados.
- Arquivos modificados.
- Componentes implementados.
- Localização da ferramenta na navegação.
- Integrações externas utilizadas.
- Configurações necessárias.
- Testes executados e resultados.
- Funcionalidades pendentes de dados ou serviços externos.

A implementação deverá estar pronta para utilização no site, respeitando sua arquitetura existente e permitindo atualizações futuras.

*CRITÉRIO PRINCIPAL DE SUCESSO:* oferecer aos participantes do IX ISKO Brasil 2027 um planejamento integrado da viagem, desde qualquer município brasileiro até o local do congresso na UFSCar, incluindo alternativas de transporte, mapas, aluguel de veículos e divisão de despesas.