# Clean Symfony API

Implementação de uma API REST de autenticação de usuários desenvolvida como parte do Trabalho de Conclusão de Curso (TCC) em Ciência da Computação da Universidade Federal da Paraíba (UFPB).

## 1. Contexto acadêmico

- Título: Evolução dos frameworks PHP
- Autor: Ben Taurins Selomé Nouasse
- Instituição: Universidade Federal da Paraíba
- Centro: Centro de Informática

O projeto integra uma análise comparativa entre Symfony e Laravel, considerando uma funcionalidade equivalente de autenticação de usuários, baseada na aplicação de referência Clean Node API.

A avaliação contempla aspectos arquiteturais, mecanismos nativos dos frameworks, organização do código, persistência, testes automatizados e métricas quantitativas.

## 2. Tecnologias utilizadas

| Tecnologia | Versão |
|---|---|
| PHP | 8.2.4 |
| Symfony Framework Bundle | 7.4.21 |
| Symfony Security Bundle | 7.4.22 |
| Symfony Validator | 7.4.26 |
| MongoDB Server | 9.0.4 |
| Extensão MongoDB para PHP | 1.21.0 |
| Doctrine MongoDB ODM | 2.17.3 |
| Doctrine MongoDB ODM Bundle | 5.6.1 |
| Firebase PHP-JWT | 7.2.1 |
| PHPUnit | 11.5.57 |
| Composer | 2.10.3 |
| Twig | Conforme composer.lock |

## 3. Arquitetura

A implementação utiliza separação de responsabilidades, inversão de dependências e mecanismos nativos de autenticação e injeção de dependências do Symfony.

| Diretório | Responsabilidade |
|---|---|
| src/Domain/Contract | Contratos do domínio |
| src/Application/UseCase | Caso de uso de autenticação |
| src/Document | Modelo de persistência |
| src/Infrastructure/Persistence | Implementação do repositório |
| src/Infrastructure/Security | Adaptadores de senha e JWT |
| src/Security | Provedor de usuários e autenticador |
| src/DTO | Representação e restrições dos dados de entrada |
| src/EventSubscriber | Validação anterior à autenticação |
| src/Controller | Controladores HTTP |
| templates | Apresentação com Twig |
| config | Configuração, roteamento e injeção de dependências |
| tests | Testes automatizados |

A autenticação utiliza o componente Symfony Security, um autenticador personalizado, um provedor de usuários e o mecanismo nativo de verificação de senhas.

A lógica de aplicação permanece separada dos controladores e dos detalhes de infraestrutura.

## 4. Funcionalidades

| Método | Endpoint | Finalidade |
|---|---|---|
| GET | /login | Renderização do formulário de login |
| POST | /api/login | Autenticação de usuários |

Exemplo de requisição POST:

```json
{
  "email": "benchmark@example.com",
  "password": "Benchmark2026!"
}
```

Respostas esperadas:

| Código HTTP | Situação |
|---|---|
| 200 | Operação bem-sucedida |
| 400 | Dados de entrada inválidos |
| 401 | Credenciais inválidas ou usuário inexistente |

Na autenticação bem-sucedida, a aplicação gera um JWT utilizando HS256, retorna o campo accessToken e executa a lógica de persistência do token no MongoDB.

## 5. Instalação

Requisitos: PHP, Composer, MongoDB e extensões PHP exigidas pelo projeto.

```bash
git clone -b tcc-reimplementacao https://github.com/Bentaurins/clean-symfony-api.git
cd clean-symfony-api
composer install
```

Crie um arquivo .env.local com configurações apropriadas:

```dotenv
APP_ENV=dev
APP_SECRET=substitua-por-um-segredo-local
JWT_SECRET=substitua-por-uma-chave-local
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DB=clean_symfony_api
```

Configure variables_order=EGPCS no php.ini utilizado pelo PHP CLI.

Inicie o servidor local:

```bash
php -S 127.0.0.1:8001 -t public
```

Para autenticação bem-sucedida, é necessário cadastrar previamente um usuário no MongoDB com senha armazenada mediante hash bcrypt.

## 6. Testes automatizados

Configure um banco de dados exclusivo para testes, denominado clean_symfony_api_test, conforme as configurações do ambiente de testes.

