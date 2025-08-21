from enum import Enum
from tortoise import fields
from tortoise.models import Model

class Status(str, Enum):
    ativo = "ativo"
    pausado = "pausado"
    finalizado = "finalizado"

class Project(Model):
    id = fields.IntField(pk=True)
    name = fields.CharField(max_length=150)
    description = fields.TextField(null=True)
    status = fields.CharEnumField(Status, default=Status.ativo)
    created_at = fields.DatetimeField(auto_now_add=True)

    class Meta:
        table = "projects"

    def __str__(self):
        return f"Project({self.id}, {self.name})"
