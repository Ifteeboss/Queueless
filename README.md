# QueueLess – Online Appointment & Queue Management System

QueueLess is a web-based appointment and queue management system designed to help customers book services without waiting in long physical queues.

The platform connects customers with service providers and allows administrators to manage users, provider approvals, and platform activities.

## Features

### 1. Customer

- Customer registration and login.
- Browse available shops.
- View shop details and available services.
- Book services and generate queue tokens.
- View booking history in My Appointments.
- Track appointment status.
- View estimated service time and messages from providers.

### 2. Service Provider

- Provider registration and login.
- Provider account approval system.
- Provider dashboard.
- Manage shop information.
- Manage available services.
- View customer appointments.
- Approve or reject appointments.
- Update appointment status.
- Provide estimated service time.
- Send messages to customers.

### 3. Admin

- Admin dashboard with platform statistics.
- View and manage registered users.
- View provider information.
- Approve or reject provider applications.
- Block and unblock user accounts.
- Manage platform activities.

## Booking Workflow

QueueLess uses a token-based booking system.

1. Customer selects a shop.
2. Customer chooses an available service.
3. Customer generates a booking token.
4. Provider receives the appointment.
5. Provider updates the estimated service time and sends a message.
6. Customer checks the token and appointment updates from My Appointments.

Token numbers are generated separately for each provider and booking date.

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP
- MySQL
- MySQLi

### Development Environment
- XAMPP
- Apache
- MySQL
- phpMyAdmin
- Git and GitHub

## Project Structure

```text
Queueless/
│
├── admin/
│   ├── admin-dashboard.php
│   ├── admin-providers.php
│   └── admin-users.php
│
├── css/
│   ├── style.css
│   ├── shops.css
│   ├── shop-details.css
│   ├── provider.css
│   ├── admin-dashboard.css
│   ├── admin-providers.css
│   └── admin-users.css
│
├── js/
│   ├── auth.js
│   └── shops.js
│
├── php/
│   ├── db.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── get-shops.php
│   ├── shop-details.php
│   ├── book.php
│   └── my-appointments.php
│
├── Rashed Musharof/
│   ├── provider-dashboard.php
│   ├── provider-appointments.php
│   ├── provider-profile.php
│   ├── provider-sales.php
│   └── provider-services.php
│
├── uploads/
├── login.html
├── shops.html
└── README.md
```

## Installation and Setup

### Requirements

- XAMPP
- PHP
- MySQL
- Web browser

### Step 1: Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### Step 2: Move the Project

Place the project folder inside your XAMPP `htdocs` directory.

Example:

```text
E:\APP\htdocs\Queueless
```

### Step 3: Start XAMPP

Start:
- Apache
- MySQL

### Step 4: Create the Database

1. Open phpMyAdmin.
2. Create a database named:

```text
queueless
```

3. Import the project's database SQL file if available.

### Step 5: Configure Database Connection

Open:

```text
php/db.php
```

Configure the connection according to your local MySQL settings.

### Step 6: Run the Project

Open your browser:

```text
http://localhost/Queueless/
```

To browse shops:

```text
http://localhost/Queueless/shops.html
```

## Database

The project uses MySQL to manage:

- Users
- Providers
- Categories
- Services
- Appointments
- Banners

## Project Status

QueueLess is under active development.

Core customer, provider, and admin functionalities have been implemented. Testing, security improvements, and deployment preparation are ongoing.

## Future Improvements

- Promotional banner management.
- Enhanced security and session handling.
- Improved booking reliability.
- Production deployment.
- Additional reporting and analytics.

## Developer

**QueueLess**  
Developed as an academic and practical web development project.

**Technologies:** PHP, MySQL, HTML, CSS, JavaScript.
