-- ============================================================
-- ERP HRIS - Employee Lifecycle Module (Recruitment → Onboarding)
-- Complete Database Schema
-- ============================================================

-- 1. RECRUITMENT MODULE
-- ============================================================

CREATE TABLE IF NOT EXISTS recruitment_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_title VARCHAR(255) NOT NULL,
    department_id INT,
    location VARCHAR(255),
    required_skills TEXT,
    employment_type ENUM('Full Time','Part Time','Contract','Internship','Temporary') DEFAULT 'Full Time',
    min_education VARCHAR(50),
    vacancies INT DEFAULT 1,
    filled INT DEFAULT 0,
    experience_required DECIMAL(4,1) DEFAULT 0,
    application_deadline DATE,
    salary_min DECIMAL(12,2),
    salary_max DECIMAL(12,2),
    currency VARCHAR(10) DEFAULT 'USD',
    job_description TEXT,
    responsibilities TEXT,
    benefits TEXT,
    status ENUM('Draft','Active','On Hold','Closed','Cancelled') DEFAULT 'Draft',
    priority ENUM('Low','Medium','High') DEFAULT 'Medium',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS recruitment_candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    candidate_code VARCHAR(50) UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    nid VARCHAR(100),
    blood_group VARCHAR(10),
    date_of_birth DATE,
    gender ENUM('Male','Female','Other'),
    present_address TEXT,
    permanent_address TEXT,
    resume_path VARCHAR(500),
    photo_path VARCHAR(500),
    current_salary DECIMAL(12,2),
    expected_salary DECIMAL(12,2),
    status ENUM('Applied','Shortlisted','Interview','Selected','Rejected','Offered','Joined') DEFAULT 'Applied',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES recruitment_jobs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS recruitment_interviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    interview_date DATETIME,
    interview_type ENUM('Phone','Video','In-Person','Technical','Panel') DEFAULT 'In-Person',
    interviewer_id INT,
    round INT DEFAULT 1,
    rating DECIMAL(3,1),
    feedback TEXT,
    status ENUM('Scheduled','Completed','Cancelled','Rescheduled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES recruitment_candidates(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS recruitment_offer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    offered_salary DECIMAL(12,2),
    joining_date DATE,
    designation_id INT,
    department_id INT,
    reporting_manager_id INT,
    probation_months INT DEFAULT 6,
    offer_letter_path VARCHAR(500),
    offer_status ENUM('Pending','Accepted','Rejected','Expired') DEFAULT 'Pending',
    offer_sent_at TIMESTAMP NULL,
    offer_accepted_at TIMESTAMP NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES recruitment_candidates(id) ON DELETE CASCADE
);

-- 1b. REFERENCE TABLES (Departments & Designations)
-- ============================================================

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(255) NOT NULL,
    department_code VARCHAR(50),
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS designations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    designation_name VARCHAR(255) NOT NULL,
    designation_code VARCHAR(50),
    department_id INT,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 2. EMPLOYEE MASTER
-- ============================================================

CREATE TABLE IF NOT EXISTS employee_master (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(50) UNIQUE NOT NULL,
    candidate_id INT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(50),
    nid VARCHAR(100),
    blood_group VARCHAR(10),
    date_of_birth DATE,
    gender ENUM('Male','Female','Other'),
    present_address TEXT,
    permanent_address TEXT,
    photo_path VARCHAR(500),
    department_id INT,
    designation_id INT,
    reporting_manager_id INT,
    joining_date DATE,
    gross_salary DECIMAL(12,2),
    employment_status ENUM('Probation','Confirmed','Extended','Terminated','Resigned') DEFAULT 'Probation',
    employee_type ENUM('Permanent','Contract','Internship','Temporary') DEFAULT 'Permanent',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES recruitment_candidates(id) ON DELETE SET NULL
);

-- 3. ONBOARDING PROBATION
-- ============================================================

