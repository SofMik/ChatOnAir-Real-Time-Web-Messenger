# ChatOnAir – Real‑Time Web Messenger

## Overview

**ChatOnAir** is a lightweight browser‑based messenger built with **pure PHP, MySQL, and vanilla JavaScript**.  
It demonstrates how to implement real‑time communication using Long Polling, secure authentication, contact management, and dynamic message operations without external frameworks.  
The project was developed as a training exercise to understand how modern messaging systems work internally.
---

## Features

### User Authentication
- Registration with email confirmation (gmail.com) 
- Login and Logout  
- Secure password hashing

### User Profile
- Unique nickname  
- Optional email visibility  
- Avatar upload with default fallback 

### Contacts System
- Search users by nickname or email  
- Add and remove contacts  
- Chats available only between confirmed contacts  

### Messaging
- Real‑time delivery via Long Polling  
- No page reloads  
- Edit, delete, and forward messages  
- Sound notifications  
- Per‑chat mute/unmute option

### Message Operations
- Edit message (right‑click → Edit)  
- Delete message (right‑click → Delete)  
- Forward message to any contact (right‑click → Forward)

### Chats
- One‑to‑one chats  
- Group chats with automatic group naming  
- Dynamic message updates   

### UI
- Responsive layout for desktop and mobile  
- Sliding panels for navigation and contacts 

### Security
- Prepared statements for all database queries  
- XSS protection through output escaping  
- CSRF tokens for all POST requests  
- Access control per chat  
- Users can interact only with chats they belong to 

---

## Test Accounts

Use these accounts for quick testing:

| User  | Email               | Password   |
|-------|----------------------|------------|
| Alice | alice@example.com    | Alicepass  |
| John  | john@example.com     | Johnpass   |
| Emma  | emma@example.com     | Emmapass   |

All passwords are securely hashed in the database.

---

## Requirements

- PHP **8.0+**  
- MySQL **5.7+** or MariaDB **10+**  
- Apache (recommended via XAMPP)  
- Enabled PHP extensions:
  - `mysqli`
  - `pdo_mysql`

---

## Installation

1. Install **XAMPP** (Apache + MySQL).
2. Copy the project folder **ChatOnAir** into the `htdocs` directory.
3. Open **http://localhost/phpmyadmin**.
4. Create a database named **chatonair**.
5. Import the SQL files:
   - `sql/schema.sql`
   - `sql/seed.sql`
6. Configure email settings in:  
   `config/config.php`
7. Run the project in your browser:  
   **http://localhost/ChatOnAir/public/**

---

## Usage

1. Register or log in.  
2. Add contacts using the search tool.  
3. Open a chat and exchange messages in real time.  
4. Right‑click your message to edit, delete, or forward it.  
5. Mute or unmute notifications per chat.  
6. Update your profile information and avatar.

---

## Technical Notes

- Real‑time communication implemented with Long Polling  
- All message operations work without page reload  
- Database follows normalized relational structure  
- Pure ES6 JavaScript, no external libraries  
- MVC‑style project organization

---

## Project Goals

ChatOnAir was created to:

- Build a functional messenger from scratch  
- Understand real‑time communication mechanisms  
- Implement secure authentication  
- Practice MVC architecture  
- Work with normalized relational databases  
- Develop a responsive UI without frameworks  

---

## License

This project is licensed under the **MIT License**.  

---

## Author

**SofMik**  
Student Web Developer  
Project completed as part of the **SkillFactory PHPPRO** course.

---

## Design Prototype

The original UI layout was based on the following Figma design:  
https://www.figma.com/file/fbIHKQglaE3JCNuvlaP5PD/Untitled?node-id=0%3A1

---

## Screenshots

Below are several interface screenshots from the ChatOnAir application.

### Home Page
![Home Page](app/screenshots/screenshot1.png)

### Private Chat Desktop
![Private Chat Desktop](app/screenshots/screenshot2.png)

### Group Chat Desktop
![Group Chat Desktop](app/screenshots/screenshot3.png)

### Profile Settings Mobile
![Profile Settings](app/screenshots/screenshot4.png)

---

## Project Architecture

```text
ChatOnAir/
│
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ChatController.php
│   │   ├── ContactController.php
│   │   ├── GroupController.php
│   │   ├── MessagesController.php
│   │   └── SettingsController.php
│   │
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── MailService.php
│   │   ├── ChatService.php
│   │   ├── MessageService.php
│   │   ├── ContactService.php
│   │   └── UserService.php
│   │
│   ├── Middleware/
│   │   └── AuthRequired.php
│   │
│   ├── Security/
│   │   └── Csrf.php
│   │
│   ├── Helpers/
│   │   └── Validator.php
│   │
│   ├── Core/
│   │   ├── Router.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   └── Session.php
│   │
│   ├── Views/
│   │   └── ... (all UI templates)
│   │
│   ├── sql/
│   │   ├── schema.sql
│   │   └── seed.sql
│   │
│   └── screenshots/
│       └── *.png
│
├── config/
│   ├── config.php
│   └── routes.php
│
├── public/
│   ├── index.php
│   ├── css/
│   ├── js/
│   ├── sounds/
│   └── uploads/
│       └── avatars/
│
├── vendor/
│
├── composer.json
├── composer.lock
└── README.md

