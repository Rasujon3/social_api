# 🚀 Social Media Application (Full Stack)

This is a full-stack social media application built as part of a job assessment task.

## 🔗 Live Links

- 🌐 Frontend (Next.js): https://cosmic-moonbeam-a2f2a5.netlify.app/
- 🔌 Backend API (Laravel): https://socialapi.glamours-world.com/api

## 📂 GitHub Repositories

- Frontend Repo: https://github.com/Rasujon3/social_frontend
- Backend Repo: https://github.com/Rasujon3/social_api

## 📹 Video Walkthrough

- Video Link: https://youtu.be/u6_cMFcRCjI

---

## 🛠️ Tech Stack

### Frontend
- Next.js (Pages Router)
- Axios
- Bootstrap
- CSS (Provided Design)

### Backend
- Laravel (REST API)
- Laravel Sanctum (Authentication)
- MySQL Database

---

## 🔐 Features

### Authentication & Authorization
- User Registration (First Name, Last Name, Email, Password)
- User Login with Token-based Authentication (Sanctum)
- Protected Routes

### Feed System
- Create Post (Text + Image)
- Public & Private Posts
- View All Public Posts (Newest First)
- Like / Unlike System
- Comment System
- Reply to Comments
- Like/Unlike on Comments & Replies

### Additional Features
- User Profile Fetch
- Secure API Handling
- Error Handling with JSON Responses

---

## 🧠 Architecture Decisions

- Used **Laravel API + Next.js Frontend** for clear separation of concerns.
- Implemented **token-based authentication (Sanctum)** for scalability.
- Designed database considering relationships:
    - Users → Posts → Comments → Replies → Likes
- Optimized for **future scalability (millions of posts)**.

---

## ⚙️ Installation (Backend - Laravel)

```bash
git clone https://github.com/Rasujon3/social_api.git
cd social_api
composer install
cp .env.example .env
php artisan key:generate
