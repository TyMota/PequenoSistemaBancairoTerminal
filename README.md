# Sistema Bancário em PHP

Projeto desenvolvido em PHP com o objetivo de praticar os fundamentos da Programação Orientada a Objetos (POO), validação de dados, tratamento de exceções e manipulação de informações.

O sistema simula operações bancárias básicas por meio de um menu interativo executado diretamente no terminal (CLI).

## Tecnologias utilizadas

- PHP
- Programação Orientada a Objetos (POO)
- PHP CLI

## Funcionalidades

- [x] Criação de conta bancária.
- [x] Cadastro de titular, agência e número da conta.
- [x] Consulta de informações da conta.
- [x] Consulta de saldo.
- [x] Depósito de valores.
- [x] Saque de valores.
- [x] Validação de dados informados.
- [x] Tratamento de exceções com `try/catch`.
- [x] Histórico de transações.

## Regras de negócio

- Toda conta deve possuir um titular.
- O nome do titular deve conter entre 3 e 100 caracteres.
- Agência e número da conta são obrigatórios.
- O saldo inicial da conta é R$ 0,00.
- Não são permitidos depósitos com valores iguais ou inferiores a zero.
- Não são permitidos saques com valores iguais ou inferiores a zero.
- Não é permitido sacar um valor superior ao saldo disponível.
- Os dados da conta são protegidos por encapsulamento.

## Estrutura do projeto

```text
conta-bancaria/
└── index.php
```

## Como executar

**Pré-requisitos:** PHP instalado e disponível no PATH do sistema.

1. Clone o repositório:

```bash
git clone URL_DO_REPOSITORIO
```

2. Entre na pasta do projeto:

```bash
cd conta-bancaria
```

3. Execute o sistema:

```bash
php index.php
```

## Conceitos praticados

- Classes e objetos.
- Propriedades e métodos.
- Construtores.
- Encapsulamento.
- Getters e setters.
- Validação de entradas.
- Exceções e tratamento de erros.
- Estruturas condicionais e de repetição.
- Entrada e saída de dados pelo terminal.

## Objetivo do projeto

Consolidar os conhecimentos iniciais de PHP e POO por meio da construção de um sistema prático, evoluindo gradualmente sua estrutura e funcionalidades.

## Status do projeto

**Em desenvolvimento.**

Este projeto faz parte da minha jornada de estudos em PHP e desenvolvimento de software.
