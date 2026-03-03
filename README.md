## Laravel Pokemon API

Projeto simples em Laravel que importa dados de Pokémons a partir da PokeAPI e os persiste no banco de dados.

O comando de importação (`php artisan app:import-pokemons`) consulta a PokeAPI, extrai altura, peso e tipo, faz conversões de unidades e cria/atualiza registros no banco.

## Requisitos

- PHP >= 8.x
- Composer
- Um banco de dados suportado pelo Laravel (MySQL, PostgreSQL, SQLite, etc.)

## Como rodar

1. Instale dependências:

```bash
composer install
```

2. Copie o arquivo de ambiente e gere a chave:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure a conexão com o banco no arquivo `.env` (defina `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. Rode as migrations para criar as tabelas:

```bash
php artisan migrate
```

5. Importe os Pokémons da PokeAPI:

```bash
php artisan app:import-pokemons
```

O comando fará requisições à PokeAPI e preencherá a tabela `pokemons` com os campos importados. Dependendo da conexão, pode demorar alguns segundos. Esta configurado para importar 256 pokemons pode ser mudado no proprio codigo, TODO: adicionar a quantidade a ser adicionada como parametro do comando.

6. (Opcional) Rode o servidor de desenvolvimento:

```bash
php artisan serve
```

---
Contribuições e melhorias são bem-vindas.