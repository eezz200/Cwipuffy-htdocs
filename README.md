<!-- Capsule Pill Header & Animated Banner -->
<div align="center">
  <img src="https://capsule-render.vercel.app/api?type=soft&color=0:FFB703,50:FFD166,100:FB8500&height=170&section=header&text=%F0%9F%A7%80%20Cwipuffy&fontSize=55&fontColor=3D2500&fontAlignY=42&desc=Sweet%20melts%2C%20cheesy%20bites.&descAlignY=68&descSize=20&animation=fadeIn" width="100%" />

  <!-- Animated Typing Tagline -->
  <img src="https://readme-typing-svg.demolab.com?font=Quicksand&weight=700&size=22&duration=2800&pause=1000&color=E09F3E&center=true&vCenter=true&width=680&lines=Korean+Potato+Cheese+Bread+Ordering+Web;Crispy+Outside+%E2%80%A2+Stretchy+Mozzarella+Inside;Built+with+HTML%2C+CSS%2C+JS%2C+PHP+%26+MySQL" alt="Typing SVG" />

  <br/>

  <!-- Tech & Status Badges -->
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" />
</div>

<br/>

> **Cwipuffy** is a web-based food ordering website specially crafted for **Potato Cheese Bread (Gamchi)**. Customers can browse the menu, calculate order totals in real time, submit custom orders, and track order analytics through a clean, mobile-friendly interface.

---

## 🍞 Signature Menu

<div align="center">

| Variant | Flavor Profile | Price |
| :--- | :--- | :---: |
| 🧀 **Cheese Korean Savory** | Classic savory melted cheese potato bread | **`Rp20.000`** |
| 🌰 **Gamchi Sweet Almond** | Sweet glaze topped with crunchy roasted almonds | **`Rp15.000`** |
| 🍫 **Gamchi Choco Hazelnut** | Rich chocolate hazelnut melt inside soft potato dough | **`Rp20.000`** |
| 🫕 **Gamchi Double Moza** | Extra stretchy double mozzarella cheese pull | **`Rp20.000`** |

</div>

---

## ✨ Core Features

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>🏠 Landing & Storefront</h3>
      <ul>
        <li>Responsive layout (Desktop, Tablet & Mobile)</li>
        <li>Cwipuffy branding, logo & featured showcase</li>
        <li>Product cards with images, descriptions & pricing</li>
        <li>One-click <b>Buy</b> button directly to checkout</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>🛒 Smart Order System</h3>
      <ul>
        <li>Dynamic menu & quantity selector</li>
        <li>Automatic real-time price estimation</li>
        <li>Delivery address & special request notes</li>
        <li>Direct storage into <b>MySQL</b> database</li>
      </ul>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>📋 Order Management & Search</h3>
      <ul>
        <li>Complete table of submitted customer orders</li>
        <li>Displays timestamp, quantity, total & notes</li>
        <li>Instant live search by <b>Name</b>, <b>Menu</b>, or <b>Address</b></li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>📊 Order Statistics Dashboard</h3>
      <ul>
        <li>Total orders counter</li>
        <li>Total items sold summary</li>
        <li>Total revenue calculation</li>
      </ul>
    </td>
  </tr>
</table>

---

## 📁 Project Structure & Setup

<details>
<summary><b>📂 Click to expand folder tree (<code>Cwipuffy/</code>)</b></summary>

```text
Cwipuffy/
├── 🖼️ Assets
│   ├── 1.jpg, 2.jpg, 3.jpg, 4.jpg   # Menu product images
│   ├── home.png                     # Landing page banner/visual
│   └── logo.png                     # Cwipuffy brand logo
│
├── 🎨 Frontend & Storefront
│   ├── home.html                    # Main landing & menu page
│   └── home.css                     # Storefront styling
│
├── 🛒 Order & Admin Pages
│   ├── order.php                    # Order form & MySQL insert handler
│   ├── order.css                    # Order page styling
│   ├── table.php                    # Customer orders list, search & stats
│   └── table.css                    # Dashboard table styling
│
└── 🗄️ Database
    └── cwipuffy.sql                 # MySQL database schema & initial tables
