# Laravel Sanctum Policy API

API RESTful construída com **Laravel 13** e **Laravel Sanctum**, estruturada com foco em boas práticas de arquitetura, separação de responsabilidades, autorização baseada em **Policies** e testes automatizados.

## Funcionalidades e Arquitetura

- **Autenticação via Token (`auth:sanctum`):** Proteção de rotas da API com Laravel Sanctum.
- **Autorização com Policies:** Controle de acesso por empresa (`EmployeePolicy`) utilizando `Gate::authorize` para garantir que usuários gerenciem apenas colaboradores da própria empresa.
- **Actions:** Encapsulamento de regras de negócio (`CreateTaskAction`, `UpdateTaskAction`, `CompleteTaskAction`).
- **Contracts & Services:** Desacoplamento de efeitos colaterais por meio de interface (`TaskLoggerInterface` vinculada a `TaskLogService` no `AppServiceProvider`).
- **Form Requests:** Validação dedicada de entrada (`StoreCompanyRequest`, `StoreEmployeeRequest`, `UpdateEmployeeRequest`, `StoreTaskRequest`, `UpdateTaskRequest`).
- **API Resources:** Padronização e formatação das respostas JSON (`CompanyResource`, `EmployeeResource`, `TaskResource`) com paginação.

## Requisitos

- PHP `^8.3`
- Composer
- Banco de dados compatível (SQLite por padrão, MySQL ou PostgreSQL)

## Instalação e Configuração

1. Clone o repositório e acesse a pasta do projeto:
   ```bash
   git clone https://github.com/ADM-448/laravel-sanctum-policy-api.git
   cd laravel-sanctum-policy-api
   ```

2. Execute o script de setup (instala dependências, cria `.env`, gera `APP_KEY` e roda as migrations):
   ```bash
   composer run setup
   ```

   Ou manualmente:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

3. Inicie o servidor de desenvolvimento:
   ```bash
   php artisan serve
   ```

## Endpoints Principais

### Usuário Autenticado (`auth:sanctum`)
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| `GET` | `/api/user` | Retorna os dados do usuário autenticado |

### Empresas (`auth:sanctum`)
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| `GET` | `/api/companies` | Lista empresas (paginado) |
| `POST` | `/api/companies` | Cria uma nova empresa |
| `GET` | `/api/companies/{company}` | Exibe detalhes de uma empresa |
| `DELETE` | `/api/companies/{company}` | Remove uma empresa |

### Colaboradores (`auth:sanctum`)
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| `GET` | `/api/employees` | Lista colaboradores com a empresa associada |
| `POST` | `/api/employees` | Cadastra um colaborador |
| `GET` | `/api/employees/{employee}` | Exibe detalhes de um colaborador |
| `PUT/PATCH` | `/api/employees/{employee}` | Atualiza um colaborador |
| `DELETE` | `/api/employees/{employee}` | Remove um colaborador (autorizado via `EmployeePolicy`) |

### Tarefas
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| `GET` | `/api/tasks` | Lista tarefas (paginado) |
| `POST` | `/api/tasks` | Cria uma nova tarefa |
| `GET` | `/api/tasks/{task}` | Exibe detalhes de uma tarefa |
| `PATCH` | `/api/tasks/{task}` | Atualiza uma tarefa |
| `PATCH` | `/api/tasks/{task}/complete` | Marca uma tarefa como concluída |
| `DELETE` | `/api/tasks/{task}` | Remove uma tarefa |

## Testes

O projeto conta com testes de feature em `tests/Feature` (`TaskApiTest`, `EmployeeApiTest`). Para executar a suíte completa:

```bash
php artisan test
```

## Estrutura de Pastas Relevante

```text
app/
├── Actions/          # Casos de uso (CreateTaskAction, UpdateTaskAction, CompleteTaskAction)
├── Contracts/        # Interfaces (TaskLoggerInterface)
├── Http/
│   ├── Controllers/  # Controllers da API (CompanyController, EmployeeController, TaskController)
│   ├── Requests/     # Validações (FormRequests)
│   └── Resources/    # Transformação de respostas JSON
├── Models/           # Models Eloquent (User, Company, Employee, Task)
├── Policies/         # Regras de autorização (EmployeePolicy)
└── Service/          # Implementações de serviços (TaskLogService)
```
