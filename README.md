<p align="center">
  <img src="web/public/images/logo.svg" alt="BrevisWall Logo" width="200">
</p>

_BrevisWall_ is a simple and intuitive Kanban task management application designed to help individuals and teams organize their workflow, manage tasks, and track progress efficiently.

Inspired by the Kanban methodology, BrevisWall provides a visual workspace where tasks can be organized into boards and cards, making it easier to prioritize activities, monitor progress, and maintain productivity.

## 🛠️ Technologies & Frameworks

- 🐘 __PHP__ – Server-side programming language.
- 🚀 __Slim Framework__ – Lightweight PHP framework for building REST APIs.
- 🗄️ __SQLite__ – Lightweight relational database.
- ⚡ __FrankenPHP__ – Modern PHP application server.
- ⚛️ __Preact__ – Lightweight JavaScript library for building user interfaces.
- ⚡ __Vite__ – Modern frontend build tool and development server.
- 🐳 __Docker__ – Containerization platform for application deployment and environment management.

## 🔥 Getting started 

```bash
$ git clone https://github.com/ianpatricck/brevis-wall
$ cd brevis-wall
$ cp .env.example .env 
$ npm install
$ npm run build
```

My recommendation is that you initialize this application using docker 🐋. This way, you avoid version and compatibility issues with the required dependencies and requirements.

```bash
$ docker compose up -d
```

Create the database tables by running the following command:

```bash
$ docker exec breviswall composer db:migrate
```

🌐 Access the platform (local): [http://localhost:8000](http://localhost:8000/)
