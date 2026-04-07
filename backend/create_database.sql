-- Create a local MySQL/MariaDB database for the job portal backend
CREATE DATABASE IF NOT EXISTS job_portal
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE job_portal;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Job listings
CREATE TABLE IF NOT EXISTS jobs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  company VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  location VARCHAR(100) NOT NULL DEFAULT 'India',
  salary VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed dummy jobs
INSERT INTO jobs (title, company, description, location, salary) VALUES
('Software Engineer', 'TechWorks Solutions', 'Develop web applications and backend APIs for clients across industries.', 'India', '₹12,00,000'),
('Frontend Developer', 'BrightBridge Innovations', 'Build responsive user interfaces with HTML, CSS, and JavaScript.', 'India', '₹9,50,000'),
('Backend Developer', 'Nexa Digital', 'Design and maintain server-side systems using PHP and MySQL.', 'India', '₹11,00,000'),
('Full Stack Developer', 'PixelForge Labs', 'Work across frontend and backend to deliver complete web solutions.', 'India', '₹14,00,000'),
('Data Analyst', 'Infynity Systems', 'Analyze business data and generate actionable insights for decision-making.', 'India', '₹8,50,000'),
('QA Engineer', 'CloudCraft India', 'Test applications to ensure reliability, performance, and usability.', 'India', '₹7,20,000'),
('DevOps Engineer', 'Quantum Leap Tech', 'Automate deployment processes and manage cloud infrastructure.', 'India', '₹16,00,000'),
('Product Manager', 'DataPulse Analytics', 'Define product strategy and coordinate development teams.', 'India', '₹18,00,000'),
('UI/UX Designer', 'SparkFlow IT', 'Create engaging user interfaces and experiences for web apps.', 'India', '₹10,50,000'),
('Mobile App Developer', 'Horizon Software', 'Build native and hybrid mobile applications for Android and iOS.', 'India', '₹13,00,000'),
('System Administrator', 'Indigo Labs', 'Manage servers and ensure system uptime for mission-critical services.', 'India', '₹9,00,000'),
('Cloud Engineer', 'PrimeWave Solutions', 'Implement cloud architecture and maintain scalable infrastructure.', 'India', '₹19,00,000'),
('Digital Marketing Specialist', 'AppSphere India', 'Manage online campaigns, SEO, and social media strategy.', 'India', '₹7,80,000'),
('Business Analyst', 'BlueOrbit Technologies', 'Translate business requirements into technical specifications.', 'India', '₹11,50,000'),
('Technical Writer', 'UrbanEdge Careers', 'Create documentation and technical guides for software products.', 'India', '₹6,80,000'),
('Project Coordinator', 'Zenith Core', 'Support project planning and track execution across teams.', 'India', '₹8,20,000'),
('Cybersecurity Analyst', 'NovaTech Works', 'Protect systems from threats and monitor security events.', 'India', '₹15,50,000'),
('Machine Learning Engineer', 'CodeSpring India', 'Develop predictive models and machine learning pipelines.', 'India', '₹22,00,000'),
('Database Administrator', 'MatrixWave', 'Maintain databases and optimize query performance.', 'India', '₹13,50,000'),
('IT Support Specialist', 'SilkRoute Tech', 'Provide technical support and troubleshoot end-user issues.', 'India', '₹6,20,000'),
('Sales Engineer', 'ApexCloud', 'Work with sales teams to deliver technical product demos.', 'India', '₹9,80,000'),
('Network Engineer', 'FusionGrid', 'Design and maintain network infrastructure across sites.', 'India', '₹12,50,000'),
('Content Strategist', 'CoreVista', 'Plan and produce content for digital marketing campaigns.', 'India', '₹7,40,000'),
('Scrum Master', 'ByteBloom', 'Facilitate agile ceremonies and remove team blockers.', 'India', '₹12,80,000'),
('Data Engineer', 'Stellar Apps', 'Build ETL pipelines and manage data workflows.', 'India', '₹17,00,000'),
('SEO Specialist', 'NeoWave Systems', 'Improve search engine rankings and drive organic traffic.', 'India', '₹8,90,000'),
('Business Development Executive', 'RapidScale Tech', 'Generate leads and support growth initiatives.', 'India', '₹8,00,000'),
('Software Architect', 'ElevateX India', 'Define architecture for scalable and maintainable systems.', 'India', '₹25,00,000'),
('Mobile UX Designer', 'Skyline Innovations', 'Design intuitive mobile experiences across platforms.', 'India', '₹11,20,000'),
('Cloud Consultant', 'PulseWave Solutions', 'Advise on cloud migration and optimization strategies.', 'India', '₹20,50,000'),
('AI Researcher', 'OrionSoft', 'Research AI models and build innovative intelligence solutions.', 'India', '₹21,00,000'),
('Customer Success Manager', 'VirtualEdge', 'Manage customer relationships and ensure product adoption.', 'India', '₹10,00,000'),
('Finance Analyst', 'TrueNorth Labs', 'Analyze financial metrics and support budgeting processes.', 'India', '₹9,10,000'),
('HR Generalist', 'HelixSphere', 'Support recruitment, employee relations, and HR administration.', 'India', '₹7,60,000'),
('Operations Manager', 'Zenith Bridge', 'Optimize operational processes and support execution.', 'India', '₹14,50,000'),
('Creative Director', 'Lighthouse Data', 'Lead creative campaigns and visual design direction.', 'India', '₹18,80,000'),
('Market Research Analyst', 'PathFinder IT', 'Conduct market analysis and competitive research.', 'India', '₹8,70,000'),
('Blockchain Developer', 'SummitSoft', 'Design blockchain solutions and smart contract systems.', 'India', '₹23,00,000'),
('Technical Recruiter', 'Vortex Systems', 'Source and hire technical talent for engineering teams.', 'India', '₹9,20,000'),
('Information Analyst', 'Vertex Dynamics', 'Analyze information systems and improve data flows.', 'India', '₹10,40,000'),
('Sales Operations Specialist', 'Aurora Tech', 'Streamline sales workflows and reporting processes.', 'India', '₹8,30,000'),
('ERP Consultant', 'Lighthouse Cloud', 'Implement and customize enterprise resource planning systems.', 'India', '₹16,20,000'),
('UI Developer', 'RedBrick Solutions', 'Build polished web UI components and interactions.', 'India', '₹11,70,000'),
('API Developer', 'Visionary Labs', 'Create and manage RESTful APIs for distributed systems.', 'India', '₹14,30,000'),
('Cloud Security Engineer', 'CloudNova', 'Secure cloud deployments and ensure compliance.', 'India', '₹19,40,000'),
('E-commerce Specialist', 'EdgePulse', 'Manage online storefronts and conversion optimization.', 'India', '₹8,80,000'),
('Data Visualization Engineer', 'Trident Software', 'Build dashboards and data visualization solutions.', 'India', '₹12,60,000'),
('Mobile QA Tester', 'SilverLine IT', 'Test mobile apps for quality and performance.', 'India', '₹7,90,000'),
('AI Product Manager', 'PrimeCode India', 'Drive AI product development from concept to launch.', 'India', '₹24,00,000'),
('Site Reliability Engineer', 'TitanWorks', 'Ensure production reliability and manage incidents.', 'India', '₹21,50,000'),
('Software Consultant', 'NexusPoint', 'Advise clients on software best practices and architecture.', 'India', '₹15,80,000');

-- Job applications
CREATE TABLE IF NOT EXISTS applications (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  job_id INT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX (job_id),
  CONSTRAINT fk_application_job FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
