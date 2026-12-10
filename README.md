# QueueLess – Smart Shop Appointment & Queue Management System

**QueueLess** is a web-based appointment and queue management platform designed to make visiting service shops easier and more convenient.

Instead of waiting in long queues, customers can explore available shops, view shop information, check available services, and access appointment booking options.

The platform also provides service providers with a dedicated dashboard to manage their shop information, services, appointments, and sales.

**QueueLess – Spend less time waiting, more time living.**

---

## Project Overview

Many people waste valuable time waiting for everyday services such as haircuts, doctor consultations, and dental appointments.

QueueLess aims to address this problem by providing an online platform where customers can discover service providers, explore their services, and access appointment-related features through a simple interface.

The project is developed using **HTML, CSS, JavaScript, PHP, and MySQL**. PHP handles server-side operations, while MySQL manages application data.

---

## Features

### Customer

- Register a new customer account.
- Log in using email or phone number.
- Browse available shops stored in the database.
- Search shops by name.
- Filter shops by category.
- View individual shop details.
- View shop address, contact information, and opening hours.
- Explore available services, prices, and durations.
- Access appointment booking options.

### Service Provider

- Register as a service provider.
- Submit shop information during registration.
- Wait for admin approval before the shop becomes publicly available.
- Access a dedicated provider dashboard.
- View appointment statistics and sales information.
- View and manage customer appointments.
- Approve or reject pending appointments.
- Update appointment status.
- Add, edit, and delete services.
- Update shop profile information.
- Manage shop opening hours and off days.
- Log out securely.

### Admin & Approval Workflow

- Provider approval status is maintained in the database.
- Only approved shops appear in the public shop listing.
- The database structure supports managing users and service providers.
- A complete admin management interface is still under development.

---

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Frontend functionality and interactivity |
| PHP | Backend logic and server-side processing |
| MySQL | Database management and data storage |
| MySQLi | PHP and MySQL database connectivity |
| XAMPP | Local development environment |
| Git & GitHub | Version control and project hosting |

---

## Project Structure

```text
Queueless/
│
├── css/
│   ├── style.css
│   ├── shops.css
│   ├── shop-details.css
│   └── provider.css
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
│   ├── logout.php
│   └── shop-details.php
│
├── Rashed Musharof/
│   ├── provider-dashboard.php
│   ├── provider-appointments.php
│   ├── provider-profile.php
│   ├── provider-sales.php
│   └── provider-services.php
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
- Handling user authentication using PHP sessions.
- Managing user logout.
- Retrieving approved shops from the database.
- Displaying individual shop details.
- Retrieving available services.
- Managing provider profiles and shop information.
- Managing services offered by providers.
- Handling appointment management operations.
- Retrieving provider dashboard and sales information.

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

Provider information is connected to user accounts through `user_id`. This allows each service provider to have an account and a separate shop profile.

The `providers` table also maintains an approval status to control which shops are visible to customers.

### Database Connectivity

QueueLess uses **procedural MySQLi** for database connectivity and operations.

The database connection is configured in:

```text
php/db.php
```

---

## How to Run the Project Locally

QueueLess uses PHP and MySQL, so it should be run through a local server such as XAMPP.

### Prerequisites

- [XAMPP](https://www.apachefriends.org/)
- [Visual Studio Code](https://code.visualstudio.com/)
- Git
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

The project has progressed from a frontend prototype to a PHP and MySQL-based web application with customer authentication, dynamic shop listings, and provider management functionality.

### Currently Implemented

- Customer and service provider registration.
- PHP-based registration and login processing.
- MySQL database connectivity using procedural MySQLi.
- User authentication and PHP session management.
- Role-based provider and customer login handling.
- Dynamic shop listing from the database.
- Shop search and category filtering.
- Individual shop details page.
- Shop information and service display.
- Provider approval status in the database.
- Dedicated service provider dashboard.
- Provider appointment management.
- Provider profile management.
- Service creation, editing, and deletion.
- Provider sales information.
- Logout functionality.
- Shop image upload support.

### Under Development

- Complete customer appointment booking workflow.
- Automatic token generation.
- Real-time queue tracking.
- Dedicated customer dashboard.
- Admin dashboard and management interface.
- Appointment notifications and reminders.
- Real-time appointment status updates.

---

## Future Improvements

- Implement a complete appointment booking system.
- Introduce automatic token generation and queue management.
- Develop dedicated customer and admin dashboards.
- Add appointment notifications and reminders.
- Implement customer reviews and shop ratings.
- Improve application security and performance.
- Develop real-time appointment status updates.
- Improve the overall user experience.

---

## Developer

**Ifteeboss**

GitHub: https://github.com/Ifteeboss

Project Repository: https://github.com/Ifteeboss/Queueless

---

**QueueLess – Spend less time waiting, more time living.**
