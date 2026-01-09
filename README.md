# V-Track: Smart Office Visitor Log & Security Alert System

V-Track is a modern, web-based Visitor Management System (VMS) designed to replace traditional paper logbooks. It features real-time monitoring, overstay alerts, and role-based access control to enhance workplace security.

![V-Track Logo](assets/images/logo.png)

## 🚀 Key Features

*   **Role-Based Access Control (RBAC)**: Secure panels for Reception, Security, and Admin.
*   **Live Dashboard**: Real-time monitoring of active visitors with AJAX updates (no page reloads).
*   **Smart Overstay Detection**: Automatically flags visitors who exceed their expected duration.
*   **Risky Visitor Intelligence**: Identifies and alerts on visitors with a history of overstaying.
*   **Visitor History & Reports**: searchable logs with date filters and auto-refresh.
*   **Modern UI**: Responsive, glassmorphism design with a professional splash screen.

## 🛠️ Technology Stack

*   **Frontend**: HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5
*   **Backend**: PHP (Native)
*   **Database**: MySQL
*   **Authentication**: PHP Sessions & Password Hashing

## ⚙️ Configuration Details

### Database Settings (`db_connect.php`)
*   **Host**: `localhost`
*   **Database**: `visitor_system`
*   **Username**: `root`
*   **Password**: *(Blank)*
*   **Driver**: PDO (MySQL)

### System Intervals (`assets/js/main.js`)
*   **Overstay Check**: Every 60 seconds
*   **Dashboard Auto-Refresh**: Every 30 seconds
*   **Alerts Check**: Every 30 seconds

### Default User Configuration
The `seed_users.php` script initializes the following accounts (Password for all: `1234`):
1.  **Receptionist** (`reception`)
2.  **Security** (`security`)
3.  **Admin** (`admin`)

## 📝 Installation Guide

Follow these steps to set up the project locally:

### Prerequisites
*   A local server environment like **XAMPP**, **WAMP**, or **MAMP**.
*   **Git** installed on your machine.

### Step 1: Clone the Repository
Open your terminal or command prompt and run (ensure the folder is named `v-track`):
```bash
git clone https://github.com/Dhanush127528/v-track.git v-track
cd v-track
```

### Step 2: Move to Server Directory
Copy the `v-track` folder to your server's root directory:
*   **XAMPP**: `C:\xampp\htdocs\`


### Step 3: Database Setup
1.  Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`).
2.  Create a new database named `visitor_system`.
3.  Click **Import** and select the `database_setup.sql` file from the project folder.
4.  Current DB Credentials in `db_connect.php`:
    *   Host: `localhost`
    *   User: `root`
    *   Password: `` (Blank)
    *   *Note: Update `db_connect.php` if your local MySQL configuration is different.*

### Step 4: Seed Default Users (Important!)
To log in, you need to create the default users with hashed passwords.
1.  Open your browser and navigate to:
    ```
    http://localhost/v-track/seed_users.php
    ```
2.  You should see a success message confirming users have been created.

### Step 5: Start & Test Real-Time Features
To experience the real-time updates (e.g., Reception adding a visitor -> Security seeing it instantly), you must simulate different users. **Do not use tabs in the same browser**, as they share the same login session.

1.  **Browser 1 (Reception)**: Open Chrome/Edge.
    *   URL: `http://localhost/v-track/index.php` (Login as `reception`)
2.  **Browser 2 (Security)**: Open a **Different Browser** or **Guest Mode**.
    *   URL: `http://localhost/v-track/login.php` (Login as `security`)
3.  **Browser 3 (Admin)**: Open **Incognito/Private Window**.
    *   URL: `http://localhost/v-track/login.php` (Login as `admin`)

## 🔐 Default Login Credentials

Use these accounts to test the different roles:

| Role | Username | Password | Access |
| :--- | :--- | :--- | :--- |
| **Receptionist** | `reception` | `1234` | Log Entries, Mark Exits |
| **Security** | `security` | `1234` | Live Dashboard, Alerts |
| **Admin** | `admin` | `1234` | Full History, Risk Reports |

## 📖 Usage Guide

1.  **Receptionist**: Login to log new visitors. Ensure you enter a valid 10-digit phone number.
2.  **Security**: Open the Live Dashboard. Watch for "Red" rows or blinking "Risky" badges.
3.  **Admin**: View historical logs, filter by date, and identify frequent visitors.

## 🤝 Contributing

1.  Fork the project.
2.  Create your feature branch (`git checkout -b feature/AmazingFeature`).
3.  Commit your changes (`git commit -m 'Add some AmazingFeature'`).
4.  Push to the branch (`git push origin feature/AmazingFeature`).
5.  Open a Pull Request.

## 📄 License

Distributed under the MIT License.
