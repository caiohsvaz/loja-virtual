# TechStore — Loja virtual em PHP e MySQL

Loja virtual completa feita como trabalho da disciplina de Programação Web do curso de Ciência da Computação da **UNAMA**.

## Funcionalidades

- **Vitrine** com busca por nome e filtro por categoria
- **Cadastro de clientes** com endereço preenchido automaticamente pelo CEP (API ViaCEP)
- **Cadastro de produtos** com foto
- **Carrinho de compras** com cálculo de frete pelo CEP
- **Finalização da compra** salvando o pedido no banco e gerando comprovante
- **Lista de compras** com mudança de status

## Banco de dados (`loja_db`)

| Tabela | Descrição |
|---|---|
| `categorias` | 1 categoria → N produtos |
| `clientes` | 1 cliente → N compras |
| `produtos` | cada produto pertence a uma categoria |
| `compras` | pedidos feitos pelos clientes |
| `itens_compra` | liga compras e produtos (relacionamento N:N) |

O script completo está em [`database.sql`](database.sql).

## Tecnologias

HTML5 · CSS3 · JavaScript · PHP (PDO) · MySQL · API ViaCEP

## Como rodar

1. Copie a pasta para `C:\xampp\htdocs\loja-virtual`
2. No XAMPP, inicie o **Apache** e o **MySQL**
3. Abra `http://localhost/phpmyadmin`, vá na aba **SQL**, cole o conteúdo de `database.sql` e clique em **Executar**
4. Acesse `http://localhost/loja-virtual`

## Autor

**Caio Henrique dos Santos Vaz** — [LinkedIn](https://www.linkedin.com/in/caio-henrique-7582813b0)
