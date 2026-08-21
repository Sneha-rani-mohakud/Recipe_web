# Taste of Home

A responsive, user-friendly recipe discovery and blogging platform designed to make exploring, sharing, and managing homemade recipes seamless and accessible across multiple devices.

---

### Project Overview
**Taste of Home** is a dynamic web application built to bring food enthusiasts together[cite: 1]. It serves as a central hub where users can register accounts, explore a rich variety of meal recipes, read recipe blogs, and manage interactive culinary content with a persistent database backend[cite: 1].

---

### User Flow
* **Registration & Authentication:** New users sign up via `register.html`[cite: 1] or log in via `login.html`[cite: 1], with credentials validated and authenticated through `auth.php`[cite: 1].
* **Browse & Discover:** Visitors land on `index.php`[cite: 1] to view highlighted recipes, meal categories, and featured articles.
* **Explore Recipes:** Users navigate through `recipes.html`[cite: 1] to search and view recipe instructions and ingredients.
* **Read Community Blogs:** Users browse culinary articles, cooking tips, and user-submitted stories via `blogs.php`[cite: 1].
* **Session Management:** Secure sessions track user activity across visits, maintaining state for customized user interactions.

---

### Features
* **User Authentication:** Secure registration and login flow for personalized access[cite: 1].
* **Dynamic Content Rendering:** PHP-driven server-side rendering for real-time blog and recipe delivery[cite: 1].
* **Relational Data Storage:** Structured MySQL schema managing users, recipes, and blogs[cite: 1].
* **Client-Side Interactivity:** Smooth UI transitions and dynamic form validations powered by JavaScript[cite: 1].
* **Responsive Styling:** Custom CSS layout optimized for both desktop and mobile screens[cite: 1].

---

### Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (ES6)[cite: 1] |
| **Backend** | PHP[cite: 1] |
| **Database** | MySQL / MariaDB (`schema.sql`)[cite: 1] |
| **Tools & Environment** | XAMPP / Apache, Git, GitHub |

---

### Architecture
The project follows a modular **Client-Server (Three-Tier)** web architecture:

* **Presentation Layer:** HTML, CSS, JavaScript, and asset files (`IMAGES/`) delivering the user interface in the browser[cite: 1].
* **Logic Layer:** PHP scripts (`auth.php`, `blogs.php`, `index.php`) processing business logic, authentication, and request handling[cite: 1].
* **Data Layer:** Centralized database connection (`db.php`) executing queries against the MySQL relational database structured by `schema.sql`[cite: 1].

---

### Goal
The primary objective of **Taste of Home** is to simplify daily meal preparation by providing a clean, accessible platform for discovering curated recipes, fostering community interaction through food blogs, and promoting homemade cooking practices.
