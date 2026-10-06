# R4R Quiz Hub & MCQ Learning Platform

A dynamic PHP and MySQL-based web application for conducting online mock tests, practice quizzes, and interactive multiple-choice question (MCQ) learning modules across various subjects and competitive exam topics.

---

## 🌟 Key Features

- **Dynamic Quiz Hub**: Automatically fetches subjects and tests from MySQL database based on site configuration.
- **Interactive Mock Tests (`mock-test.php`)**:
  - Test-taking interface with radio option selectors.
  - Automatic instant scoring and score submission.
  - Option to re-attempt tests.
- **MCQ Learning Mode (`mcqs-questions-and-anwers.php`)**:
  - Practice and self-study interface.
  - Interactive "Show/Hide Answer" toggle for each question.
- **Responsive Modern UI**: Built with Bootstrap 5.3.3 and custom CSS styling for mobile and desktop screens.
- **SEO & Social Meta Configuration**: Configurable OpenGraph, Twitter Cards, canonical links, keywords, and description metadata via central dynamic config.

---

## 🛠️ Tech Stack

- **Backend**: PHP (PDO MySQL connection)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla ES6), Bootstrap 5.3.3

---

## 📁 Project Structure

```text
r4r_apps/
├── index.php                      # Homepage listing subjects & available quizzes
├── mock-test.php                  # Interactive test taking and scoring module
├── mcqs-questions-and-anwers.php   # Self-study MCQ learning module with answer toggles
├── style.css                      # Custom styles and grid layout definitions
└── common-files/ (external/included)
    ├── config.php                 # Database credentials and site metadata variables
    ├── header.php                 # Common header layout component
    └── footer.php                 # Common footer layout component
```

---

## 🗄️ Database Schema Setup

To set up the MySQL database required by this application, execute the following SQL schema:

```sql
CREATE DATABASE IF NOT EXISTS `r4r_quiz_db`;
USE `r4r_quiz_db`;

-- 1. Subjects Table
CREATE TABLE IF NOT EXISTS `mst_subject` (
  `sub_id` INT AUTO_INCREMENT PRIMARY KEY,
  `sub_name` VARCHAR(255) NOT NULL,
  `sub_desc` TEXT,
  `status` INT DEFAULT 2
);

-- 2. Tests Table
CREATE TABLE IF NOT EXISTS `mst_test` (
  `test_id` INT AUTO_INCREMENT PRIMARY KEY,
  `sub_id` INT NOT NULL,
  `test_name` VARCHAR(255) NOT NULL,
  `test_desc` TEXT,
  `site` VARCHAR(100) NOT NULL,
  FOREIGN KEY (`sub_id`) REFERENCES `mst_subject`(`sub_id`) ON DELETE CASCADE
);

-- 3. Questions Table
CREATE TABLE IF NOT EXISTS `mst_question` (
  `que_id` INT AUTO_INCREMENT PRIMARY KEY,
  `test_id` INT NOT NULL,
  `que_desc` TEXT NOT NULL,
  `ans1` VARCHAR(255) NOT NULL,
  `ans2` VARCHAR(255) NOT NULL,
  `ans3` VARCHAR(255) NOT NULL,
  `ans4` VARCHAR(255) NOT NULL,
  `true_ans` INT NOT NULL, -- Numeric index (1, 2, 3, or 4) indicating correct option
  FOREIGN KEY (`test_id`) REFERENCES `mst_test`(`test_id`) ON DELETE CASCADE
);
```

### Sample Data Insertion

```sql
-- Insert Sample Subject
INSERT INTO `mst_subject` (`sub_id`, `sub_name`, `sub_desc`, `status`) VALUES
(1, 'PHP Programming', 'Test your knowledge on PHP fundamentals, PDO, and web development basics.', 2);

-- Insert Sample Test
INSERT INTO `mst_test` (`test_id`, `sub_id`, `test_name`, `test_desc`, `site`) VALUES
(1, 1, 'PHP Basics Quiz', 'Basic multiple choice test on PHP syntax and PDO functions.', 'default');

-- Insert Sample Questions
INSERT INTO `mst_question` (`que_id`, `test_id`, `que_desc`, `ans1`, `ans2`, `ans3`, `ans4`, `true_ans`) VALUES
(1, 1, 'What does PHP stand for?', 'Personal Home Page', 'PHP: Hypertext Preprocessor', 'Private Home Page', 'Preprocessed Hypertext Page', 2),
(2, 1, 'Which extension is used for PHP files?', '.html', '.js', '.php', '.xml', 3);
```

---

## 🚀 Installation & Configuration

### Prerequisites
- PHP 7.4 or PHP 8.x
- MySQL Server 5.7+ / MariaDB
- Web Server (Apache/Nginx) or PHP Built-in CLI Server

### Setup Steps

1. **Clone or Copy Repository**:
   ```bash
   git clone <repository-url>
   cd r4r_apps
   ```

2. **Configure Database & Site Settings**:
   Ensure `common-files/config.php` defines the required database credentials and configuration variables:
   ```php
   <?php
   $servername = "localhost";
   $username   = "root";
   $password   = "";
   $dbname     = "r4r_quiz_db";
   $site       = "default";

   // SEO metadata variables
   $title              = "R4R Apps – MCQ & Mock Test Portal";
   $meta_desc          = "Practice online MCQs and mock tests for technical skills and competitive exams.";
   $meta_keywords      = "MCQs, mock test, online quiz, PHP practice";
   $meta_author        = "R4R";
   $meta_title         = $title;
   $meta_og_title      = $title;
   $meta_og_desc       = $meta_desc;
   $meta_og_image      = "";
   $meta_og_url        = "";
   $meta_twitter_card  = "summary_large_image";
   $meta_robots        = "index, follow";
   $meta_canonical     = "";
   ?>
   ```

3. **Run the Application Locally**:
   You can quickly test using PHP's built-in web server:
   ```bash
   php -S localhost:8000
   ```
   Open your browser and navigate to `http://localhost:8000`.

---

## 📖 Usage Guide

1. **Browse Quizzes**: Visit the homepage (`index.php`) to see available subjects and topics.
2. **Start Mock Test**: Click **"Start Quiz"** on any test card (`mock-test.php`). Answer the questions and click **Submit** to instantly receive your score.
3. **Learn Mode**: Click **"Learn Quiz"** on any test card (`mcqs-questions-and-anwers.php`). View questions and toggle **"Show/Hide Answer"** to inspect correct answers while studying.

---

## 📄 License

This project is open-source and available for educational and non-commercial usage.
