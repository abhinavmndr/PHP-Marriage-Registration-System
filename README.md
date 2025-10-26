# 💍 Marriage Registration Website (PHP + MySQL)

A simple web-based **Marriage Registration System** built with PHP and MySQL.
Users can register, log in, and submit marriage forms, while administrators can review, approve, or reject applications.

This project was developed using **XAMPP**, **phpMyAdmin**, and **PHP 8+**.

---

## 🧩 Features

* User registration and login
* Marriage form submission (with photo uploads)
* Admin dashboard for managing and approving forms
* User-friendly interface for both admin and users
* Secure password hashing using PHP’s `password_hash()`
* Role-based access control (admin vs user)
* Status tracking for applications (Pending / Accepted / Rejected)

---

## 🖥️ Technologies Used

* **Frontend:** HTML, CSS
* **Backend:** PHP 8.0+
* **Database:** MySQL (phpMyAdmin)
* **Server:** XAMPP (Apache + MySQL)

---

## ⚙️ Installation Guide

Follow these steps to set up and run the project on your local machine.

### 1️⃣ Clone or Download the Project

* Download ZIP from GitHub or clone the repo:

  ```bash
  git clone https://github.com/abhinavmndr/PHP-Marriage-Registration-System.git
  ```
* Move the project folder into your XAMPP `htdocs` directory:

  ```
  C:\xampp\htdocs\marriage-registration
  ```

---

### 2️⃣ Start XAMPP

1. Open **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.

---

### 3️⃣ Create the Database

1. Go to your browser and open **phpMyAdmin**:

   ```
   http://localhost/phpmyadmin/
   ```
2. Click **New**, and create a database named:

   ```
   marriage_db
   ```
3. Import the provided SQL file:

   * Click on the `marriage_db` database you just created.
   * Go to the **Import** tab.
   * Choose the file:

     ```
     database/marriage_db.sql
     ```
   * Click **Go**.

This will create all the necessary tables (`users`, `marriage_forms`, etc.).

---

### 4️⃣ Create a Database Connection File

In your project folder, create a new file named:

```
db_connection.php
```

Add the following code:

```php
<?php
$servername = "localhost";
$username = "root";
$password = ""; // leave empty if you're using XAMPP default
$database = "marriage_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

> ⚠️ **Note:** This file should be included in `.gitignore` so your credentials aren’t pushed to GitHub.

---

### 5️⃣ Create an Admin User

By default, only normal users can register through the site.
To make yourself an **admin**, follow these steps:

1. Open **phpMyAdmin** → your `marriage_db` database → table **users**.
2. Register a new user from the website (using the signup page).
3. Find that user in the `users` table.
4. Change the `role` field from:

   ```
   user
   ```

   to

   ```
   admin
   ```
5. Save the changes.

You now have an admin account that can log in to the admin dashboard.

---

### 6️⃣ Run the Project

Open your browser and visit:

```
http://localhost/marriage-registration/
```

Login as:

* **User:** to submit a marriage form.
* **Admin:** to review and approve/reject forms.

---

## 👩‍💻 Usage Instructions

### 👤 For Users:

* Register and log in to your account.
* Fill in the marriage registration form with spouse details and photos.
* Submit the form for approval.
* Check your application status (Pending / Accepted / Rejected).

### 🧑‍⚖️ For Admin:

* Log in using an account with role `admin`.
* Access the admin dashboard.
* View all submitted applications.
* Approve or reject forms.
* Manage user submissions.

---

## 📁 Folder Structure

```
marriage-registration/
├── admin/                # Admin dashboard pages
├── assets/               # CSS, JS, and images
├── database/             # SQL dump (marriage_db.sql)
├── includes/             # Reusable header/footer files
├── uploads/              # Uploaded photos (ignored in .gitignore)
├── db_connection.php     # Database connection file (not uploaded)
├── index.php             # Homepage
├── login.php             # User login
├── register.php          # User registration
├── .gitignore
└── README.md
```

---

## ⚠️ Important Notes

* Keep your **db_connection.php** private — never push it to GitHub.
* The `/uploads/` folder should be writable but **not** version-controlled.
* Use fake or sample data in your `marriage_db.sql` if uploading publicly.
* You can modify the `status` column in `marriage_forms` for testing approvals.

---

## 🧾 License

This project is open-source and free to use for educational purposes.
You may modify and distribute it with proper attribution.

---

**Developed by:** Abhinav Manandhar
📧 *Feel free to fork and improve the project!*
