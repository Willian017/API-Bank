# 💳 API-Bank

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

Uma API RESTful robusta desenvolvida em **Laravel 12** para simular operações bancárias simplificadas.
Focada em **boas práticas**, **testes automatizados** e **validação de regras de negócio**.

---

## 🚀 Funcionalidades

### 👤 Usuários
- **Gerenciamento Completo**: CRUD (Criar, Ler, Atualizar, Deletar).
- **Soft Deletes**: Deleção lógica para integridade dos dados.
- **Tipos de Conta**: Clientes (`customer`) e Empresas (`enterprise`).
- **Saldo**: Controle de saldo financeiro.

### 💸 Transações
- **Transferências**: Envio de valores entre usuários.
- **Histórico**: Busca de transações enviadas e recebidas.
- **Validações**: Impedir transferências sem saldo suficiente.

---

## 🛠️ Instalação e Configuração

Graças aos scripts configurados no `composer.json`, a instalação é muito simples.

### Pré-requisitos
- PHP 8.2+
- Composer
- MySQL

### Passo a Passo

1. **Clone o repositório**
   ```bash
   git clone https://github.com/Willian017/API-Bank.git
   cd API-Bank
   ```

2. **Setup Automático**
   Este comando instala dependências, cria o `.env`, gera a chave, roda migrações e prepara o frontend.
   ```bash
   composer setup
   ```

3. **Inicie o Servidor**
   ```bash
   composer dev
   ```
   Ou se preferir apenas o backend:
   ```bash
   php artisan serve
   ```

A API estará disponível em `http://localhost:8000`.

---

## 🧪 Testes

O projeto conta com testes automatizados para garantir a estabilidade.

```bash
# Rodar todos os testes
composer test
```

---

## 📡 Documentação da API

### Endpoints Principais

#### Usuários (`/api/users`)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/` | Lista todos os usuários |
| `POST` | `/` | Cria um novo usuário |
| `GET` | `/{id}` | Detalhes de um usuário |
| `PUT` | `/{id}` | Atualiza dados do usuário |
| `DELETE` | `/{id}` | Remove um usuário (Soft Delete) |

#### Transações (`/api/transactions`)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/` | Lista todas as transações |
| `POST` | `/` | Realiza nova transferência |
| `GET` | `/{id}` | Detalhes de uma transação |
| `GET` | `/send/{id}` | Transferências enviadas por um usuário |
| `GET` | `/recive/{id}` | Transferências recebidas por um usuário |

---

## ⚖️ Regras de Negócio

1. **Saldo Insuficiente**: A transação é recusada se o remetente não tiver saldo suficiente (`balance < value`).

---

