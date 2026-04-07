# Task Manager Web Application (Symfony)

## Overview
This project is a task management system built using Symfony that allows users to manage daily tasks efficiently with features like search, filtering, and due date tracking.
---

## 🌟 Features

- ✅ Create, Edit, Delete Tasks (CRUD)
- 🔄 Task Status Management (Pending / Completed)
- 🔍 Search tasks by title
- 🎯 Filter tasks by status
- 📅 Add and manage due dates
- 🔴 Highlight overdue tasks
- 🎨 Responsive UI using Bootstrap
- ⚡ Clean architecture using Symfony MVC

---

## 🛠️ Tech Stack

- **Backend:** PHP (Symfony Framework)
- **Frontend:** Twig + Bootstrap
- **Database:** SQLite
- **ORM:** Doctrine

---

## 📸 Screenshots

### 🏠 Task List
![Task List](screenshots/taskhome.png)

### ➕ Create Task
![Create Task](screenshots/create.png)

### ✏️ Edit Task
![Edit Task](screenshots/edit.png)

## ⚙️ Installation

```bash
git clone https://github.com/santhosh1188/task-manager-symfony.git
cd task-manager-symfony
composer install
php bin/console doctrine:schema:update --force
symfony server:start