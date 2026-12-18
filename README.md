# QueueLess – Online Appointment Management System

QueueLess is a web-based platform that allows customers to book appointments with service providers without waiting in physical queues.

It connects customers, service providers, managers, and superadmins through a centralized appointment management system.

## Features

### Customer
- Register and log in.
- Browse shops and services.
- View provider details.
- Book appointments.
- View appointment history and status.

### Service Provider
- Manage shop profile and services.
- Manage weekly availability and schedules.
- View customer appointments.
- Approve or reject appointments.
- Update appointment status.
- View sales information.

### Manager
- View platform statistics.
- Review and approve or reject provider applications.
- View customer and provider information.
- Monitor platform activities.

### Superadmin
- Manage customers, providers, and managers.
- Approve or reject provider applications.
- Block and unblock user accounts.
- Create and manage manager accounts.
- Access platform administration features.

## Booking Workflow

1. Customer selects a provider.
2. Customer chooses one or more services.
3. Customer selects an available date and time.
4. The system checks provider availability and appointment capacity.
5. The appointment is submitted to the provider.
6. The provider manages the appointment status.
7. Customers track their appointments through My Appointments.

## Technologies

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP, MySQLi
- **Database:** MySQL
- **Development:** XAMPP, Apache, phpMyAdmin
- **Version Control:** Git, GitHub

## Project Structure

```text
Queueless/
│
├── admin/
│   ├── admin-dashboard.php
│   ├── admin-providers.php
│   ├── admin-users.php
│   └── admin-managers.php
│
├── manager/
│   ├── manager-dashboard.php
│   ├── manager-providers.php
│   └── manager-users.php
│
├── Rashed Musharof/
│   ├── provider-dashboard.php
│   ├── provider-appointments.php
│   ├── provider-profile.php
│   ├── provider-services.php
│   ├── provider-sales.php
│   └── provider-schedule.php
│
├── css/
├── js/
├── php/
├── uploads/
│
├── login.html
├── shops.html
└── README.md
```

## Installation

1. Clone the repository:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

2. Place the project inside XAMPP's `htdocs` directory.

3. Start Apache and MySQL from XAMPP.

4. Create a MySQL database named `queueless`.

5. Import the project's SQL file into phpMyAdmin.

6. Configure the database connection in `php/db.php`.

7. Open the project:

```text
http://localhost/Queueless/shops.html
```

## Project Status

Under active development.

## Developer

**QueueLess** – An academic and practical web development project built with PHP and MySQL.
