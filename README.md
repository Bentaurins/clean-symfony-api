# Clean Symfony API

Implementação de uma API REST de autenticação de usuários utilizando o framework Symfony, desenvolvida como parte de um Trabalho de Conclusão de Curso (TCC) em Ciência da Computação da Universidade Federal da Paraíba (UFPB).

## 1. Objetivo

Este projeto tem como objetivo implementar uma aplicação de referência utilizando Symfony, permitindo sua comparação com uma implementação equivalente desenvolvida em Laravel.

A comparação considera aspectos arquiteturais, organização do código, persistência de dados, autenticação, testes automatizados e métricas quantitativas.

## 2. Tecnologias utilizadas

- PHP 8.2.4
- Symfony 7.4.21
- MongoDB
- Doctrine MongoDB ODM Bundle 5.6.1
- Firebase PHP-JWT 7.2.1
- PHPUnit 11.5.57
- Composer

## 3. Funcionalidades

A aplicação implementa a autenticação de usuários por meio de uma API REST.

O endpoint disponível é:

`POST /api/login`

A requisição deve enviar um objeto JSON contendo os campos `email` e `password`.

Exemplo:

```json
{
  "email": "usuario@exemplo.com",
  "password": "123456"
}
```

Em caso de autenticação bem-sucedida, a aplicação retorna um token JWT no campo `accessToken`.

A aplicação também realiza validações de dados e retorna respostas HTTP apropriadas para requisições inválidas ou credenciais incorretas.

## 4. Estrutura do projeto

| Arquivo ou diretório | Responsabilidade |
|---|---|
| `src/Controller/LoginController.php` | Processamento das requisições de autenticação |
| `src/Document/User.php` | Representação dos usuários armazenados no MongoDB |
| `config/packages/doctrine_mongodb.yaml` | Configuração da integração com MongoDB |
| `config/services.yaml` | Configuração dos serviços e da injeção de dependências |
| `tests/LoginControllerTest.php` | Testes unitários do controlador |
| `tests/LoginIntegrationTest.php` | Testes de integração |
| `tests/DatabaseEnvironmentTest.php` | Verificação do ambiente de testes |

## 5. Requisitos para execução

Para executar o projeto localmente, são necessários:

- PHP compatível com a versão utilizada pelo projeto;
- Composer;
- MongoDB;
- Extensão MongoDB para PHP;
- Extensões PHP exigidas pelas dependências do Composer.

## 6. Instalação

Clone o repositório:

```bash
git clone https://github.com/Bentaurins/clean-symfony-api.git
```

Acesse a pasta do projeto:

```bash
cd clean-symfony-api
```

Instale as dependências:

```bash
composer install
```

Configure o ambiente local criando um arquivo `.env.local` com as variáveis necessárias, incluindo `APP_SECRET`, `JWT_SECRET`, `MONGODB_URI` e `MONGODB_DB`.

Exemplo ilustrativo:

```dotenv
APP_SECRET=substitua-por-um-segredo-local
JWT_SECRET=substitua-por-uma-chave-jwt-local
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DB=symfony
```

Os valores acima são exemplos e devem ser substituídos conforme o ambiente de execução.

Para iniciar a aplicação, utilize um servidor local compatível com Symfony, como o Symfony CLI:

```bash
symfony server:start
```

## 7. Testes automatizados

O projeto contém testes unitários, testes de integração e verificação do ambiente de testes.

Para executar a suíte de testes:

```bash
php bin/phpunit
```

Na execução utilizada como referência para o TCC, foram aprovados 13 testes, totalizando 48 asserções.

Os testes de integração que utilizam o banco de dados exigem que o MongoDB esteja disponível e que as variáveis do ambiente de testes estejam corretamente configuradas.

## 8. Resultados quantitativos

As métricas foram obtidas com a ferramenta `cloc`, considerando os arquivos selecionados para análise.

| Indicador | Resultado |
|---|---:|
| Linhas efetivas de código funcional | 96 |
| Linhas efetivas de código de testes | 423 |
| Total de linhas efetivas analisadas | 519 |
| Testes automatizados aprovados | 13 |
| Asserções aprovadas | 48 |

Esses resultados correspondem à implementação da API de autenticação analisada no TCC.

## 9. Relação com o TCC

O projeto integra um estudo comparativo entre os frameworks Laravel e Symfony, desenvolvido no contexto do tema **Evolução dos frameworks PHP**.

A aplicação de referência foi utilizada para avaliar diferenças na arquitetura, organização do código, persistência, recursos nativos, dependências externas e testes automatizados.

O repositório disponibiliza o código-fonte necessário para inspeção da implementação e reprodução dos procedimentos de avaliação, desde que o ambiente seja configurado adequadamente.

## 10. Observações

Este projeto possui finalidade acadêmica e experimental. Não representa uma solução completa de autenticação pronta para uso em produção.

Arquivos com credenciais privadas e configurações locais sensíveis não devem ser enviados ao repositório público.