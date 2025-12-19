# Project Documentation: KiddoCredits

## 1. Problem Definition

### 1.1 Introduction
KiddoCredits is a web-based task and reward management system designed to bridge the gap between parents and children regarding household chores and positive behavior reinforcement. In the modern digital age, traditional chore charts are often ignored or lost. KiddoCredits digitizes this experience, making it interactive and engaging for children while providing parents with an easy-to-use management tool.

### 1.2 Need
*   **Motivation**: Children often lack the motivation to complete household chores or homework.
*   **Tracking**: Parents find it difficult to keep track of what tasks have been completed and what rewards are owed.
*   **Financial Literacy**: There is a need to teach children the value of earning and saving "credits" or points to redeem for things they want.
*   **Organization**: A centralized platform is needed to manage tasks, due dates, and rewards without relying on paper notes.

### 1.3 Purpose
The purpose of KiddoCredits is to:
*   Provide a gamified platform where children can earn points for completing tasks.
*   Allow parents to assign specific tasks with due dates and point values.
*   Enable children to redeem their hard-earned points for rewards defined by their parents.
*   Foster a sense of responsibility and achievement in children.

## 2. Objective
The primary objectives of the KiddoCredits project are:
1.  To develop a user-friendly interface for both parents and children.
2.  To implement a secure authentication system for multiple user roles (Parent and Child).
3.  To create a robust database system for tracking tasks, points, and rewards.
4.  To facilitate real-time or near real-time updates of task statuses and point balances.
5.  To provide a "shop" experience where children can browse and redeem rewards.

## 3. System Study

### 3.1 System Overview
The system is built as a web application using a standard LAMP/XAMPP stack (Linux/Windows, Apache, MySQL, PHP). It features two distinct portals:
*   **Parent Portal**: For administrative tasks, child management, task assignment, and reward creation.
*   **Child Portal**: For task viewing, completion marking, and reward redemption.

### 3.2 Fact Finding Techniques
To understand the requirements, the following techniques were conceptually used:
*   **Observation**: Observing how families currently manage chores (often chaotic paper charts).
*   **Brainstorming**: Listing necessary features like "approval queues" to prevent kids from faking task completion.
*   **Literature Review**: Studying existing gamification strategies for child education.

### 3.3 Feasibility Study

#### 3.3.1 Economic Feasibility
The project is economically feasible as it utilizes open-source technologies (PHP, MySQL, Apache) which require no licensing fees. The development cost is primarily time-based. Deployment can be done on any standard shared hosting service, keeping operational costs low.

#### 3.3.2 Technical Feasibility
The system is built on the robust and widely supported PHP and MySQL ecosystem.
*   **Frontend**: HTML5, CSS3, JavaScript (No complex frameworks required, ensuring broad compatibility).
*   **Backend**: PHP 8+ (Mature, stable, and capable of handling the logic).
*   **Database**: MySQL (Reliable relational database for structured data).
The technical requirements are well within the capabilities of standard web servers.

#### 3.3.3 Operational Feasibility
The user interface is designed to be intuitive. Parents with basic web browsing skills can manage the system. Children, being digital natives, will find the gamified interface easy to navigate. No special training is required.

#### 3.3.4 Schedule Feasibility
The project is scoped to be completed within a reasonable timeframe. The modular design (Auth, Parent, Child) allows for parallel development or phased implementation.

#### 3.3.5 Motivational Feasibility
The core concept relies on gamification, which is a proven motivator. By turning chores into a "game" of earning points, the system addresses the motivational feasibility for the end-users (the children).

### 3.4 Cost and Benefit Analysis
*   **Costs**: Development time, Hosting fees (minimal).
*   **Benefits**: Improved household organization, reduced conflict over chores, educational value for children regarding work and reward.

## 4. System Analysis

### 4.1 KiddoCredits Task Flow System (Restaurant Menu Flow Analogy)
*Note: Adapted from "Restaurant Menu Flow" to fit the actual project context.*

The flow of the application mirrors a service request model:
1.  **Menu Creation (Task Assignment)**: The Parent (Manager) creates a "menu" of tasks available for the Child (Customer) to perform.
2.  **Ordering (Task Acceptance)**: The Child views the tasks. Unlike a restaurant where they order food, here they "order" work by accepting/viewing assigned tasks.
3.  **Service (Task Completion)**: The Child performs the task and marks it as "Served" (Completed).
4.  **Billing/Payment (Approval & Points)**: The Parent reviews the work. If satisfactory, they "pay" the child in Points.
5.  **Redemption**: The Child uses points to "buy" Rewards from the catalogue.

### 4.2 Function Details
*   **Authentication**: Secure login for Parents (email/username) and Children (username linked to parent).
*   **Dashboard**: Visual summary of points, pending tasks, and recent activities.
*   **Task Management**: CRUD operations for tasks (Create, Read, Update, Delete).
*   **Reward System**: Inventory of rewards with associated point costs.
*   **Validation**: Server-side and client-side validation to ensure data integrity.

### 4.3 Testing

#### 4.3.1 Types of Testing
*   **Unit Testing**: Testing individual functions (e.g., point calculation logic).
*   **Integration Testing**: Verifying that the Child module correctly updates the database visible to the Parent module.
*   **System Testing**: Testing the entire flow from Login -> Task -> Completion -> Approval -> Redemption.
*   **User Acceptance Testing (UAT)**: Verifying the UI is understandable for the target age groups.

