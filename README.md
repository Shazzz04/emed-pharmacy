# 💊 eMed-Pharmacy

**eMed-Pharmacy** is a responsive online pharmacy platform designed to provide users with easy access to medicines and prescription management. It features a secure user system, cart & checkout, admin management of products and orders, and prescription uploads—all built with PHP, MySQL, and CSS.  

## 🧰 Tech Stack
- **Front-end:** HTML5, CSS3  
- **Back-end:** PHP  
- **Database:** MySQL (`db.php` integration)  
- **Design:** Custom CSS  

## 🚀 Key Features
- 👤 **User Authentication:** Secure login and registration system.  
- 🛒 **Cart & Checkout:** Add medicines to cart and process orders.  
- 💊 **Product Management:** Admin can add, edit, and remove products.  
- 🧾 **Orders Management:** Admin can view and manage orders.  
- 📝 **Prescription Upload:** Users can upload prescriptions for validation.  
- 🖥 **Admin Dashboard:** Centralized control over products, orders, and prescriptions.  

## 📁 File Structure Highlights
| File                     | Purpose                                         |
|---------------------------|------------------------------------------------|
| `index.php`               | Homepage / product listing                     |
| `product.php`             | Product list with category filter              |
| `cart.php`                | Shopping cart page                             |
| `checkout.php`            | Order processing                               |
| `register.php`            | User registration                              |
| `login.php`               | User login                                     |
| `logout.php`              | User logout                                    |
| `upload_prescription.php` | Upload prescription functionality             |
| `admin_dashboard.php`     | Admin main dashboard                           |
| `admin_add_product.php`   | Add new products                               |
| `admin_edit_product.php`  | Edit existing products                          |
| `admin_products.php`      | List of all products                            |
| `admin_orders.php`        | View/manage user orders                          |
| `admin_prescriptions.php` | View/manage prescriptions                       |
| `admin_categories.php`    | Add, rename and remove categories               |
| `admin_users.php`         | Manage user roles                               |
| `prescription_file.php`   | Shows a prescription to its owner or an admin   |
| `security.php`            | Sessions, access checks and form tokens         |
| `db.php`                  | Database connection setup                        |
| `functions.php`           | Common PHP functions                             |
| `style_admin.css`         | Admin panel styling                              |
| `style_customer.css`      | Customer-facing styling                          |
| `header.php` / `footer.php` | Common page layout elements                   |

## 🛠 How to Run Locally

1. Start your local server (XAMPP/WAMP/MAMP):  
   - Enable **Apache** and **MySQL**.

2. Import the database:  
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).  
   - Create a new database named `emed_pharmacy`.  
   - Import `emed_pharmacy.sql`.
   - The file has products and categories only. Register an account in the app, then set its `Role` to `Admin` in the `users` table to open the admin pages.

3. Move the project into your server directory:  
   - Example: `xampp/htdocs/pharmacy`.
   - It uses XAMPP's default MySQL login. If yours is different, copy `config.example.php` to `config.php` and fill it in.

4. Open the project in your browser:  
   - [http://localhost/pharmacy/](http://localhost/pharmacy/)

## 🔒 Security
- Passwords are stored as hashes, and new accounts are always customers
- Admin pages check the role, and customers only see their own orders and prescriptions
- Forms that change data carry a token, and database queries use prepared statements
- Prescription files are checked by type, renamed and kept out of direct reach

## 📸 Screenshots
_These show an earlier version. Some layouts look different in the current code._

### 🏠 Home Page
![Home Page 1](screenshots/homepage1.png)  
![Home Page 2](screenshots/homepage2.png)  
![Home Page 3](screenshots/homepage3.png)  
![Home Page 4](screenshots/homepage4.png)  
![Home Page 5](screenshots/homepage5.png)  
![Home Page 6](screenshots/homepage6.png)  

### 🔐 Login Page
![Login Page](screenshots/loginpage.png)  

### 🔐 Register Page
![Register Page](screenshots/registerpage.png)  

### 🛒 Product Pages
![Product Page 1](screenshots/productpage1.png)  
![Product Page 2](screenshots/productpage2.png)  

### 🧾 Checkout Page
![Checkout Page](screenshots/checkoutpage.png)  

### 🏢 Admin Dashboard
![Admin Dashboard 1](screenshots/admindashboard1.png)  
![Admin Dashboard 2](screenshots/admindashboard2.png)  
![Admin Dashboard 3](screenshots/admindashboard3.png)  
![Admin Dashboard 4](screenshots/admindashboard4.png)  
![Admin Dashboard 5](screenshots/admindashboard5.png)  
![Admin Dashboard 6](screenshots/admindashboard6.png)  

### 💊 Upload Prescription
![Upload Prescription](screenshots/uploadprescription.png)  

## 🔮 Future Enhancements

Here are a few improvements planned for future updates:

- **Admin Login Security Upgrade**  
  Add OTP-based login or two-factor authentication for Admin.

- **Role-Based Access Control (RBAC)**  
  Separate permissions for Pharmacist, Delivery Staff, and Admin.

- **Search & Filters for Medicines**  
  Add categories, price filters, and advanced search suggestions.

- **Order Tracking System**  
  Allow users to track order status in real-time.

- **Email Notifications**  
  Send order confirmation, prescription approval, or updates automatically.

- **Analytics Dashboard for Admin**  
  Sales graph, monthly revenue, top-selling products, and inventory insights.

- **Improved UI/UX**  
  More modern theme, animations, and mobile-optimized layouts.

- **API Integration**  
  Convert project into REST API-friendly architecture for future mobile app use.

🏷️ Badges

🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

📊 Repo Stats

![Github Stars](https://img.shields.io/github/stars/Shazzz04/emed-pharmacy?style=for-the-badge)
![Github Forks](https://img.shields.io/github/forks/Shazzz04/emed-pharmacy?style=for-the-badge)
![Repo Size](https://img.shields.io/github/repo-size/Shazzz04/emed-pharmacy?style=for-the-badge)
![Last Commit](https://img.shields.io/github/last-commit/Shazzz04/emed-pharmacy?style=for-the-badge)

## 👩‍💻 About the Developer

**Shaza Faizer** is a final-year Software Engineering student with hands-on experience in **PHP web development**, **UI/UX design**, and building **practical, user-friendly web solutions**. Passionate about creating responsive and dynamic web applications, Shaza focuses on combining **clean code, intuitive interfaces, and functional design** to deliver seamless user experiences.  

Actively pursuing opportunities in **full-stack web development, UI/UX projects, and practical software solutions**.


## 📬 Contact
- 📧 Email: `shazafaizer20@gmail.com`  
- 🌐 [LinkedIn](https://www.linkedin.com/in/shaza-faizer-bb5abb2b4)

