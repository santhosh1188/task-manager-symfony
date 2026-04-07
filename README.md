# 🚀 Task Manager Web Application (Symfony)

A full-stack task management application built using Symfony and PHP, designed to manage daily tasks efficiently.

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

## ⚙️ Installation

```bash
git clone https://github.com/santhosh1188/task-manager-symfony.git
cd task-manager-symfony
composer install
php bin/console doctrine:schema:update --force
symfony server:start