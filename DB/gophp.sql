-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 16, 2026 at 11:58 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gophp`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `hero_heading` varchar(255) NOT NULL,
  `hero_description` text DEFAULT NULL,
  `duration_text` varchar(120) DEFAULT NULL,
  `schedule_text` varchar(120) DEFAULT NULL,
  `mode_text` varchar(120) DEFAULT NULL,
  `mastery_intro` varchar(255) DEFAULT NULL,
  `highlights_intro` varchar(255) DEFAULT NULL,
  `syllabus_button_label` varchar(120) NOT NULL DEFAULT 'Download Detailed Syllabus',
  `syllabus_url` varchar(255) DEFAULT NULL,
  `curriculum_intro` varchar(255) DEFAULT NULL,
  `capstone_intro` varchar(255) DEFAULT NULL,
  `audience_intro` varchar(255) DEFAULT NULL,
  `enroll_heading` varchar(255) NOT NULL DEFAULT 'Ready to enroll?',
  `enroll_description` text DEFAULT NULL,
  `enroll_primary_label` varchar(100) DEFAULT NULL,
  `enroll_primary_url` varchar(255) DEFAULT NULL,
  `enroll_secondary_label` varchar(100) DEFAULT NULL,
  `enroll_secondary_url` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `thumbnail_image` varchar(255) DEFAULT NULL,
  `visibility` enum('show','hidden') NOT NULL DEFAULT 'hidden',
  `seo_meta_title` varchar(255) DEFAULT NULL,
  `seo_meta_description` varchar(320) DEFAULT NULL,
  `seo_meta_keywords` varchar(255) DEFAULT NULL,
  `seo_canonical_url` varchar(255) DEFAULT NULL,
  `seo_og_title` varchar(255) DEFAULT NULL,
  `seo_og_description` varchar(320) DEFAULT NULL,
  `seo_robots_index` tinyint(1) NOT NULL DEFAULT 1,
  `seo_robots_follow` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `slug`, `tagline`, `hero_heading`, `hero_description`, `duration_text`, `schedule_text`, `mode_text`, `mastery_intro`, `highlights_intro`, `syllabus_button_label`, `syllabus_url`, `curriculum_intro`, `capstone_intro`, `audience_intro`, `enroll_heading`, `enroll_description`, `enroll_primary_label`, `enroll_primary_url`, `enroll_secondary_label`, `enroll_secondary_url`, `banner_image`, `thumbnail_image`, `visibility`, `seo_meta_title`, `seo_meta_description`, `seo_meta_keywords`, `seo_canonical_url`, `seo_og_title`, `seo_og_description`, `seo_robots_index`, `seo_robots_follow`, `created_at`, `updated_at`) VALUES
(1, 'Frontend Essentials: HTML, CSS, Bootstrap, JavaScript, ReactJS & Next.js', 'frontend-essentials-html-css-bootstrap-javascript-reactjs-nextjs', 'Become a Production-Ready Frontend Engineer with Modern Web Technologies.', 'Frontend Essentials: HTML, CSS, Bootstrap, JavaScript, ReactJS & Next.js', 'Master HTML5, CSS3, Bootstrap 5, JavaScript ES6+, ReactJS, and Next.js to build lightning-fast, scalable, SEO-optimized web applications. This program blends real-world projects, performance optimization techniques, and modern UI engineering practices to make you job-ready in today’s AI-powered development era.', '14 weeks', 'Weekdays 9:00 AM', 'Online + Offline (Hyderabad)', 'Complete industry-focused curriculum to make you frontend production-ready.', 'Course Highlights', 'Download Detailed Syllabus', 'https://gophp.in', 'Program Curriculum', 'Capstone Projects', 'Whether you are a student, career switcher, or upskilling professional, this program fits.', 'Ready to enroll?', 'Get your seat in the next cohort and start building.', 'Book a Counseling Call', '/contact', 'Request a Callback', '/contact', '1771005335_1a6e480d1da7b664eb87.png', '1771005335_307130231c471d5b2b4e.png', 'show', 'Frontend Essentials: HTML, CSS, Bootstrap, JavaScript, ReactJS &amp;amp;amp;amp;amp; Next.js', 'Master HTML5, CSS3, Bootstrap 5, JavaScript ES6+, ReactJS, and Next.js to build lightning-fast, scalable, SEO-optimized web applications.', 'Frontend Development Course, ReactJS Course with Projects,Next.js Training Program,HTML CSS Bootstrap Course', 'http://gophp.in', 'Frontend Essentials: HTML, CSS, Bootstrap, JavaScript, ReactJS &amp;amp;amp;amp;amp; Next.js', 'Master HTML5, CSS3, Bootstrap 5, JavaScript ES6+, ReactJS, and Next.js to build lightning-fast, scalable, SEO-optimized web applications.', 1, 1, '2026-02-13 17:55:35', '2026-02-14 11:11:50'),
(2, 'Backend & Databases: Node.js, MongoDB, PHP, MySQL, Laravel, CodeIgniter', 'backend-databases-nodejs-mongodb-php-mysql-laravel-codeigniter', 'Build Scalable APIs, Secure Databases & Production-Ready Backend Systems  Duration', 'Master Modern Backend Development & Database Engineering', 'Step into the world of high-performance backend systems and database architecture. This futuristic, project-driven course equips you with real-world expertise in Node.js, MongoDB, PHP, MySQL, Laravel, and CodeIgniter. Learn to design scalable REST APIs, optimize databases', '16 Weeks (Project-Driven)', '11:00AM, Weekdays – 90 Minutes Live + Weekend Project Lab', 'Online / Live Interactive', 'Complete backend engineering curriculum designed to make you production-ready and API-confident.', 'Industry-aligned backend engineering with real deployment experience.', 'Download Detailed Syllabus', 'https://gophp.in', 'Structured backend learning roadmap divided into implementation phases.', 'Work on real-world backend systems to showcase in your portfolio.', 'Whether you are a student or working professional, this backend engineering program is designed for:', 'Ready to Become a Backend Engineer?', 'Build scalable APIs, secure databases, and deploy production-ready applications. This is not just theory — you will build real systems used in modern web applications.', 'Enroll Now', '/contact', 'Request a Callback', '/contact', '1771008071_72111feea044013b5c97.png', '1771008071_7461cfc67ecf85570408.png', 'show', 'Backend Development Course: Node.js, MongoDB, PHP, MySQL, Laravel & CodeIgniter', 'Learn Backend Development with Node.js, MongoDB, PHP, MySQL, Laravel, and CodeIgniter. Build REST APIs, secure authentication systems, and scalable database-driven applications with real-world projects.', 'backend development course, nodejs course, mongodb training, php mysql course, laravel training, codeigniter course, rest api development, database design course, full stack backend', 'http://gophp.in', 'Become a Backend Engineer – Node.js, Laravel & Database Mastery', 'Hands-on backend development course with real projects, API development, authentication systems, and database optimization.', 1, 1, '2026-02-13 18:41:11', '2026-02-13 19:11:16'),
(3, 'Python Full Stack: Python, Django, FastAPI, SQL & Cloud Deployment', 'python-full-stack-python-django-fastapi-sql-cloud-deployment', 'Build Scalable APIs, Enterprise Web Apps & Deploy to Cloud — AI Powered Training', 'Become a Production-Ready Python Full Stack Engineer in 2026', 'Master Python backend development using Django and FastAPI. Build scalable REST APIs, design optimized SQL databases, implement secure authentication systems, and deploy real-world applications to cloud platforms. This AI-integrated full stack program transforms you into a job-ready developer with production-level architecture knowledge.', '16 Weeks (Project-Driven)', 'Weekdays 7:00 PM – 9:00 PM (Live + Recorded Access)', 'Onlien + Offline', 'Complete industry-aligned curriculum designed to make you production-ready Python Full Stack Developer with AI integration skills.', 'Key differentiators and outcomes of this Python Full Stack training program.', 'Download Python Full Stack Detailed Syllabus', 'https://gophp.in', 'Structured curriculum divided into progressive weekly modules with hands-on coding and real-world use cases.', 'Work on real-world, production-grade applications to showcase in your portfolio.', 'This course is designed for learners who want strong backend engineering skills with cloud and AI integration.', 'Ready to Become a Python Full Stack Engineer?', 'Secure your seat in the next batch and start building scalable, cloud-ready applications with AI-powered development practices.', 'Book a Counseling Call', '/contact', 'Download Syllabus', '/contact', '1771055565_f74432d4b376612bd0f8.png', '1771055565_f983e537b1ad8c6d359b.png', 'show', 'Python Full Stack Course – Django, FastAPI, SQL & Cloud Deployment Training', 'Join our AI-powered Python Full Stack course and master Django, FastAPI, SQL, REST APIs, and Cloud Deployment. Build real-world projects and become job-ready in 16 weeks.', 'python full stack course, django training, fastapi course, sql training, rest api development, cloud deployment training, python backend course, ai powered full stack', '/courses/python-full-stack-django-fastapi-cloud', 'Become Job-Ready with Python Full Stack Development', 'Hands-on Python Full Stack training with Django, FastAPI, SQL and Cloud Deployment. Build scalable applications and launch your backend career.', 1, 1, '2026-02-14 07:52:45', '2026-02-14 07:52:55'),
(4, 'Data Science Mastery: Python, Pandas, Machine Learning & Analytics Dashboards', 'data-science-mastery-python-pandas-machine-learning-analytics-dashboards', 'Turn Data into Decisions – AI-Oriented Data Science Training', 'Become a Job-Ready Data Scientist with Python & Machine Learning', 'Master Data Science using Python, Pandas, and Machine Learning fundamentals. Learn how to clean data, analyze trends, build predictive models, and create interactive analytics dashboards. This AI-driven program focuses on real-world datasets and industry-level projects to prepare you for Data Science and Analytics roles in 2026 and beyond.', '14 Weeks', 'Weekdays 6:30 PM – 8:30 PM (Live + Recordings)', 'Online + Practical Lab Sessions', 'Complete practical curriculum designed to build strong Data Science foundations with hands-on projects and AI-oriented applications.', 'Key benefits and career outcomes of this Data Science program.', 'Download Data Science Detailed Syllabus', 'https://gophp.in', 'Structured curriculum divided into weekly modules with hands-on data analysis exercises.', 'Work on real-world business datasets and build portfolio-ready projects.', 'Designed for learners aiming to build careers in Data Science, Analytics, and AI.', 'Ready to Start Your Data Science Journey?', 'Join our AI-oriented Data Science program and start analyzing real-world data, building ML models, and creating interactive dashboards that solve business problems.', 'Book a Free Counseling Call', '/contact', 'Download Syllabus', '/contact', '1771056844_8207845a11cc3ae946ec.png', '1771056844_3651d6b1da716b2ae655.png', 'show', 'Data Science Course – Python, Pandas, Machine Learning & Analytics Training', 'Join our Data Science course and master Python, Pandas, Machine Learning basics, and Analytics Dashboards. Build real-world projects and become job-ready in 14 weeks.', 'data science course, python data science training, pandas course, machine learning basics, analytics dashboard training, ml course for beginners, ai oriented data science', '/courses/data-science-python-ml-analytics', 'Become Job-Ready with Data Science & Machine Learning', 'Hands-on Data Science training with Python, Pandas, ML basics and Analytics Dashboards. Build real-world projects and launch your analytics career.', 1, 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04');

-- --------------------------------------------------------

--
-- Table structure for table `course_audience_items`
--

CREATE TABLE `course_audience_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_audience_items`
--

INSERT INTO `course_audience_items` (`id`, `course_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(24, 2, 'Aspiring Full Stack Developers', 'PHP Developers upgrading to Laravel', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(25, 2, 'Frontend Developers moving into backend', 'Computer Science Students', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(26, 2, 'Freelancers building dynamic applications', 'Developers preparing for backend interviews', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(32, 3, 'Aspiring Full Stack Developers', 'Build strong backend skills with modern frameworks.', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(33, 3, 'Python Beginners', 'Upgrade from basic Python to enterprise web development.', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(34, 3, 'Working Professionals', 'Switch to backend or cloud-focused roles.', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(35, 3, 'Computer Science Students', 'Build real-world portfolio before graduation.', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(36, 3, 'Freelancers & SaaS Builders', 'Develop scalable APIs and deploy client projects confidently.', 4, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(37, 4, 'Aspiring Data Scientists', 'Build strong foundations in data analysis and machine learning.', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(38, 4, 'Python Developers', 'Upgrade skills to analytics and ML-focused roles.', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(39, 4, 'Business Analysts', 'Learn how to analyze data and create insights-driven dashboards', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(40, 4, 'Computer Science Students', 'Gain practical ML experience before graduation.', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(41, 4, 'Working Professionals', 'Transition into Data Science or Analytics roles.', 4, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(42, 1, 'Final-year students building job-ready skills', 'Build a strong portfolio and interview confidence before graduation.', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(43, 1, 'Career switchers moving into frontend development', 'Move into full-stack roles with structured mentorship.', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(44, 1, 'Backend developers upgrading UI skills', 'Solidify fundamentals and gain modern tech exposure.', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(45, 1, 'Freelancers wanting modern UI mastery', 'Upgrade skillset to deliver higher-value projects.', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `course_capstone_projects`
--

CREATE TABLE `course_capstone_projects` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_capstone_projects`
--

INSERT INTO `course_capstone_projects` (`id`, `course_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(24, 2, 'Multi-Vendor Marketplace Backend', 'Complete REST API with authentication, product management, and payment logic.', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(25, 2, 'Enterprise Admin Dashboard', 'Role-based system with reporting, user management, and database optimization.', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(26, 2, 'Secure Blog Platform', 'JWT-based authentication with MongoDB & Node.js backend.', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(31, 3, 'SaaS User Management System', 'Role-based authentication system with JWT, admin dashboard, cloud deployment.', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(32, 3, 'Blog Platform with REST APIs', 'Full CRUD operations, authentication, admin control, API documentation.', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(33, 3, 'E-commerce Backend API', 'Product management, cart system, order processing, secure authentication.', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(34, 3, 'AI-Powered Content Application', 'Integration of AI APIs into Django/FastAPI backend.', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(35, 4, 'Sales Forecasting Model', 'Predict future sales using regression models and visualize insights.', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(36, 4, 'Customer Segmentation Analysis', 'Use clustering techniques to identify customer groups.', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(37, 4, 'Data Analytics Dashboard', 'Build a visual analytics dashboard using real-world data.', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(38, 4, 'Machine Learning Classification Project', 'Predict outcomes using classification algorithms and evaluate performance.', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(39, 1, 'Startup Landing Page (SEO Optimized)', 'Build a modern, responsive, performance-optimized marketing website.', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(40, 1, 'Dynamic Blog Application', 'Create a content-driven React + Next.js application with API integration.', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(41, 1, 'Admin Dashboard UI', 'Build a responsive analytics dashboard using React &amp; Bootstrap.', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(42, 1, 'Portfolio Website', 'Deploy your own developer portfolio using Next.js.', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `course_curriculum_items`
--

CREATE TABLE `course_curriculum_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `timeframe` varchar(120) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_curriculum_items`
--

INSERT INTO `course_curriculum_items` (`id`, `course_id`, `timeframe`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(41, 2, 'Weeks 1–2', 'Backend Foundations', 'How Web Servers Work, HTTP, REST Architecture, JSON, APIs, Postman,Introduction to Backend Ecosystem', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(42, 2, 'Weeks 3–5', 'Node.js + Express.js', 'Node.js Core Modules, Express Routing & Middleware, REST API Development, Authentication with JWT, Project: Task, Management API', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(43, 2, 'Weeks 6–7', 'MongoDB Mastery', 'NoSQL vs SQL, CRUD Operations, Indexing & Aggregation, Mongoose ODM, Project: Blog API with MongoDB', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(44, 2, 'Weeks 8–9', 'PHP & MySQL', 'PHP OOP Concepts, MySQL Joins & Relationships, Secure Login System, Form Handling & Validation, Project: Dynamic CMS', 3, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(45, 2, 'Weeks 10–12', 'Laravel Framework', 'MVC Architecture, Routing & Controllers, Eloquent ORM, Authentication & RBAC, REST API Development, Project: Multi-Role Admin Panel', 4, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(46, 2, 'Weeks 13–14', 'CodeIgniter Framework', 'MVC Pattern, Form Validation, Database Abstraction, API Integration, Project: Lightweight ERP Module', 5, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(47, 2, 'Weeks 15–16', 'Deployment & Optimization', 'Hosting Backend Apps, Database Performance Tuning, Security Best Practices, Final Capstone Deployment', 6, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(56, 3, 'Weeks 1–2', 'Python Core & Advanced Concepts', 'Python syntax, data structures, OOP, file handling, error handling, virtual environments.', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(57, 3, 'Weeks 3–4', 'SQL & Database Architecture', 'Database modeling, normalization, CRUD, joins, indexing, schema design for scalable systems.', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(58, 3, 'Weeks 5–7', 'Django Web Development', 'Models, views, templates, ORM, authentication, role management, admin panel customization.', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(59, 3, 'Weeks 8–9', 'FastAPI & REST API Development', 'Async APIs, request validation, JWT authentication, API documentation, secure endpoints.', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(60, 3, 'Weeks 10–11', 'Authentication & Security Systems', 'JWT, OAuth basics, middleware, token validation, best security practices.', 4, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(61, 3, 'Weeks 12–13', 'AI Integration & Automation', 'AI APIs integration, automation scripts, data processing APIs, intelligent web features.', 5, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(62, 3, 'Weeks 14–15', 'Cloud Deployment & DevOps', 'Docker, Git workflows, CI/CD basics, AWS deployment, production debugging.', 6, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(63, 3, 'Week 16', 'Capstone Project & Interview Preparation', 'Build complete full stack application and prepare for job interviews.', 7, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(64, 4, 'Weeks 1–2', 'Data Manipulation with Pandas', 'DataFrames, indexing, filtering, grouping, merging, cleaning datasets.', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(65, 4, 'Weeks 3–4', 'Data Manipulation with Pandas', 'DataFrames, indexing, filtering, grouping, merging, cleaning datasets.', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(66, 4, 'Weeks 5–6', 'Data Visualization & Insights', 'Matplotlib, Seaborn, visualization techniques, trend analysis.', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(67, 4, 'Weeks 7–9', 'Machine Learning Fundamentals', 'Linear regression, logistic regression, decision trees, k-NN basics.', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(68, 4, 'Weeks 10–11', 'Model Evaluation & Optimization', 'Accuracy metrics, confusion matrix, cross-validation basics.', 4, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(69, 4, 'Weeks 12–13', 'Analytics Dashboards', 'Building interactive analytics dashboards using Python visualization libraries.', 5, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(70, 4, 'Week 14', 'Capstone Project & Career Preparation', 'End-to-end data science project with presentation and interview prep.', 6, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(71, 1, 'Weeks 1–2', 'HTML & Web Architecture', 'HTML5 Deep Dive, Semantic tags for SEO, Forms &amp; Validations, Accessibility standards, Structured content strategy', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(72, 1, 'Weeks 3–4', 'CSS & Responsive Design', 'CSS fundamentals, Flexbox &amp; Grid, Responsive design system, Bootstrap 5 framework, Custom themes &amp; layout design', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(73, 1, 'Weeks 5–6', 'JavaScript Core to Advanced', 'ES6+ features, DOM projects, Async programming, API consumption, Mini dynamic applications', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(74, 1, 'Weeks 7–8', 'ReactJS Development', 'Component-based architecture, Hooks deep dive, Controlled forms, Routing concepts, API integration, State management basics', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(75, 1, 'Weeks 9–10', 'Next.js & Modern Deployment', 'SSR vs CSR, Dynamic routing, SEO best practices, Performance optimization, Deployment &amp; production build', 4, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(76, 1, 'Weeks 11–12', 'Capstone & Portfolio', 'Build real-world application, Code review sessions, Optimization &amp; refactoring, Interview preparation', 5, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `course_highlights`
--

CREATE TABLE `course_highlights` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `highlight_text` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_highlights`
--

INSERT INTO `course_highlights` (`id`, `course_id`, `highlight_text`, `sort_order`, `created_at`, `updated_at`) VALUES
(41, 2, 'Live API development sessions', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(42, 2, 'Build complete Admin Dashboard (Laravel)', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(43, 2, 'Develop REST API with Node.js + MongoDB', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(44, 2, 'Create Authentication & Authorization Systems', 3, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(45, 2, 'Deploy applications to Cloud Hosting', 4, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(46, 2, 'Database optimization & indexing deep dive', 5, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(47, 2, 'Interview preparation with backend scenario questions', 6, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(48, 2, 'Git & version control workflow', 7, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(56, 3, '120+ Hours of Live Interactive Sessions', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(57, 3, 'Real-Time Production-Level Projects', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(58, 3, 'AI-Oriented Development Approach', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(59, 3, 'Cloud Deployment Experience', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(60, 3, 'Resume + GitHub Optimization', 4, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(61, 3, 'Mock Interviews & Career Guidance', 5, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(62, 3, 'Industry-Standard Code Architecture', 6, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(63, 4, '100+ Hours of Practical Data Analysis', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(64, 4, 'Real-World Industry Datasets', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(65, 4, 'AI-Oriented Learning Approach', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(66, 4, 'Project-Based Machine Learning Training', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(67, 4, 'Interactive Analytics Dashboard Creation', 4, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(68, 4, 'Small Batch Personalized Mentorship', 5, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(69, 4, 'Resume & Portfolio Building Support', 6, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(70, 4, 'Interview Preparation for Data Roles', 7, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(71, 1, '100+ Hours of Live Sessions', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(72, 1, '4+ Real Projects', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(73, 1, '1:1 Mentor Feedback', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(74, 1, 'GitHub Portfolio Development', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(75, 1, 'SEO &amp; Performance Engineering', 4, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(76, 1, 'Interview &amp; Placement Support', 5, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(77, 1, 'Production-Level Coding Standards', 6, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `course_mastery_items`
--

CREATE TABLE `course_mastery_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_mastery_items`
--

INSERT INTO `course_mastery_items` (`id`, `course_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(46, 2, 'Node.js Backend Development', 'Build high-performance REST APIs using Express.js, middleware architecture, JWT authentication, and scalable folder structures.', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(47, 2, 'MongoDB Database Engineering', 'Master NoSQL schema design, indexing strategies, aggregation pipelines, and performance optimization techniques.', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(48, 2, 'PHP Core to Advanced', 'Understand server-side scripting, sessions, security best practices, and dynamic web application development.', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(49, 2, 'MySQL Database Optimization', 'Learn relational database design, joins, normalization, indexing, stored procedures, and query performance tuning.', 3, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(50, 2, 'Laravel Framework Mastery', 'Develop enterprise-grade applications using MVC architecture, Eloquent ORM, authentication systems, REST APIs, and role-based access control.', 4, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(51, 2, 'CodeIgniter Rapid Development', 'Create lightweight, fast applications using CodeIgniter’s MVC structure, routing, form validation, and database abstraction layer.', 5, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(52, 2, 'API Security & Authentication', 'Implement JWT, OAuth basics, password hashing, CORS, and secure deployment strategies.', 6, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(60, 3, 'Python Programming Foundations', 'Core Python, OOP, Exception Handling, Virtual Environments, Package Management, API Integration.', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(61, 3, 'SQL & Database Engineering', 'Relational database design, CRUD operations, Joins, Indexing, Query Optimization, Real-world schema design.', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(62, 3, 'Django Enterprise Development', 'MVT architecture, ORM deep dive, authentication, role-based access, admin customization, production setup.', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(63, 3, 'FastAPI High-Performance APIs', 'Async programming, JWT authentication, OpenAPI docs, scalable REST API development.', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(64, 3, 'REST Architecture & Security', 'API versioning, token authentication, middleware, rate limiting, logging and monitoring.', 4, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(65, 3, 'Cloud Deployment & DevOps', 'Docker, Git, CI/CD basics, AWS/Render deployment, environment configurations.', 5, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(66, 3, 'AI Integration in Web Applications', 'Connect AI APIs, build intelligent features, automation scripts, AI-powered SaaS modules.', 6, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(67, 4, 'Python for Data Science', 'Python fundamentals, NumPy, data structures, functions, file handling, working with datasets.', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(68, 4, 'Data Analysis with Pandas', 'Data cleaning, transformation, grouping, merging, filtering, handling missing data, real-world dataset analysis.', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(69, 4, 'Data Visualization', 'Matplotlib, Seaborn, data storytelling, trend analysis, dashboard-ready visual insights.', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(70, 4, 'Machine Learning Basics', 'Supervised vs Unsupervised learning, regression, classification, model evaluation.', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(71, 4, 'Model Building & Evaluation', 'Train-test split, accuracy, precision, recall, confusion matrix, overfitting & underfitting.', 4, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(72, 4, 'Analytics Dashboards', 'Building interactive dashboards using Python visualization tools for business insights.', 5, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(73, 4, 'Real-World Data Problem Solving', 'Case studies in sales forecasting, customer segmentation, and business analytics.', 6, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(74, 1, 'Frontend Foundations', 'HTML5 semantic structure, SEO-friendly markup architecture, Forms, accessibility (ARIA), and best practices, CSS fundamentals, Box Model, positioning, Responsive layouts with Flexbox &amp; Grid, Mobile-first design strategy', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(75, 1, 'Modern UI Engineering', 'Advanced CSS animations &amp; transitions, Custom design systems, Component-based UI thinking, Bootstrap 5 integration, Utility-first styling concepts, Clean UI/UX implementation strategies', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(76, 1, 'JavaScript Mastery (ES6+)', 'Variables, scope &amp; execution context, DOM manipulation, Event-driven architecture, Async JavaScript (Promises, async/await), API integration (Fetch/Axios), Modular JavaScript structure', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(77, 1, 'ReactJS Development', 'JSX &amp; Component architecture, Props, State, Lifecycle, Hooks (useState, useEffect, useRef), Conditional rendering, Dynamic forms &amp; validations, API integration in React, Performance optimization techniques, Reusable component design', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(78, 1, 'Next.js &amp; Performance Engineering', 'Server Components vs Client Components, Routing &amp; Dynamic Routes, SEO Optimization with Meta Tags, SSR, SSG, ISR concepts, Image Optimization, Environment configurations, Deployment strategies (Vercel / Hosting)', 4, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(79, 1, 'Portfolio &amp; Career Prep', 'Resume-ready frontend projects, GitHub optimization, LinkedIn positioning, Mock interviews, Industry-level coding practices', 5, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `course_quick_infos`
--

CREATE TABLE `course_quick_infos` (
  `id` int(11) UNSIGNED NOT NULL,
  `course_id` int(11) UNSIGNED NOT NULL,
  `icon_class` varchar(120) DEFAULT NULL,
  `label` varchar(120) NOT NULL,
  `value` varchar(190) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_quick_infos`
--

INSERT INTO `course_quick_infos` (`id`, `course_id`, `icon_class`, `label`, `value`, `sort_order`, `created_at`, `updated_at`) VALUES
(31, 2, 'bi bi-info-circle', 'Next Batch', 'March 8, 2026', 0, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(32, 2, 'bi bi-clock', 'Class Time', '11:00 AM - 1:00 PM', 1, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(33, 2, 'bi bi-geo-alt', 'Meetings', 'Zoom Meeting', 2, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(34, 2, 'bi bi-wifi', 'Mode', 'Online Only', 3, '2026-02-13 19:11:16', '2026-02-13 19:11:16'),
(39, 3, 'bi bi-info-circle', 'Next Batch', 'April 2nd 2026', 0, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(40, 3, 'bi bi-clock', 'Class Time', '07:00 PM - 09:00 PM', 1, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(41, 3, 'bi bi-geo-alt', 'Meetings', 'Zoom Meeting', 2, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(42, 3, 'bi bi-wifi', 'Mode', 'Online + Offline', 3, '2026-02-14 07:52:55', '2026-02-14 07:52:55'),
(43, 4, 'bi bi-calendar-event', 'Next Batch', 'April 2nd 2026', 0, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(44, 4, 'bi bi-clock', 'Duration', '14 Weeks', 1, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(45, 4, 'bi bi-bar-chart', 'Focus', 'ML & Analytics', 2, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(46, 4, 'bi bi-award', 'Certification', 'Industry-Recognized Certificate', 3, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(47, 4, 'bi bi-people', 'Batch Size', 'Limited to 20 Students', 4, '2026-02-14 08:14:04', '2026-02-14 08:14:04'),
(48, 1, 'bi bi-calendar-event', 'Next Batch', 'March 4, 2026', 0, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(49, 1, 'bi bi-clock', 'Class Time', '9:00 AM - 11:00 AM', 1, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(50, 1, 'bi bi-geo-alt', 'Meetings', 'Zoom Meeting', 2, '2026-02-14 11:11:50', '2026-02-14 11:11:50'),
(51, 1, 'bi bi-wifi', 'Mode', 'Hybrid', 3, '2026-02-14 11:11:50', '2026-02-14 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-02-09-000001', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1770660619, 1),
(2, '2026-02-09-000002', 'App\\Database\\Migrations\\CreateUserActivations', 'default', 'App', 1770660619, 1),
(3, '2026-02-09-000003', 'App\\Database\\Migrations\\CreatePasswordResets', 'default', 'App', 1770660619, 1),
(4, '2026-02-11-000004', 'App\\Database\\Migrations\\AddRoleToUsers', 'default', 'App', 1770974472, 2),
(5, '2026-02-12-000005', 'App\\Database\\Migrations\\CreateCoursesModuleTables', 'default', 'App', 1770974472, 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(191) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `password_hash` varchar(255) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `terms_accepted_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `role`, `password_hash`, `gender`, `mobile`, `avatar`, `is_active`, `terms_accepted_at`, `ip_address`, `email_verified_at`, `last_login_at`, `created_at`, `updated_at`) VALUES
(2, 'rambabburi', 'rambabburi@gmail.com', 'user', '$2y$10$2PMSzi.S9XRth1hZBywq9OuNwWjXTUctylgYqcIHvbXos10.CSBNK', 'male', '7897897894', '1770662292_b7d6333f06b37a5cef5c.jpeg', 1, '2026-02-09 18:26:44', '::1', '2026-02-09 18:27:49', '2026-02-14 18:59:14', '2026-02-09 18:26:44', '2026-02-14 18:59:14'),
(3, 'Admin', 'admin@gophp.local', 'admin', '$2y$10$Hw/zfa4Caw2aFoo32crwn./5Jdq23gh6vcyKNEqapSSR3OcBmf7.6', 'other', '9876543210', NULL, 1, '2026-02-13 09:21:50', '127.0.0.1', '2026-02-13 09:21:50', '2026-02-14 18:59:41', '2026-02-13 09:21:50', '2026-02-14 18:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `user_activations`
--

CREATE TABLE `user_activations` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_activations`
--

INSERT INTO `user_activations` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 2, '0a89d6a4565ef47e55f97b8e0f82b660ce93f037abd084a9d330cd583e88c538', '2026-02-10 18:26:44', '2026-02-09 18:27:49', '2026-02-09 18:26:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `visibility` (`visibility`);

--
-- Indexes for table `course_audience_items`
--
ALTER TABLE `course_audience_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_capstone_projects`
--
ALTER TABLE `course_capstone_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_curriculum_items`
--
ALTER TABLE `course_curriculum_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_highlights`
--
ALTER TABLE `course_highlights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_mastery_items`
--
ALTER TABLE `course_mastery_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `course_quick_infos`
--
ALTER TABLE `course_quick_infos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_activations`
--
ALTER TABLE `user_activations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course_audience_items`
--
ALTER TABLE `course_audience_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `course_capstone_projects`
--
ALTER TABLE `course_capstone_projects`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `course_curriculum_items`
--
ALTER TABLE `course_curriculum_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `course_highlights`
--
ALTER TABLE `course_highlights`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `course_mastery_items`
--
ALTER TABLE `course_mastery_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `course_quick_infos`
--
ALTER TABLE `course_quick_infos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_activations`
--
ALTER TABLE `user_activations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_audience_items`
--
ALTER TABLE `course_audience_items`
  ADD CONSTRAINT `course_audience_items_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_capstone_projects`
--
ALTER TABLE `course_capstone_projects`
  ADD CONSTRAINT `course_capstone_projects_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_curriculum_items`
--
ALTER TABLE `course_curriculum_items`
  ADD CONSTRAINT `course_curriculum_items_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_highlights`
--
ALTER TABLE `course_highlights`
  ADD CONSTRAINT `course_highlights_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_mastery_items`
--
ALTER TABLE `course_mastery_items`
  ADD CONSTRAINT `course_mastery_items_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_quick_infos`
--
ALTER TABLE `course_quick_infos`
  ADD CONSTRAINT `course_quick_infos_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_activations`
--
ALTER TABLE `user_activations`
  ADD CONSTRAINT `user_activations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
