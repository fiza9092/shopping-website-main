# Windows + GitHub Setup

Use this guide after extracting the zip on Windows.

## 1) Install prerequisites
- Git for Windows
- Docker Desktop (optional, for local run)

## 2) Initialize Git and push to GitHub
Open PowerShell in the project folder:

```powershell
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo>.git
git push -u origin main
```

## 3) Run locally with Docker (optional)
```powershell
docker compose up --build
```
Open: `http://localhost:8080`

## 4) Database requirement
Import `database.sql` into your MySQL database before using the app.

## 5) Environment variable for DB
The app reads `DB_URL` in this format:

`mysql://user:password@host:port/database`

If `DB_URL` is not set, `db_connect.php` uses the default URL already present in the project.