```bash
php bin/phpunit
```

Resultado registrado na versão experimental:

| Indicador | Resultado |
|---|---:|
| Testes da suíte completa | 22 |
| Asserções | 52 |
| Falhas e erros | 0 |

A suíte contempla testes unitários, integração da autenticação, renderização da página de login e verificação do ambiente de testes.

## 7. Métricas estáticas

Ferramentas utilizadas:

- CLOC 2.10
- PHPMetrics 2.12.0
- Deptrac 4.7.3

| Indicador | Resultado |
|---|---:|
| Linhas de código funcional selecionado | 429 |
| Linhas de configuração e injeção de dependências | 86 |
| Linhas de roteamento | 8 |
| Linhas de apresentação | 93 |
| Total da implementação selecionada | 616 |
| Linhas dos testes selecionados | 494 |
| Total analisado pelo CLOC | 1110 |
| Classes analisadas pelo PHPMetrics | 11 |
| Interfaces analisadas | 4 |
| Complexidade ciclomática média por classe | 2,73 |
| Dependências permitidas pelo Deptrac | 70 |
| Violações das regras arquiteturais | 0 |

Os valores correspondem ao escopo selecionado na metodologia do TCC, não à totalidade dos arquivos do repositório.

## 8. Protocolo de desempenho

A avaliação foi realizada com k6 2.4.0, utilizando:

- PHP 8.2.4 e servidor HTTP integrado ao PHP.
- Ambiente de produção com depuração desativada.
- Dependências de produção e autoload otimizado.
- OPcache habilitado e JIT desabilitado.
- Cache do Symfony previamente preparado.
- MongoDB local com banco exclusivo para benchmark.
- Bcrypt com fator de custo 12.
- Um usuário virtual.
- 50 requisições de aquecimento antes de cada série.
- Três séries de 1000 requisições por endpoint.
- Nenhuma exclusão de valores extremos.

Preparação do ambiente de produção:

```powershell
$env:APP_ENV = "prod"
$env:APP_DEBUG = "0"
$env:MONGODB_URI = "mongodb://127.0.0.1:27017"
$env:MONGODB_DB = "clean_symfony_api_benchmark"
$env:JWT_SECRET = "chave-ficticia-exclusiva-benchmark-tcc-2026"

composer install --no-dev --optimize-autoloader --no-interaction
php bin/console cache:clear --env=prod --no-debug
php bin/console cache:warmup --env=prod --no-debug
php bin/console doctrine:mongodb:generate:proxies --env=prod --no-debug
php bin/console doctrine:mongodb:generate:hydrators --env=prod --no-debug
php -S 127.0.0.1:8001 -t public
```

O banco experimental deve conter um usuário com as credenciais fictícias utilizadas no benchmark.

## 9. Resultados de desempenho

| Métrica | GET /login | POST /api/login |
|---|---:|---:|
| Requisições medidas | 3000 | 3000 |
| Média (ms) | 8,6577 | 266,7338 |
| Mediana (ms) | 6,6102 | 259,3872 |
| Desvio-padrão amostral (ms) | 14,2615 | 21,7285 |
| Mínimo (ms) | 5,1451 | 255,6757 |
| Máximo (ms) | 261,0897 | 556,0240 |
| P95 (ms) | 10,8819 | 301,8761 |
| CV entre médias das séries (%) | 16,6895 | 0,9819 |
| Falhas HTTP | 0 | 0 |

Os resultados são descritivos e restritos às condições experimentais adotadas.

## 10. Rastreabilidade

Commit da implementação utilizada nas medições:

e7b136364e9fc597cd8e6da7f8369dd9c7cfb7c5

Implementação equivalente em Laravel:

https://github.com/Bentaurins/clean-laravel-api/tree/tcc-reimplementacao

## 11. Limitações

O experimento considera uma funcionalidade específica, um único ambiente computacional, um usuário virtual e execução sequencial dos frameworks.

A reutilização das mesmas credenciais e a geração determinística do JWT podem limitar a ocorrência de escritas físicas repetidas no banco de dados.

O projeto possui finalidade acadêmica e não constitui uma solução completa de autenticação pronta para produção.

Credenciais privadas e configurações sensíveis não devem ser publicadas.
