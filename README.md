# 🍵 Tea Page – Web Programming Project

**Author:** Maciej Wieteska
**Project Type:** Full-stack web application
**Technologies:** PHP, MySQL, HTML, CSS, JavaScript, Docker, Bootstrap

---

## 📖 Project Overview

**Tea Page** is a full-stack web application dedicated to tea culture and tea shopping.
The website combines informative articles about tea with a small online shop where registered users can browse products, manage a cart, and place orders.

The main goal of the project was to **build a complete website without external website builders or AI-based platforms**, relying only on knowledge gained during the *Web Programming* course and independent research.

<img width="1206" height="906" alt="index" src="https://github.com/user-attachments/assets/9dcf4f41-1114-4375-b729-e371a300d32e" />

---

## 🎯 Features

* Informational tea articles with images
* Online shop with product pages
* User authentication (register / login / logout)
* Shopping cart with quantity management
* Order checkout and database persistence
* User profile with account deletion
* Fully containerized using Docker
* Responsive UI built with Bootstrap

---

## 🛠️ Technologies Used

### Frontend

* **HTML** – Page structure
* **CSS** – Styling and layout
* **Bootstrap** – Responsive design and UI components
* **JavaScript** – Client-side interaction

### Backend

* **PHP** – Server-side logic, sessions, authentication
* **MySQL** – Database for users, articles, products, and orders

### Infrastructure

* **Docker & Docker Compose** – Containerized environment
* **phpMyAdmin** – Database administration interface

---

## 📁 Project Structure

```text
/Tea                         # Main project directory
│   docker-compose.yml       # Docker configuration
│   Dockerfile
│
├── docker
│   └── mysql-init
│       └── tea_db.sql       # Database initialization script
│
└── public                   # Frontend (publicly accessible)
    │   index.php
    │   login.php
    │   register.php
    │   ...
    ├── css
    │   └── style.css
    │
    ├── fonts
    │   └── ...
    │
    ├── img
    │   ├── articles
    │   └── shop
    │
    ├── js
    │   └── script.js        # Reserved for future use
    │
    └── src                  # Backend PHP logic
        ├── add_to_cart.php
        ├── check_user.php
        ...
```

---

## 🖥️ Application Architecture

The application follows a **three-layer architecture**:

1. **Presentation Layer (Frontend)**
   User-facing PHP pages rendering HTML and Bootstrap components.

2. **Application Logic Layer (Backend)**
   PHP scripts handling authentication, cart operations, and orders.

3. **Data Layer (Database)**
   MySQL database accessed through PHP using secure connections.

Some frontend pages (e.g. `article_menu.php`) directly retrieve data from the database for simple, non-critical operations.

---

## 🗄️ Database Design

The database consists of **7 tables**, grouped into three main categories:

### Articles

* Stores article content, preview text, images, and creation date
* Images stored as file paths

### Shop Goods

* Product information, price (decimal), quantity, images, and description
  <img width="1918" height="911" alt="Usucha" src="https://github.com/user-attachments/assets/2615613b-7415-4e43-8ee1-f8940ff14508" />
### Orders

* Orders linked to users via `user_id`
* Order items linked to orders via `order_id`
* Allows tracking of purchased products and quantities

  <img width="1918" height="908" alt="profile" src="https://github.com/user-attachments/assets/1a90a091-6970-46f2-b34c-2deb6b5aa0a8" />
---

## 🚀 Deployment (Docker)

The application runs using **Docker Compose** with the following services:

| Service        | Description                                        |
| -------------- | -------------------------------------------------- |
| **web**        | Apache + PHP 8.2 with MySQL extensions (port 8080) |
| **db**         | MySQL 8.0 database initialized via SQL script      |
| **phpmyadmin** | Web interface for database management              |

---

## ⚙️ Database Configuration

Default database credentials:

```text
MYSQL_DATABASE = tea_db
MYSQL_USER     = tea_user
MYSQL_PASSWORD = teapassword
```

These values are defined in the Docker configuration.

---

## 👤 User Functionality

* Register with validation rules:
  * Age ≥ 18 and birth year ≥ 1900
  * Unique username and email
  * Password length 8–20 with allowed characters
    
* Login / logout
* Add products to cart

* Modify cart quantities (within stock limits)
* Checkout and place orders
* View orders in the database
* Delete account via profile page

    <img width="1918" height="908" alt="login" src="https://github.com/user-attachments/assets/cdd0a59b-904b-4326-942e-816946793a48" />
---

## 🧪 Notes

* The website requires users to be logged in to add items to the cart.
* Non-logged users are redirected to the login page.
* All orders and order items are stored persistently in the database. 
