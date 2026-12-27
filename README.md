# Idea Planning – IdeaSpace

<p align="center">
  A Laravel-based web application for organizing,
  managing, and tracking personal ideas.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=black">
  <img src="https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black">
</p>

## About The Project

IdeaSpace is a web-based idea management application
built with Laravel.

It allows users to create, organize, update, and track
their ideas through different statuses.

### Key Features

- User Authentication
- Create, Read, Update, and Delete Ideas
- Idea Status Management
- Filter Ideas by Status
- Upload and Manage Images
- Add External Links
- Manage Actionable Steps
- User Profile Management
- Form Validation

## Application Screenshots

### Dashboard
![Dashboard](screenshots/Dashboard.png)

### Create Idea
![Create Idea](screenshots/CreateIdea.png)

### Idea Details
![Idea Details](screenshots/idea-details.png)

### Idea Details
![Idea Details](screenshots/idea-details1.png)

### Edit Idea
![Edit Idea](screenshots/EditIdea.png)

### Profile
![Profile](screenshots/ProfileManagement.png)

## Getting Started

Follow these instructions to set up and run IdeaSpace on your local machine.

### Prerequisites

Make sure you have installed the following tools:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL
- Git

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/theintLwin/idea-planning.git
```

**2. Navigate to the project directory**

```bash
cd idea-planning
```

**3. Install PHP dependencies**

```bash
composer install
```

**4. Install JavaScript dependencies**

```bash
npm install
```

**5. Create the environment configuration file**

For Windows:

```bash
copy .env.example .env
```

**6. Generate the application key**

```bash
php artisan key:generate
```

**7. Configure the database**

Create a new database named `idea_planning` using phpMyAdmin.

Update your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=idea_planning
DB_USERNAME=root
DB_PASSWORD=
```

**8. Run database migrations**

```bash
php artisan migrate
```

**9. Create the storage symbolic link**

```bash
php artisan storage:link
```

**10. Build frontend assets**

```bash
npm run build
```

**11. Start the Laravel development server**

```bash
php artisan serve
```

**12. Open the application**

Visit the following URL in your browser:

```text
http://127.0.0.1:8000
```

### Additional Commands

Run the frontend development server with hot reloading:

```bash
npm run dev
```

Run automated tests:

```bash
php artisan test
```

---

**Note:** Make sure your MySQL server is running before executing database migrations.




