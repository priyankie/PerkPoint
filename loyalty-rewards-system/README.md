# 🎁 PerkPoint – Customer Loyalty Rewards System

**PerkPoint** is a web-based customer loyalty and rewards management system developed using Core PHP and MySQL. The application is designed for factories that manufacture and sell physical products in boxes.

The system allows customers to earn reward points by purchasing products and submitting valid purchase claims. Customers can track their accumulated points and rewards, while the factory owner can manage customers, monitor transactions and control the loyalty program through an administrative dashboard.

## ✨ Key Features

### 👤 Customer Module
- Customer registration and login.
- Secure customer authentication.
- Customer dashboard.
- View available reward points.
- Track earned and redeemed points.
- View transaction history.
- Redeem eligible reward points.

### 🎁 Loyalty & Rewards System
- Automatically calculate reward points based on eligible purchases.
- Add earned points to the customer's account.
- Maintain customer reward balances.
- Allow customers to redeem accumulated points.
- Maintain a record of reward transactions.

### 🏭 Employer / Factory Admin Module
- Secure admin login.
- Admin dashboard with reward statistics.
- Manage registered customers.
- Manage products and reward configurations.
- Monitor customer purchases and reward transactions.
- Manage reward points and redemption activities.
- View customer loyalty activity.

### 🛡️ Fraud Prevention & Security
- Validate purchase claims.
- Prevent duplicate use of the same purchase code.
- Maintain unique purchase records.
- Use database transactions for reward operations.
- Apply server-side input validation.
- Protect customer and administrator accounts.
- Maintain transaction records for monitoring.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP (Core PHP) | Backend development |
| MySQL | Database management |
| InnoDB | Transaction management and relational integrity |
| HTML5 | Frontend structure |
| CSS3 | Styling and responsive design |
| JavaScript | Interactive functionality |
| XAMPP | Local development environment |
| Apache | Web server |

## 📂 Project Structure

```text
PerkPoint_Loyalty_Rewards_System/
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   └── ...
│
├── customer/
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   └── ...
│
├── app/
│   ├── config/
│   ├── includes/
│   └── functions/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── database/
│   └── database.sql
│
├── ASSUMPTIONS.md
├── AI_LOG.md
├── ARCHITECTURE.md
├── .env.example
├── .gitignore
└── README.md
```

*Note: This is an illustrative structure. Update it according to your actual repository.*

## ⚙️ Installation & Setup

Follow these instructions to run PerkPoint on your local machine.

### 1. Prerequisites

Install the following:
- XAMPP
- PHP
- MySQL
- Web browser

### 2. Clone the Repository

Open your terminal and execute:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Alternatively, download the repository as a ZIP file and extract it.

### 3. Move the Project Folder

Place the extracted project inside:

```text
C:\xampp\htdocs\
```

### 4. Start XAMPP Services

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 5. Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `perkpoint_loyalty`.
3. Select the newly created database.
4. Import the SQL file provided in the project.
5. Ensure the database tables use the InnoDB storage engine.

### 6. Configure Database Connection

Update the database configuration according to your local MySQL credentials.

Example:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "perkpoint_loyalty";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
```

Use the actual configuration file and database name from your project.

### 7. Run the Application

Open your browser and visit:

```text
http://localhost/PerkPoint_Loyalty_Rewards_System/
```

The application should now be accessible locally.

## 🗄️ Database Management

PerkPoint uses **MySQL with the InnoDB storage engine**.

InnoDB provides:

- Transaction support.
- Foreign key constraints.
- Data consistency.
- Referential integrity.
- Reliable reward-point updates.
- Safe handling of concurrent database operations.

These capabilities are particularly important when customers earn or redeem reward points.

## 🔄 How the System Works

1. A customer registers and logs into the application.
2. The customer purchases eligible factory products.
3. The customer submits the required purchase proof.
4. The system validates the purchase and checks for duplicate claims.
5. Valid purchases are processed.
6. Reward points are credited to the customer's account.
7. The customer can view their updated balance and redeem eligible rewards.
8. The factory administrator monitors customer activity and reward transactions.

## 🧪 Testing

The following test scenarios should be checked:

| Test Case | Expected Result |
|---|---|
| Customer registration | Account is created successfully |
| Customer login | Valid customer can log in |
| Invalid login | Access is rejected |
| Purchase submission | Valid purchase is recorded |
| Duplicate purchase claim | Duplicate is rejected |
| Reward calculation | Correct points are credited |
| Points redemption | Eligible points are deducted |
| Insufficient points | Redemption is rejected |
| Admin login | Authorized admin accesses dashboard |
| Customer management | Admin can manage customer records |
| Transaction monitoring | Reward history is displayed |

## 🔐 Security Considerations

- Passwords should be securely hashed.
- Server-side validation should be applied.
- Duplicate purchase claims should be prevented.
- Database transactions should protect reward balance updates.
- Administrative pages should require authentication.
- Sensitive credentials should not be committed to GitHub.

## 🚀 Future Enhancements

- Mobile application integration.
- SMS and email reward notifications.
- Advanced customer analytics.
- Multiple factory product categories.
- Automated fraud detection.
- QR-based product verification.

## 👩‍💻 Author

**Priyanki**

GitHub: https://github.com/priyankie

---

*Developed as an academic project to demonstrate AI-assisted software development, database management, customer loyalty systems and practical problem-solving.*
