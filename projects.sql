CREATE DATABASE IF NOT EXISTS portfolio;
USE portfolio;

CREATE TABLE IF NOT EXISTS projects (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  title    VARCHAR(255) NOT NULL,
  stack    VARCHAR(255),
  description TEXT,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO projects (title, stack, description, sort_order) VALUES
('Employee Scheduling Portal',  'PHP · MySQL · jQuery · Apache', 'Replaced spreadsheet-based scheduling with a web app. Managers set shifts; employees request time off. Automated email notifications on every change.', 1),
('IT Asset Tracker',            'PHP · MySQL · HTML/CSS · AJAX',  'Inventory system for hardware and software licenses. Search, filter, export to CSV. Role-based access for IT staff vs. department heads.', 2),
('Department Intranet Redesign','HTML5 · CSS3 · PHP includes',    'Rebuilt legacy intranet pages to modern accessible standards. Reduced load time by 40%. Added a simple PHP include layer so non-technical staff can update content.', 3),
('Help Desk Request System',    'PHP · MySQL · JavaScript',       'Custom ticket intake and tracking tool. Staff submit requests via web form; IT staff triage and close tickets. Full audit log for compliance reporting.', 4);
