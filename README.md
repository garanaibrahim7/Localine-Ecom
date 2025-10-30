# 🏪 Localine – Local E-Commerce Platform  
**Localine = Local + Online**  

A simple local e-commerce system built with **Core PHP**, **HTML**, **CSS**, and **JavaScript** as part of the **BCA Semester 5** curriculum.  

Localine connects **local store owners** with **local customers**, allowing shops to list products online and customers to browse, buy, and track their orders — all within their community.

---

## 🚀 Features

### 👤 Client Module
- Register and log in securely  
- Browse available products  
- Add items to cart  
- Purchase products using saved or custom addresses  
- View and track orders  

### 🛍️ Admin Module
- Admin authentication (login/logout)  
- Manage products and stock levels  
- Handle and update customer orders  

---

## ⚙️ Tech Stack
| Component | Technology |
|------------|-------------|
| Frontend | HTML, CSS, JavaScript |
| Backend | Core PHP |
| Database | MySQL |
| Server | Apache (WAMP recommended) |

---

## 📦 Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/Localine.git
   ```

2. **Move the project folder** to your web server directory:
   ```
   C:/wamp64/www/    //if you're using WAMP
   ```
   
   ```
   C:/xampp/htdocs/    //if you're using XAMP
   ```

3. **Import the database**
   - Open **phpMyAdmin**
   - Create a new database named `localine`
   - Import the provided `/Database File/Localine.sql` file

4. **Configure database connection**
   - Update database credentials in the project’s configuration file (`connection.php`)

5. **Run the project**
   ```
   http://localhost/Localine/
   ```

---

## 🧩 Limitations
This is a **basic prototype** created for academic purposes as Beginner.  
Not implemented (yet):
- Online payment integration  
- Location-based product priority  
- Advanced search and filtering  
- Real-time order tracking  

---

## 🧠 Learning Outcomes
- Hands-on experience with **Core PHP** for backend logic  
- Understanding **CRUD operations** and **session management**  
- Integrating **MySQL** with PHP for dynamic content  
- Building a functional mini e-commerce workflow  

---

## 💡 Future Improvements
- Add secure payment gateway  
- Implement product recommendations  
- Introduce responsive design for mobile users  
- Use frameworks like **Laravel** or **React** for scalability  

---

## Basic Details
Developed by: **Ibrahim Garana**  
Developed for: BCA – Semester 5  
Project Title: *Localine (Local E-Commerce Platform)*  


**“Bringing local stores closer to their customers, one click at a time.”**
