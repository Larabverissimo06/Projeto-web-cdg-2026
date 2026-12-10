-- Apartamentos 7 Saias · Estrutura da base de dados (SQLite)
--
-- Cinco tabelas:
--   alojamentos            → quartos e apartamentos
--   fotografias_alojamento → as fotografias de cada alojamento (1:N)
--   reservas               → as reservas feitas no site
--   avaliacoes             → as avaliações dos hóspedes
--   codigos                → os códigos promocionais

-- Apagar primeiro as tabelas que dependem das outras
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS avaliacoes;
DROP TABLE IF EXISTS fotografias_alojamento;
DROP TABLE IF EXISTS codigos;
DROP TABLE IF EXISTS alojamentos;

CREATE TABLE alojamentos (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  nome          TEXT    NOT NULL UNIQUE,
  tipo          TEXT    NOT NULL,                  -- 'quarto' ou 'apartamento'
  tipologia     TEXT    NOT NULL DEFAULT 'T2',     -- Quarto, T1, T2, T3 ou T4
  capacidade    INTEGER NOT NULL,
  quartos       INTEGER NOT NULL DEFAULT 1,
  imagem        TEXT    NOT NULL,                  -- a capa: o caminho de uma das fotografias
  preco_noite   REAL    NOT NULL DEFAULT 0,
  preco_baixa   REAL,
  preco_media   REAL,
  preco_alta    REAL,
  comodidades   TEXT    NOT NULL DEFAULT '[]',     -- lista em JSON
  detalhes      TEXT    NOT NULL DEFAULT '[]',     -- lista em JSON
  descricao     TEXT    NOT NULL DEFAULT '',
  descricao_en  TEXT    NOT NULL DEFAULT '',
  localizacao   TEXT    NOT NULL DEFAULT '',
  link_mapa     TEXT    NOT NULL DEFAULT '',
  arquivado_em  TEXT                               -- NULL = ativo; data = arquivado (não aparece no site)
);

CREATE TABLE fotografias_alojamento (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  alojamento_id INTEGER NOT NULL REFERENCES alojamentos(id),
  caminho       TEXT    NOT NULL,
  divisao       TEXT    NOT NULL,
  ordem         INTEGER NOT NULL DEFAULT 0,
  UNIQUE (alojamento_id, caminho)
);

CREATE TABLE reservas (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  referencia    TEXT,                              -- ex.: 7S-K4M9QX
  alojamento_id INTEGER NOT NULL REFERENCES alojamentos(id),
  nome          TEXT    NOT NULL,
  email         TEXT    NOT NULL,
  telefone      TEXT    NOT NULL,
  check_in      TEXT    NOT NULL,                  -- "2026-08-01" (ordena-se bem como texto)
  check_out     TEXT    NOT NULL,
  hospedes      INTEGER NOT NULL,
  preco_total   REAL    NOT NULL DEFAULT 0,
  codigo        TEXT,                              -- código promocional usado (ou CLIENTE HABITUAL)
  desconto      REAL    NOT NULL DEFAULT 0,
  estado        TEXT    NOT NULL DEFAULT 'confirmada',  -- confirmada, cancelada_cliente, cancelada_alojamento
  notas         TEXT    NOT NULL DEFAULT '',
  idioma        TEXT    NOT NULL DEFAULT 'pt',
  criado_em     TEXT    NOT NULL DEFAULT ''
);

CREATE TABLE avaliacoes (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  alojamento_id INTEGER NOT NULL REFERENCES alojamentos(id),
  nome          TEXT    NOT NULL,
  classificacao INTEGER NOT NULL CHECK (classificacao BETWEEN 1 AND 5),
  comentario    TEXT    NOT NULL DEFAULT '',
  criado_em     TEXT    NOT NULL
);

CREATE TABLE codigos (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo        TEXT    NOT NULL UNIQUE,
  percentagem   INTEGER NOT NULL CHECK (percentagem BETWEEN 1 AND 90),
  valido_ate    TEXT,                              -- NULL = sem data de fim
  ativo         INTEGER NOT NULL DEFAULT 1,
  criado_em     TEXT    NOT NULL
);
