# URL Shortener

A simple web app that shortens long URLs into short codes.

## Quick Start

### 1. Setup Database
Open phpMyAdmin (http://localhost/phpmyadmin) and run:
```sql
CREATE DATABASE url_shortener;
USE url_shortener;
CREATE TABLE urls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    short_code VARCHAR(8) UNIQUE NOT NULL,
    original_url TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    visits INT DEFAULT 0
);
```

### 2. Start Backend
```bash
cd backend
php -S localhost:8000
```

### 3. Start Frontend
```bash
cd frontend
npm install
npm run dev
```

### 4. Open Browser
Visit: http://localhost:3000

## How to Push to GitHub

```bash
# Initialize git
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit - URL Shortener"

# Create repo on GitHub, then:
git remote add origin https://github.com/YOUR_USERNAME/url-shortener.git
git branch -M main
git push -u origin main
```

## Tech Stack
- Backend: PHP + MySQL
- Frontend: React + Vite
- Features: URL validation, duplicate detection, visit tracking

## Project Structure
```
url-shortener/
├── backend/          # PHP API files
├── frontend/         # React app
└── database/         # SQL schema
```
