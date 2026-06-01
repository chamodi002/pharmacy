# 💊 Online Pharmacy Management System

A full-stack web application developed to streamline pharmacy operations by enabling customers to browse medicines, upload prescriptions, place orders, and track deliveries online. The system also provides an administrative dashboard for managing products, prescriptions, orders, and customer inquiries.

## 🚀 Features

### Customer Features

* User registration and authentication
* Browse available medicines
* Product search and selection
* Shopping cart management
* Online order placement
* Prescription upload functionality
* Order tracking
* User profile management
* Contact and support requests

### Administrator Features

* Secure administrator login
* Product management (Create, Read, Update, Delete)
* Order management
* Prescription review and verification
* Customer message management
* Administrative dashboard

---

## 🛠️ Technology Stack

| Category     | Technology                  |
| ------------ | --------------------------- |
| Backend      | PHP                         |
| Database     | MySQL                       |
| Frontend     | HTML5, CSS3, JavaScript     |
| UI Framework | Bootstrap                   |
| Server       | Apache (XAMPP/WAMP/Laragon) |

---

## 📂 Project Structure

```text
pharmacy/
│
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   ├── products.php
│   ├── orders.php
│   ├── prescriptions.php
│   └── messages.php
│
├── includes/
│   └── db.php
│
├── uploads/
│
├── index.php
├── login.php
├── register.php
├── profile.php
├── shop.php
├── cart.php
├── checkout.php
├── upload-prescription.php
├── prescription-details.php
├── order-details.php
├── track-order.php
├── contact.php
└── header_translate.php
```

---

## ⚙️ Installation

### Prerequisites

* PHP 8.0+
* MySQL
* Apache Web Server
* XAMPP, WAMP, or Laragon

### Clone the Repository

```bash
git clone https://github.com/your-username/online-pharmacy-management-system.git
```

### Create Database

```sql
CREATE DATABASE pharmacy_db;
```

### Configure Database Connection

Update the database credentials in:

```text
includes/db.php
```

Example configuration:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "pharmacy_db";
```

### Import Database

Import the provided SQL file into the `pharmacy_db` database using phpMyAdmin or MySQL Workbench.

### Run the Application

Start Apache and MySQL, then open:

```text
http://localhost/pharmacy
```

---


## 🔒 Key Functionalities

* User Authentication
* Prescription Upload Management
* Shopping Cart System
* Order Processing
* Product Management
* Customer Inquiry Handling
* Administrative Dashboard

---

## 🎯 Future Enhancements

* Online payment gateway integration
* Email notifications
* SMS order updates
* Inventory management
* Reporting and analytics
* Mobile application
* Multi-language support

---

## 👨‍💻 Author

**Chamodi Janendra Rajapaksha**

Software Engineering Graduate

**LinkedIn:**
https://www.linkedin.com/in/chamodi-rajapaksha-75a925333/


---

## 📄 License

This project was developed for educational and portfolio purposes.

Feel free to use, modify, and extend this project for learning and non-commercial use.

---

⭐ If you found this project useful, consider giving it a star on GitHub.
