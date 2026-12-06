 
# QueueLess – Smart Shop Appointment & Queue Management System

**QueueLess** is a web-based appointment and queue management platform designed to make visiting service shops easier and more convenient.

Instead of waiting in long queues, customers can explore available shops, view shop information, check available services, and access appointment booking options.

The platform aims to save customers' time while helping service providers manage their shops and appointments more efficiently.

---

## Project Overview

Many people waste valuable time waiting for everyday services such as haircuts, doctor consultations, and dental appointments.

QueueLess aims to address this problem by providing an online platform where customers can discover service providers, explore their services, and manage appointments through a simple interface.

The project is being developed using **HTML, CSS, JavaScript, PHP, and MySQL**, with PHP handling server-side operations and MySQL managing application data.

## Features

### Customer

- Register a new account and log in.
- Browse available shops stored in the database.
- Search shops by name.
- Filter shops by category, such as Barber, Doctor, Dentist, and others.
- View shop details and available services.
- Access appointment booking options.

### Service Provider

- Register as a service provider.
- Submit shop information during registration.
- Associate shop information with a provider account.
- Wait for admin approval before the shop becomes publicly available.

### Admin

- Separate admin login structure.
- Foundation for managing users and service providers.
- Provider approval workflow through the database.

---

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Frontend functionality and interactivity |
| PHP | Backend logic, authentication, and database operations |
| MySQL | Database management and data storage |
| PDO | PHP database connectivity |
| XAMPP | Local development environment |
| Git & GitHub | Version control and project hosting |

---

## Project Structure

```text
Queueless/
│
├── css/
│   ├── shop-details.css
│   ├── shops.css
│   └── style.css
│
├── js/
│   ├── auth.js
│   └── shops.js
│
├── php/
│   ├── db.php
│   ├── get-shops.php
│   ├── login.php
│   ├── register.php
│   ├── shop-details.php
│   └── test-connection.php
│
├── uploads/
│   └── [uploaded shop images]
│
├── login.html
├── shops.html
└── README.md
```

---

## Backend & Database

QueueLess uses PHP and MySQL to handle application data and backend operations.

### Backend (PHP)

The PHP backend is responsible for:

- Connecting the application to the MySQL database.
- Processing customer and service provider registration.
- Handling user login.
- Retrieving shop information from the database.
- Displaying individual shop details.
- Managing the relationship between user accounts and provider information.

### Database (MySQL)

The project uses a MySQL database named `queueless`.

The main database tables include:

| Table | Purpose |
|---|---|
| `users` | Stores customer, provider, and admin account information |
| `categories` | Stores shop categories |
| `providers` | Stores service provider and shop information |
| `services` | Stores services offered by providers |
| `appointments` | Stores appointment information |
| `banners` | Stores promotional banner information |

Provider information is connected to user accounts through `user_id`. This allows a service provider to have an account and a separate shop profile.

---

## How to Run the Project Locally

QueueLess uses PHP and MySQL, so it should be run through a local server such as XAMPP.

### Prerequisites

- [XAMPP](https://www.apachefriends.org/)
- [Visual Studio Code](https://code.visualstudio.com/)
- A web browser

### Installation Steps

**1. Clone the repository**

```bash
git clone https://github.com/Ifteeboss/Queueless.git
```

**2. Move the project into the XAMPP `htdocs` folder**

For example:

```text
E:\APP\htdocs\Queueless
```

**3. Start XAMPP**

Open the XAMPP Control Panel and start:

- Apache
- MySQL

**4. Create the database**

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create a database named:

```text
queueless
```

Create or import the required database tables before running the application.

**5. Configure the database connection**

Open:

```text
php/db.php
```

Configure the database credentials according to your local MySQL setup.

**6. Run the project**

Open the following URL in your browser:

```text
http://localhost/Queueless/login.html
```

To browse shops directly:

```text
http://localhost/Queueless/shops.html
```

Make sure Apache and MySQL are running before accessing the website.

---

## Current Project Status

**QueueLess is currently under active development.**

The project has progressed from a frontend prototype to a PHP and MySQL-based web application.

### Currently Implemented

- Frontend login interface.
- Customer and service provider registration flow.
- PHP-based registration and login processing.
- MySQL database connection using PDO.
- Database integration for user and provider information.
- Dynamic shop listing from the database.
- Shop search and category filtering.
- Individual shop details page using PHP.
- Provider approval status in the database.

### Under Development

- Complete appointment booking system.
- Automatic token generation.
- Real-time queue tracking.
- Service provider dashboard.
- Admin dashboard and management features.
- Appointment approval, cancellation, and completion.

---

## Future Improvements

- Implement a complete appointment booking system.
- Introduce automatic token generation and queue management.
- Develop dedicated customer, provider, and admin dashboards.
- Add appointment notifications and reminders.
- Implement customer reviews and shop ratings.
- Improve security and application performance.
- Develop real-time appointment status updates.

---

## Developer

**Ifteeboss**

GitHub: [https://github.com/Ifteeboss](https://github.com/Ifteeboss)

Project Repository: [https://github.com/Ifteeboss/Queueless](https://github.com/Ifteeboss/Queueless)

---

**QueueLess – Spend less time waiting, more time living.**
