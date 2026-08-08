# 🧀 Cwipuffy

> *Sweet melts, cheesy bites.*

Cwipuffy is a simple web-based food ordering website for potato cheese bread.  
The website allows customers to explore the available menu, place an order, and view submitted customer orders.

The project is designed with a simple and friendly interface that works on both desktop and mobile devices.

---

## ✨ Features

### 🏠 Home Page
- Responsive landing page
- Cwipuffy branding and logo
- Featured product section
- Product images and descriptions
- Product pricing
- Direct **Buy** button for each product
- Navigation to menu, orders, and customer data
- Responsive layout for desktop, tablet, and mobile

### 🍞 Menu
Currently available menu variants:

- **Cheese Korean Savory** — Rp20.000
- **Gamchi Sweet Almond** — Rp15.000
- **Gamchi Choco Hazelnut** — Rp20.000
- **Gamchi Double Moza** — Rp20.000

### 🛒 Order System
Customers can:
- Enter their name
- Select a menu
- Choose the quantity
- See the estimated total automatically
- Enter their delivery address
- Add a special request
- Submit their order

The order data is stored in the MySQL database.

### 📋 Customer Orders
The customer/order page provides:
- List of submitted orders
- Customer name
- Ordered menu
- Quantity
- Total price
- Address
- Special request
- Order date and time

### 🔎 Search
Customer orders can be searched by:
- Customer name
- Menu name
- Address

### 📊 Order Statistics
The customer page also displays:
- Total orders
- Total items sold
- Total revenue

### 📱 Responsive Design
The interface is optimized for:
- Desktop
- Laptop
- Tablet
- Mobile phone

---

## 🛠️ Technologies

This project uses:

- **HTML5**
- **CSS3**
- **PHP**
- **MySQL**
- **JavaScript**
- **XAMPP** for local development

No external framework or build tool is required.

---

## 📁 Project Structure

```text
Cwipuffy/
│
├── 1.jpg
├── 2.jpg
├── 3.jpg
├── 4.jpg
│
├── home.png
├── logo.png
│
├── home.html
├── home.css
│
├── order.php
├── order.css
│
├── table.php
├── table.css
│
└── cwipuffy.sql
