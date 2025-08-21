from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from typing import List
from app.settings import settings
from app.database import init_db, close_db
from app.models import Project
from app.schemas import ProjectCreate, ProjectUpdate, ProjectOut

app = FastAPI(title=settings.APP_NAME)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

@app.on_event("startup")
async def startup_event():
    await init_db()

@app.on_event("shutdown")
async def shutdown_event():
    await close_db()

API = settings.API_PREFIX

@app.post(f"{API}/projects", response_model=ProjectOut, status_code=201)
async def create_project(payload: ProjectCreate):
    obj = await Project.create(
        name=payload.name,
        description=payload.description,
        status=payload.status,
    )
    return ProjectOut.model_validate(obj)

@app.get(f"{API}/projects", response_model=List[ProjectOut])
async def list_projects():
    items = await Project.all().order_by("-id")
    return [ProjectOut.model_validate(i) for i in items]

@app.get(f"{API}/projects/{{project_id}}", response_model=ProjectOut)
async def get_project(project_id: int):
    obj = await Project.get_or_none(id=project_id)
    if not obj:
        raise HTTPException(status_code=404, detail="Projeto não encontrado")
    return ProjectOut.model_validate(obj)

@app.put(f"{API}/projects/{{project_id}}", response_model=ProjectOut)
async def update_project(project_id: int, payload: ProjectUpdate):
    obj = await Project.get_or_none(id=project_id)
    if not obj:
        raise HTTPException(status_code=404, detail="Projeto não encontrado")

    update_data = payload.model_dump(exclude_unset=True)
    for field, value in update_data.items():
        setattr(obj, field, value)
    await obj.save()
    return ProjectOut.model_validate(obj)

@app.delete(f"{API}/projects/{{project_id}}", status_code=204)
async def delete_project(project_id: int):
    deleted = await Project.filter(id=project_id).delete()
    if not deleted:
        raise HTTPException(status_code=404, detail="Projeto não encontrado")
    return None
