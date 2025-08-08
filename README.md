# News Aggregator

## Overview
This project is a news aggregator web app that fetches news articles from multiple APIs and displays them in a searchable, filterable feed. It includes a Laravel backend and a React frontend, both Dockerized for easy deployment.

---

## Features
- Fetch articles from multiple news APIs
- Search articles by keywords
- Filter by date range, category, and source
- User preferences for personalized news feed
- Pagination for article lists
- Responsive UI built with React and Tailwind CSS
- Docker setup for backend and frontend

---

## Requirements
- Docker and Docker Compose installed
- API keys for news sources (configured in `.env` files)

---

## Setup

### Backend
1. Copy `.env.example` to `.env` and add your API keys and database credentials.
2. Build and start the backend container:
   ```bash
   docker-compose up --build backend
3. Run migrations and seed database if needed.
   `docker exec -it <backend_container_name> php artisan migrate`
4  Docker-compose up --build frontend
