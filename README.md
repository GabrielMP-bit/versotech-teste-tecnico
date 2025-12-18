Tecnologias Utilizadas

  PHP 8.1+

  Laravel 12

  PostgreSQL 12+

  Blade (frontend simples)

  PowerShell / Artisan CLI

Estrutura do Banco de Dados
Tabelas de Origem

  produtos_base

  precos_base

  Contêm dados inconsistentes, com:

  Espaços extras

  Datas em múltiplos formatos

  Valores monetários como texto

  Códigos não padronizados

  Views de Transformação

  vw_produtos_tratados_ativos

  vw_precos_tratados_ativos

Responsáveis por:

  TRIM, UPPER, padronização de textos

  Conversão de valores monetários

  Normalização de datas

  Filtragem apenas de registros ativos

  Tabelas de Destino

  produto_insercao

  preco_insercao

  Contêm somente dados prontos para consumo, já tratados.

Processo de Sincronização

  A sincronização ocorre por UPSERT (INSERT ... ON CONFLICT DO UPDATE), garantindo:

  Atualização de registros existentes

  Inserção de novos dados

  Segurança contra duplicidades

  Regras importantes

  Apenas produtos ativos são sincronizados

  Preços só são sincronizados se o produto existir

  O processo pode ser executado múltiplas vezes sem corromper dados

Rotas da API
Sincronizar Produtos
  POST /api/sincronizar/produtos


Executa a sincronização:

  produtos_base → vw_produtos_tratados_ativos → produto_insercao

Sincronizar Preços
  POST /api/sincronizar/precos


Executa a sincronização:

  precos_base → vw_precos_tratados_ativos → preco_insercao

Listar Produtos com Preços
  GET /api/produtos/lista


Retorna os dados consolidados via JOIN entre:

  produto_insercao

  preco_insercao

Exemplo de resposta:

[
  {
    "cod": "PRD001",
    "nome": "Teclado Mecânico RGB",
    "categoria": "PERIFERICOS",
    "preco": 499.90,
    "moeda": "BRL",
    "status_preco": "ativo"
  }
]

Interface Web

A interface está disponível em:

http://127.0.0.1:8000


Funcionalidades:

  Botão Sincronizar Produtos

  Botão Sincronizar Preços

  Tabela com listagem final de Produtos + Preços

  Essa interface permite validar visualmente o funcionamento do pipeline completo.

****** Como Executar o Projeto ***************
  Clonar o repositório
  git clone <url-do-repositorio>
  cd versotech-app

  Instalar dependências
  composer install

  Configurar ambiente
  cp .env.example .env


Ajustar no .env:

  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=versotech
  DB_USERNAME=postgres
  DB_PASSWORD=123456

Subir o servidor
  php artisan serve


Acessar:

http://127.0.0.1:8000

Como Validar o Funcionamento 

  Acesse a interface

  Clique em Sincronizar Produtos

  Clique em Sincronizar Preços

  Atualize a página

Verifique:

  Produtos listados corretamente

  Preços associados

  Dados padronizados

Para teste adicional:

  Altere dados nas tabelas *_base

  Execute novamente a sincronização

  Observe a atualização automática na listagem

Observações Finais

  O projeto prioriza clareza, robustez e reprocessamento seguro

  Views SQL foram usadas intencionalmente para simular cenários reais de integração

  A solução é escalável para múltiplas fontes de dados

Autor

Gabriel
Teste técnico – Implantador de Sistemas
Projeto desenvolvido para fins avaliativos