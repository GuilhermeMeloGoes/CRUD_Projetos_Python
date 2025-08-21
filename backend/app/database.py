from tortoise import Tortoise
from app.settings import settings

TORTOISE_ORM = {
    "connections": {
        "default": "postgres://postgres:1234@localhost:5432/projetos_db"
    },
    "apps": {
        "models": {
            "models": ["app.models"],
            "default_connection": "default",
        },
    },
}


async def init_db():
    await Tortoise.init(
        db_url="postgres://postgres:postgres@localhost:5432/projetos",
        modules={"models": ["app.models"]}
    )
    await Tortoise.generate_schemas()


async def close_db():
    await Tortoise.close_connections()
