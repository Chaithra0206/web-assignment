# Web Technology Programming Assignments

Repository containing **Programming Assignment 1** and **Programming Assignment 2**.

## Structure

- `index.html` — Assignment Portal linking to both assignments
- `assignment-1/` — **Multi-Page Resume & Bio-data Website** (HTML5, CSS3, JavaScript, jQuery)
  - `assignment-1/index.html` — Home / Overview
  - `assignment-1/resume.html` — Interactive Resume (skill filters, collapsible projects, print view, dark/light theme)
  - `assignment-1/biodata.html` — Structured Bio-data (tables, definition lists, key-info highlight, print view)
- `assignment-2/` — **Online Application / Registration Form** (HTML5, CSS3, JavaScript, jQuery, PHP)
  - `assignment-2/index.php` — Registration form with real-time jQuery validation & progress tracker
  - `assignment-2/register.php` — PHP POST processor that validates, sanitizes, and renders a formatted Registration Confirmation Slip
- `Dockerfile` & `render.yaml` — Cloud deployment configuration for PHP + Apache (Render / Railway / Koyeb / Docker)

## Cloud Hosting Guide

### Option A: Host Both Assignments Together (PHP + Static) on Render (Recommended, Free)
1. Push this repository to GitHub (`main` branch).
2. Sign in to [Render](https://render.com) with GitHub.
3. Click **New +** -> **Web Service** (or **Blueprint** to use `render.yaml`) and select `Chaithra0206/web-assignment`.
4. Render detects `Dockerfile` (PHP 8.2 + Apache) and deploys both Assignment 1 (`/assignment-1/`) and Assignment 2 (`/assignment-2/index.php`) under one live HTTPS URL.

### Option B: Host Assignment 1 (Static) on GitHub Pages
1. Open the repository **Settings** -> **Pages** on GitHub.
2. Select **Deploy from a branch**, choose `main` / `/ (root)`, and save.
3. Assignment 1 will be live at `https://chaithra0206.github.io/web-assignment/assignment-1/`.
   *(Note: GitHub Pages serves static files only and cannot execute PHP for Assignment 2; use Option A for Assignment 2.)*

## Local Testing with Docker
```bash
docker build -t web-assignment .
docker run -p 8080:80 web-assignment
```
Then open `http://localhost:8080` in your browser.
