# CRUD de Projetos — PHP (Frontend) + FastAPI (Backend) + PostgreSQL + Tortoise ORM (sem Docker)

## Requisitos
- Python 3.10+
- PostgreSQL 13+
- PHP 7.4+ com cURL habilitado

## Backend
```bash
cd backend
python -m venv .venv
# Windows: .venv\Scripts\activate
# Linux/Mac: source .venv/bin/activate
pip install -r requirements.txt
cp .env.example .env   # e ajuste as variáveis se necessário
uvicorn app.main:app --reload --port 8000
```

Crie o banco (se ainda não existir):
```sql
CREATE DATABASE projetos_db;
```

Rotas:
- GET    /api/projects
- POST   /api/projects
- GET    /api/projects/{id}
- PUT    /api/projects/{id}
- DELETE /api/projects/{id}

## Frontend
Coloque a pasta `frontend-php` em um servidor PHP (ex.: `php -S localhost:8080 -t frontend-php`) e acesse `http://localhost:8080`.

Ajuste `frontend-php/inc/api.php` caso sua API não esteja em `http://localhost:8000/api`.
