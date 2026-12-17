# Apartamentos 7 Saias

Website de reservas dos Apartamentos 7 Saias, quartos e apartamentos no centro da Nazaré.

Projeto de **Desenvolvimento para a Web** · Ciência de Dados para a Gestão (ISCAC) · 2026/2027

| Nº | Nome |
|---|---|
| 2024145138 | Lara Bem Veríssimo |
| 2024134502 | Tomás Teixeira Roque Bernardes |

## O que faz

- Lista dos alojamentos, com filtros por tipo e favoritos
- Página de cada alojamento, com fotografias, preço, mapa e avaliações
- Pesquisa de disponibilidade e reserva, com e-mail de confirmação
- Site em português e inglês
- Área de administração (reservas, alojamentos, fotografias, avaliações e códigos promocionais)

## Tecnologias

HTML, Tailwind CSS, JavaScript, PHP e SQLite.

## Como abrir

Na pasta do projeto:

```
php -S localhost:8000
```

Depois abrir http://localhost:8000 (a administração está em http://localhost:8000/admin/).

A base de dados está em `bd/reservas.db`. Para a criar de novo: `php bd/criar-bd.php`.

O e-mail de confirmação precisa do ficheiro `email/email-config.php` (palavra-passe do Gmail), que não está no GitHub. Sem ele, a reserva faz-se na mesma, mas o e-mail não é enviado.

## Pastas

- `bd/` base de dados
- `inc/` cabeçalho, rodapé e funções
- `admin/` área de administração
- `js/`, `css/`, `imagens/`
- `esquemas/` esquemas da Entrega 1