CREATE TABLE IF NOT EXISTS onboarding_probation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    joining_date DATE,
    probation_month INT DEFAULT 6,
    probation_end DATE,
    review_date DATE,
    review_status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
    overall_score DECIMAL(5,2),
    recommendation ENUM('Confirm','Extend','Terminate','Transfer'),
    remarks TEXT,
    approved_by INT,
    approved_date DATETIME,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employee_master(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS onboarding_appraisal_category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    weight DECIMAL(5,2) DEFAULT 0,
    sort_order INT DEFAULT 0,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS onboarding_appraisal_question (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    question TEXT NOT NULL,
    sort_order INT DEFAULT 0,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES onboarding_appraisal_category(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS onboarding_appraisal_answer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    probation_id INT NOT NULL,
    question_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (probation_id) REFERENCES onboarding_probation(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES onboarding_appraisal_question(id) ON DELETE CASCADE
);

-- 4. ONBOARDING CONFIRMATION
-- ============================================================

CREATE TABLE IF NOT EXISTS onboarding_confirmation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    probation_id INT,
    confirmation_date DATE,
    effective_date DATE,
    salary_revision DECIMAL(12,2),
    designation VARCHAR(255),
    department VARCHAR(255),
    letter_no VARCHAR(100) UNIQUE,
    letter_template_id INT,
    letter_content TEXT,
    status ENUM('Draft','Pending Approval','Approved','Generated','Sent','Acknowledged') DEFAULT 'Draft',
    generated_by INT,
    generated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employee_master(id) ON DELETE CASCADE,
    FOREIGN KEY (probation_id) REFERENCES onboarding_probation(id) ON DELETE SET NULL
);

-- 5. LETTER TEMPLATES
-- ============================================================

CREATE TABLE IF NOT EXISTS letter_template (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(255) NOT NULL,
    module VARCHAR(50) DEFAULT 'confirmation',
    template_html TEXT NOT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 6. HISTORY & AUDIT
-- ============================================================

CREATE TABLE IF NOT EXISTS onboarding_recommendation_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    recommendation ENUM('Confirm','Extend','Terminate','Transfer'),
    remarks TEXT,
    approved_by INT,
    approved_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employee_master(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS employee_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    changed_by INT,
    change_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employee_master(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS onboarding_approval_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    module_type ENUM('probation','confirmation') NOT NULL,
    module_id INT NOT NULL,
    approval_level VARCHAR(100),
    action ENUM('Pending','Approved','Rejected','Returned') DEFAULT 'Pending',
    comment TEXT,
    user_id INT,
    user_ip VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. EMPLOYEE DOCUMENTS
-- ============================================================

CREATE TABLE IF NOT EXISTS employee_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    document_type VARCHAR(100),
    document_name VARCHAR(255),
    file_path VARCHAR(500),
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employee_master(id) ON DELETE CASCADE
);

-- ============================================================
-- INDEXES (safe re-runnable: drop first if exists)
-- ============================================================

DROP INDEX IF EXISTS idx_candidate_job ON recruitment_candidates;
CREATE INDEX idx_candidate_job ON recruitment_candidates(job_id);

DROP INDEX IF EXISTS idx_candidate_status ON recruitment_candidates;
CREATE INDEX idx_candidate_status ON recruitment_candidates(status);

DROP INDEX IF EXISTS idx_offer_candidate ON recruitment_offer;
CREATE INDEX idx_offer_candidate ON recruitment_offer(candidate_id);

DROP INDEX IF EXISTS idx_employee_candidate ON employee_master;
CREATE INDEX idx_employee_candidate ON employee_master(candidate_id);

DROP INDEX IF EXISTS idx_employee_status ON employee_master;
CREATE INDEX idx_employee_status ON employee_master(employment_status);

DROP INDEX IF EXISTS idx_probation_employee ON onboarding_probation;
CREATE INDEX idx_probation_employee ON onboarding_probation(employee_id);

DROP INDEX IF EXISTS idx_probation_status ON onboarding_probation;
CREATE INDEX idx_probation_status ON onboarding_probation(review_status);

DROP INDEX IF EXISTS idx_answer_probation ON onboarding_appraisal_answer;
CREATE INDEX idx_answer_probation ON onboarding_appraisal_answer(probation_id);

DROP INDEX IF EXISTS idx_answer_question ON onboarding_appraisal_answer;
CREATE INDEX idx_answer_question ON onboarding_appraisal_answer(question_id);

DROP INDEX IF EXISTS idx_confirmation_employee ON onboarding_confirmation;
CREATE INDEX idx_confirmation_employee ON onboarding_confirmation(employee_id);

DROP INDEX IF EXISTS idx_confirmation_status ON onboarding_confirmation;
CREATE INDEX idx_confirmation_status ON onboarding_confirmation(status);

DROP INDEX IF EXISTS idx_approval_module ON onboarding_approval_log;
CREATE INDEX idx_approval_module ON onboarding_approval_log(module_type, module_id);

-- ============================================================
-- DEFAULT DATA: Departments & Designations
-- ============================================================

INSERT INTO departments (department_name, department_code) VALUES
('Engineering', 'ENG'),
('Marketing', 'MKT'),
('Finance', 'FIN'),
('Human Resources', 'HR'),
('Design', 'DES'),
('Operations', 'OPS'),
('Sales', 'SAL'),
('IT', 'IT');

INSERT INTO designations (designation_name, designation_code, department_id) VALUES
('Software Engineer', 'SE', 1),
('Senior Developer', 'SD', 1),
('Marketing Specialist', 'MS', 2),
('Financial Analyst', 'FA', 3),
('HR Executive', 'HRE', 4),
('UX Designer', 'UXD', 5),
('Operations Manager', 'OM', 6),
('Sales Representative', 'SR', 7),
('IT Support', 'ITS', 8),
('Team Lead', 'TL', 1);

-- ============================================================
-- DEFAULT DATA: Appraisal Categories & Questions
-- ============================================================

INSERT IGNORE INTO onboarding_appraisal_category (id, category_name, weight, sort_order, active) VALUES
(1, 'Attendance', 15.00, 1, 1),
(2, 'Discipline', 10.00, 2, 1),
(3, 'Job Knowledge', 15.00, 3, 1),
(4, 'Productivity', 15.00, 4, 1),
(5, 'Quality of Work', 15.00, 5, 1),
(6, 'Communication', 10.00, 6, 1),
(7, 'Leadership', 5.00, 7, 1),
(8, 'Initiative', 5.00, 8, 1),
(9, 'Behavior', 5.00, 9, 1),
(10, 'Teamwork', 5.00, 10, 1);

-- Attendance questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(1, 1, 'Punctuality - Arrives on time', 1),
(2, 1, 'Attendance regularity', 2),
(3, 1, 'Leave management', 3);

-- Discipline questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(4, 2, 'Follows company rules and policies', 1),
(5, 2, 'Maintains professional conduct', 2),
(6, 2, 'Accepts and follows instructions', 3);

-- Job Knowledge questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(7, 3, 'Understanding of job responsibilities', 1),
(8, 3, 'Technical competence', 2),
(9, 3, 'Stays updated with industry knowledge', 3);

-- Productivity questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(10, 4, 'Completes work within deadlines', 1),
(11, 4, 'Volume of work output', 2),
(12, 4, 'Efficiency in task execution', 3);

-- Quality of Work questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(13, 5, 'Accuracy of work', 1),
(14, 5, 'Attention to detail', 2),
(15, 5, 'Consistency in quality', 3);

-- Communication questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(16, 6, 'Verbal communication skills', 1),
(17, 6, 'Written communication skills', 2),
(18, 6, 'Listening skills', 3);

-- Leadership questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(19, 7, 'Ability to guide others', 1),
(20, 7, 'Decision-making ability', 2),
(21, 7, 'Takes ownership', 3);

-- Initiative questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(22, 8, 'Proactive approach', 1),
(23, 8, 'Suggests improvements', 2),
(24, 8, 'Willingness to take on additional responsibilities', 3);

-- Behavior questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(25, 9, 'Professional behavior', 1),
(26, 9, 'Positive attitude', 2),
(27, 9, 'Handles pressure gracefully', 3);

-- Teamwork questions
INSERT IGNORE INTO onboarding_appraisal_question (id, category_id, question, sort_order) VALUES
(28, 10, 'Collaborates effectively with team members', 1),
(29, 10, 'Supports colleagues when needed', 2),
(30, 10, 'Contributes to team goals', 3);

-- Default letter template
INSERT IGNORE INTO letter_template (id, template_name, module, template_html, status) VALUES
(1, 'Standard Confirmation Letter', 'confirmation', 'Date: {{CONFIRM_DATE}}\n\nDear {{EMP_NAME}},\n\nSub: Confirmation of Employment\n\nCongratulations!\n\nBased on your performance during the probation period and the recommendation of the review committee, we are pleased to confirm your employment with {{COMPANY}}.\n\nYour confirmation details are as follows:\n\nEmployee Code: {{EMP_CODE}}\nDesignation: {{DESIGNATION}}\nDepartment: {{DEPARTMENT}}\nJoining Date: {{JOIN_DATE}}\nConfirmation Date: {{CONFIRM_DATE}}\nEffective Date: {{EFF_DATE}}\nRevised Salary: {{SALARY}}\n\nWe appreciate your contributions and look forward to your continued growth with the organization.\n\nBest Regards,\n\n{{HR_NAME}}\nHuman Resources Manager\n{{COMPANY}}', 'Active');