### 4.4 Functional Requirements
*   System must allow Parents to create multiple Child accounts.
*   System must prevent Children from editing task point values.
*   System must deduct points immediately upon Reward redemption.
*   System must persist data securely in the database.

## 5. System Development Cycle

### 5.1 Context Level DFD
```mermaid
graph LR
    Parent[Parent] -- Assigns Tasks, Approves Work --> System(KiddoCredits System)
    Child[Child] -- Completes Tasks, Redeems Rewards --> System
    System -- Task Status, Points Balance --> Parent
    System -- Available Tasks, Rewards --> Child
```

### 5.2 Zero Level DFD
1.  **Auth Process**: Handles Login/Logout.
2.  **Parent Process**: Manages Children, Tasks, Rewards.
3.  **Child Process**: Views Tasks, Updates Status, Redeems Rewards.

### 5.3 First Level DFD (Task Process)
1.  **Parent** inputs Task Details -> **Validate Task** -> **Save to DB**.
2.  **Child** requests Task List -> **Fetch from DB** -> **Display Tasks**.
3.  **Child** marks Complete -> **Update Status** -> **Notify Parent**.

### 5.4 ER Diagram
*   **Parent** (1) ---- (N) **Child**
*   **Parent** (1) ---- (N) **Task**
*   **Child** (1) ---- (N) **Task**
*   **Parent** (1) ---- (N) **Reward**
*   **Child** (1) ---- (N) **Redeemed**

## 6. Data Dictionary

### 6.1 System Design (Database Schema)

**Table: Parent**
| Field | Type | Description |
|-------|------|-------------|
| parent_id | INT (PK) | Unique identifier for the parent |
| parent_name | VARCHAR(100) | Full name of the parent |
| parent_username | VARCHAR(100) | Unique username for login |
| parent_password | VARCHAR(255) | Hashed password |

**Table: Child**
| Field | Type | Description |
|-------|------|-------------|
| child_id | INT (PK) | Unique identifier for the child |
| parent_id | INT (FK) | Link to Parent table |
| child_name | VARCHAR(100) | Name of the child |
| child_points | INT | Current point balance |

**Table: Task**
| Field | Type | Description |
|-------|------|-------------|
| task_id | INT (PK) | Unique identifier for the task |
| task_title | VARCHAR(150) | Short name of the task |
| task_points | INT | Points awarded for completion |
| task_status | VARCHAR(20) | 'pending', 'completed', 'approved' |

**Table: Reward**
| Field | Type | Description |
|-------|------|-------------|
| reward_id | INT (PK) | Unique identifier for the reward |
| reward_cost | INT | Points required to redeem |
| reward_status | VARCHAR(20) | 'active', 'inactive' |

### 6.2 Scheduling
*   **Week 1**: Requirement Gathering & Database Design.
*   **Week 2**: Authentication Module & Parent Dashboard.
*   **Week 3**: Child Dashboard & Task Logic.
*   **Week 4**: Reward System & Integration.
*   **Week 5**: Testing & Bug Fixes.

### 6.3 Estimate of Efforts
*   **Backend Logic**: 40% of effort (PHP/SQL).
*   **Frontend Design**: 30% of effort (HTML/CSS/JS).
*   **Testing/Debugging**: 20% of effort.
*   **Documentation**: 10% of effort.

### 6.4 Modules of KiddoCredits Flow
1.  **Login Module**: Secure entry.
2.  **Dashboard Module**: Overview of stats.
3.  **Task Engine**: Assignment and status tracking.
4.  **Wallet/Points Engine**: Calculation of earnings and spendings.
5.  **Catalogue Module**: Displaying available rewards.

## 7. Screenshots (UI)

*(Note: These are placeholders for the actual screenshots)*

**Figure 7.1: Login Page**
[Insert Screenshot of Login Page showing Parent/Child toggle]

**Figure 7.2: Parent Dashboard**
[Insert Screenshot of Parent Dashboard showing list of children and recent tasks]

**Figure 7.3: Task Assignment**
[Insert Screenshot of the "Add Task" modal/form]

**Figure 7.4: Child Dashboard**
[Insert Screenshot of Child view showing point balance and task list]

## 8. Source Code

The source code is organized as follows:
*   `index.php`: Entry point, redirects to login.
*   `includes/db_connection.php`: Database connection settings.
*   `auth/login.php`: Handles user authentication.
*   `parent/`: Contains all parent-facing logic (dashboard, tasks, rewards).
*   `child/`: Contains all child-facing logic.
*   `assets/`: Images and static resources.

**Sample Code: Database Connection (`includes/db_connection.php`)**
```php
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "KiddoCredits";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```

## 9. Limitations and Future Enhancements

### Limitations
*   **Offline Access**: The system requires an active server connection; it is not a PWA (Progressive Web App) with offline capabilities yet.
*   **Single Parent**: Currently designed primarily for a single parent account managing children (though multiple parents can share credentials).
*   **Notifications**: No email or push notifications are currently implemented.

### Future Enhancements
*   **Mobile App**: Develop a native mobile application (React Native/Flutter).
*   **Notifications**: Implement email or SMS alerts when tasks are completed.
*   **Recurring Tasks**: Add functionality for tasks that repeat daily/weekly automatically.
*   **Analytics**: Advanced charts showing child performance over time.

## 10. References
1.  PHP Documentation: https://www.php.net/docs.php
2.  MySQL Reference Manual: https://dev.mysql.com/doc/
3.  W3Schools (HTML/CSS/JS Resources): https://www.w3schools.com/
