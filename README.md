# Apartamentos 7 Saias

Website de reservas dos Apartamentos 7 Saias, na Nazaré.

Projeto da unidade curricular **Desenvolvimento para a Web**, da Licenciatura em Ciência de Dados para a Gestão (Coimbra Business School | ISCAC), ano letivo 2026/2027.

## Grupo

| Nº | Nome |
|---|---|
| 2024145138 | Lara Bem Veríssimo |
| 2024134502 | Tomás Teixeira Roque Bernardes |

## O projeto

Os Apartamentos 7 Saias têm quartos e apartamentos (T1 a T4) no centro da Nazaré, perto da praia. O nome vem da tradição das sete saias das mulheres da Nazaré.

O website permite conhecer os alojamentos, a vila e a forma de funcionamento da receção, e fazer a reserva diretamente, sem passar por plataformas externas.

## Páginas principais

Para esta entrega, as páginas a avaliar são:

- **Início** (`index.php`)
- **A Experiência** (`experiencia.php`)
- **Nazaré** (`nazare.php`)

As restantes páginas também estão completas e fazem parte do projeto.

## Estrutura do website

```
Menu: Início | Alojamentos | A Experiência | Nazaré | Avaliações | Contactos | [Reservar] | PT/EN

Início ......................... apresentação, alojamentos em destaque e acesso à reserva
├── Alojamentos ................ quartos e apartamentos, com filtros por tipo e favoritos
│   ├── Detalhes ............... fotografias, comodidades, preço, mapa e avaliações
│   └── Espaços comuns ......... fotografias dos espaços comuns do edifício Millennium
├── A Experiência .............. comodidades, informações úteis e como reservar
├── Nazaré ..................... a vila, o que visitar, a lenda e quando visitar
├── Avaliações ................. opiniões dos hóspedes, com média e filtro por estrelas
├── Contactos .................. telefone, e-mail, mapa da receção e perguntas frequentes
└── Reservar ................... pesquisa por datas e pessoas, dados do cliente e confirmação

Administração (admin/) ......... área reservada, acessível pelo rodapé
```

## Funcionalidades

### Básicas

- Design responsivo para telemóvel, tablet e computador
- Menu que, no telemóvel, ocupa o ecrã inteiro
- Website em português e inglês
- Lista dos alojamentos com filtros por tipo (Quarto, T1, T2, T3 e T4)
- Página de cada alojamento com galeria, descrição, capacidade, comodidades, preço e localização
- Consulta da disponibilidade por datas, tipo de alojamento e número de pessoas
- Reserva com cálculo do valor da estadia
- E-mail de confirmação da reserva, com a referência, as datas e o valor a pagar
- Formulário com validação (campos obrigatórios, e-mail e telefone com indicativo do país)
- Avaliações e comentários dos hóspedes
- Área de administração para gerir reservas, alojamentos e avaliações

### Extras

- Códigos promocionais
- Desconto automático para clientes habituais
- Lista de favoritos, guardada no browser
- E-mail de aviso quando uma reserva é cancelada
- Estatísticas na área de administração (reservas, receita e avaliações)

## Responsividade

O site foi feito a partir do telemóvel (*mobile first*) e adapta-se com os pontos de quebra do Tailwind (`sm`, `md`, `lg`, `xl` e `2xl`). Alguns exemplos:

- Conteúdo num contentor centrado com largura máxima (`mx-auto max-w-screen-2xl`) e margens que aumentam com o ecrã (`px-6 md:px-16 lg:px-20 xl:px-28`)
- Grelhas de cartões com 1 coluna no telemóvel, 2 no tablet e 3 ou 4 no computador
- Secções em duas colunas (texto e fotografia) que ficam empilhadas no telemóvel
- Barra de filtros dos alojamentos que desliza para o lado em ecrãs pequenos
- Tabelas da administração com deslocamento horizontal no telemóvel

Foi testado a 360, 768, 1024 e 1440 píxeis de largura.

## Esquemas

Os esquemas da Entrega 1 foram feitos no [draw.io](https://app.diagrams.net) e estão na pasta [`esquemas/`](esquemas/).

### Página inicial · Mobile
![Página inicial em telemóvel](esquemas/esquema-pagina-inicial-mobile.drawio.png)

### Página inicial · Desktop
![Página inicial em computador](esquemas/esquema-pagina-inicial-desktop.drawio.png)

### Alojamentos · Mobile
![Alojamentos em telemóvel](esquemas/esquema-pagina-alojamentos-mobile.drawio.png)

### Alojamentos · Desktop
![Alojamentos em computador](esquemas/esquema-pagina-alojamentos-desktop.drawio.png)

## Código

### Tecnologias

- **PHP + SQLite**: as páginas são geradas em PHP a partir da base de dados (alojamentos, fotografias, disponibilidade, reservas e avaliações). Os formulários enviam os dados por GET (pesquisas) e POST (reservas e avaliações)
- **HTML5**: estrutura das páginas (`header`, `main`, `section`, `footer`), com o cabeçalho e o rodapé em `inc/`
- **JavaScript**: só para a interação na página (menu, idiomas, filtros, favoritos, galeria, escolha de pessoas e validação do telefone)

### Como abrir

O website é feito em PHP, por isso precisa de um servidor (não abre com duplo clique). Com o PHP instalado e as extensões `pdo_sqlite`, `sqlite3` e `mbstring` ativas, correr na pasta do projeto:

```
php -S localhost:8000
```

Depois abrir http://localhost:8000.

A base de dados está em `bd/reservas.db`. Para a criar de novo a partir de `bd/esquema.sql` e `bd/dados.sql` (apaga as reservas, avaliações e códigos que existirem):

```
php bd/criar-bd.php
```

A administração abre em http://localhost:8000/admin/.

### Organização das pastas

```
projeto-web/
├── index.php                        Início
├── alojamentos.php                  Alojamentos
├── alojamento.php                   Página de um alojamento (alojamento.php?id=...)
├── espacos-comuns-millennium.php    Espaços comuns
├── experiencia.php                  A Experiência
├── nazare.php                       Nazaré
├── avaliacoes.php                   Avaliações
├── contactos.php                    Contactos
├── reservar.php                     Reservar (pesquisa, resultados, dados do cliente e confirmação)
├── inc/                             partes comuns: cabeçalho, rodapé, cartão de alojamento e funções
├── css/tema.css                     variáveis CSS com as cores do site
├── css/icones.css                   ícones (Iconify)
├── js/tailwind.config.js            liga as variáveis de cor ao Tailwind
├── tailwind.css                     só para as sugestões do Tailwind no VS Code
├── js/                              JavaScript de cada página
├── admin/                           administração em PHP (login em 2 passos, reservas, alojamentos, fotografias)
├── email/                           envio de e-mails (PHPMailer)
├── bd/                              base de dados SQLite: ligacao.php, reservas.db, esquema.sql, dados.sql e criar-bd.php
├── imagens/                         fotografias (JPG otimizado), logótipo (SVG) e alojamentos
└── esquemas/                        esquemas da Entrega 1
```

## Referências

| Website | O que se aproveitou |
|---|---|
| [Passalacqua](https://www.passalacqua.it/en/) | Estilo elegante: fotografias grandes, letra serifada nos títulos e muito espaço em branco. |
| [Apartamentos 7 Saias](https://apartamentos7saias.com/) | Website atual do alojamento: informações, regras da casa, contactos e fotografias. |
