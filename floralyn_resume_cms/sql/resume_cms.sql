CREATE DATABASE IF NOT EXISTS resume_cms
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resume_cms;

CREATE TABLE IF NOT EXISTS resume (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    location VARCHAR(200) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL,
    github VARCHAR(255) DEFAULT '',
    linkedin VARCHAR(255) DEFAULT '',
    objective TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT 'assets/profile-placeholder.svg',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    skills TEXT NOT NULL,
    sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    period VARCHAR(100) DEFAULT '',
    description TEXT NOT NULL,
    technologies VARCHAR(255) DEFAULT '',
    link VARCHAR(255) DEFAULT '',
    sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS experiences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    organization VARCHAR(200) NOT NULL,
    period VARCHAR(100) DEFAULT '',
    description TEXT NOT NULL,
    sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS activities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    role VARCHAR(150) DEFAULT '',
    period VARCHAR(100) DEFAULT '',
    description TEXT NOT NULL,
    sort_order INT DEFAULT 0
);

INSERT INTO resume (full_name, location, phone, email, github, linkedin, objective)
SELECT 'FLORALYN H. BERNARDO',
'Zamboanga City, Philippines',
'+63-9359670365',
'ae202404182@wmsu.edu.ph',
'flor-glitch-ai (floralyn_bernardo)',
'Floralyn Bernardo | LinkedIn',
'Motivated and detail-oriented Associate in Computer Technology student seeking On-the-Job Training opportunity to apply technical skills in web development, software development, database management, and IT support while contributing to organizational goals and gaining practical industry experience.'
WHERE NOT EXISTS (SELECT 1 FROM resume);

INSERT INTO skills (category, skills, sort_order)
SELECT 'Programming Languages', 'Python, Java, C++, JavaScript, PHP, SQL', 1
WHERE NOT EXISTS (SELECT 1 FROM skills);

INSERT INTO skills (category, skills, sort_order)
SELECT 'Web Development', 'HTML, CSS, Kotlin, Bootstrap', 2
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE category='Web Development');

INSERT INTO skills (category, skills, sort_order)
SELECT 'Database Management', 'MySQL, MongoDB, SQL Server', 3
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE category='Database Management');

INSERT INTO skills (category, skills, sort_order)
SELECT 'Software Tools & Platforms', 'Visual Studio Code, Git/GitHub, Figma, Adobe Creative Suite, Microsoft Office Suite, Google Workspace', 4
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE category='Software Tools & Platforms');

INSERT INTO skills (category, skills, sort_order)
SELECT 'Systems & Concepts', 'Object-Oriented Programming (OOP), Database Design, Data Structures, Algorithms, UI/UX Principles', 5
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE category='Systems & Concepts');

INSERT INTO skills (category, skills, sort_order)
SELECT 'Soft Skills', 'Problem-solving, Communication, Teamwork, Time Management, Adaptability, Customer Service', 6
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE category='Soft Skills');

INSERT INTO projects (title, period, description, technologies, link, sort_order)
SELECT 'Pokémon Viewer', 'April-May, 2025',
'Developed a web-based Pokémon viewer that dynamically fetches and displays Pokémon data using a public API. Implemented interactive Pokémon cards with flip animations to show detailed information such as stats and types. Successfully implemented batch loading and navigation to efficiently display multiple Pokémon entries.',
'HTML, CSS, JavaScript, Bootstrap, PokéAPI',
'florrr12345/pokedex', 1
WHERE NOT EXISTS (SELECT 1 FROM projects);

INSERT INTO projects (title, period, description, technologies, link, sort_order)
SELECT 'Health Connect', 'April-May, 2025',
'Collaborated with a team to develop Health Connect, a system designed to improve access to health-related information and services. Contributed to planning, feature design, and system development as part of a group project.',
'HTML, CSS, JavaScript, Bootstrap',
'Rhaiza-Alberto/Project', 2
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title='Health Connect');

INSERT INTO projects (title, period, description, technologies, link, sort_order)
SELECT 'WMSU Syllabus Approval Portal', 'November-December, 2025',
'Developed a web-based portal for streamlined syllabus submission, review, and approval at Western Mindanao State University, reducing manual processing and delays.',
'HTML, CSS, JavaScript, Python, Django, MySQL, Bootstrap',
'flor-glitch-ai/syllabus_approval_portal', 3
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title='WMSU Syllabus Approval Portal');

INSERT INTO experiences (title, organization, period, description, sort_order)
SELECT 'Immersion Student', 'Zambo Ecozone, Zamboanga City', 'February, 2024',
'Assisted in printing, scanning, encoding, and organizing official documents. Encoded and processed an estimated 30–50 documents per day, coordinated with staff and supervisors, and supported documentation for sustainability-related programs.',
1
WHERE NOT EXISTS (SELECT 1 FROM experiences);

INSERT INTO activities (title, role, period, description, sort_order)
SELECT 'College Student Council', 'General Service-Member', '2024-2025',
'Assisted in planning and executing college-wide events, programs, and student activities. Contributed to organized documentation and smooth event flow.', 1
WHERE NOT EXISTS (SELECT 1 FROM activities);

INSERT INTO activities (title, role, period, description, sort_order)
SELECT 'College Student Council', 'Logistics-Head', '2025-2026',
'Led the logistics team in preparing materials, equipment, and venue arrangements for student council events.', 2
WHERE NOT EXISTS (SELECT 1 FROM activities WHERE role='Logistics-Head');
