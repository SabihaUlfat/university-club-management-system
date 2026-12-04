# 3. Requirements

This section describes the functional and non-functional requirements of the **University Club Management System (UCMS)**. The requirements define what the system shall do and how effectively it should perform. These requirements will serve as a guideline for developers, testers, and other stakeholders throughout the development process.

## 3.1 Functional Requirements

Functional requirements describe the specific functions and services that the University Club Management System shall provide to its users.

### FR-01: User Registration

**User Story:**
As a student, I want to create an account so that I can access the University Club Management System.

**Confirmation / Acceptance Criteria:**

* The system shall allow users to register using their university information.
* The system shall collect required information such as name, student ID, email, and password.
* The system shall validate the provided information.
* The system shall prevent duplicate accounts using the same student ID or university email.
* The system shall display an appropriate message when registration is successful or unsuccessful.

### FR-02: User Login and Authentication

**User Story:**
As a registered user, I want to log in securely so that I can access features according to my role.

**Confirmation / Acceptance Criteria:**

* The system shall allow users to log in using their registered credentials.
* The system shall verify the user's email/student ID and password.
* The system shall display an error message for invalid credentials.
* The system shall provide different access permissions based on the user's role.
* The system shall allow users to log out securely.

### FR-03: Club Browsing and Search

**User Story:**
As a student, I want to browse and search available university clubs so that I can find clubs that match my interests.

**Confirmation / Acceptance Criteria:**

* The system shall display a list of registered university clubs.
* Users shall be able to search for clubs by name or category.
* The system shall display club information such as name, description, category, and activities.
* Users shall be able to view the details of a selected club.

### FR-04: Club Membership Request

**User Story:**
As a student, I want to request membership in a club so that I can participate in its activities.

**Confirmation / Acceptance Criteria:**

* The system shall allow eligible students to submit membership requests.
* The system shall record the date and status of each request.
* Club administrators shall be able to approve or reject membership requests.
* The system shall notify the student when the request status changes.
* A student shall not be able to submit multiple active requests to the same club.

### FR-05: Club Management

**User Story:**
As a club administrator, I want to manage club information so that members can access accurate and updated information.

**Confirmation / Acceptance Criteria:**

* Authorized club administrators shall be able to create and update club information.
* Administrators shall be able to update club descriptions, activities, contact information, and other relevant details.
* Only authorized users shall be allowed to modify club information.
* Updated information shall be visible to users after successful modification.

### FR-06: Event Management

**User Story:**
As a club administrator, I want to create and manage club events so that members can participate in organized activities.

**Confirmation / Acceptance Criteria:**

* Authorized club administrators shall be able to create events.
* The system shall allow administrators to specify event name, date, time, location, description, and registration deadline.
* Administrators shall be able to update or cancel events.
* Users shall be able to view upcoming and past events.
* The system shall prevent registration after an event's registration deadline.

### FR-07: Event Registration

**User Story:**
As a student, I want to register for club events so that I can participate in them.

**Confirmation / Acceptance Criteria:**

* Users shall be able to register for available events.
* The system shall display the user's registration status.
* The system shall prevent duplicate event registrations.
* The system shall notify users when registration is successful.
* If an event has a participant limit, the system shall prevent registration after the limit is reached.

### FR-08: Announcement Management

**User Story:**
As a club administrator, I want to publish announcements so that members can receive important club information.

**Confirmation / Acceptance Criteria:**

* Authorized administrators shall be able to create announcements.
* The system shall allow announcements to contain a title, message, and publication date.
* Members shall be able to view announcements from clubs they belong to.
* Administrators shall be able to update or remove their announcements.
* New announcements shall be displayed in an appropriate notification or announcement section.

### FR-09: Member Management

**User Story:**
As a club administrator, I want to manage club members so that I can maintain an updated membership list.

**Confirmation / Acceptance Criteria:**

* Authorized administrators shall be able to view club members.
* Administrators shall be able to view relevant member information.
* Administrators shall be able to remove members according to club policies.
* The system shall maintain the current membership status of each member.
* Only authorized club administrators shall have access to member management features.

### FR-10: Admin Management

**User Story:**
As a system administrator, I want to manage users and clubs so that the overall system remains organized and secure.

**Confirmation / Acceptance Criteria:**

* The system administrator shall be able to view registered users and clubs.
* The administrator shall be able to manage user roles and permissions.
* The administrator shall be able to approve or manage club registrations where required.
* The administrator shall be able to deactivate inappropriate or unauthorized accounts.
* Administrative actions shall be restricted to authorized administrators.

### FR-11: Notifications

**User Story:**
As a user, I want to receive notifications about important activities so that I do not miss important club information.

**Confirmation / Acceptance Criteria:**

* The system shall notify users about membership request status changes.
* The system shall notify registered users about relevant event updates.
* The system shall display important club announcements.
* Notifications shall be associated with the relevant user or club activity.

### FR-12: User Profile Management

**User Story:**
As a user, I want to manage my profile so that my information remains accurate.

**Confirmation / Acceptance Criteria:**

* Users shall be able to view their profile information.
* Users shall be able to update permitted profile information.
* The system shall prevent users from changing restricted information without authorization.
* Changes shall be saved after successful validation.

---

## 3.2 Non-Functional Requirements

Non-functional requirements describe the quality, performance, security, and operational characteristics of the University Club Management System.

### NFR-01: Performance

* The system should respond to normal user requests within **2–3 seconds** under normal operating conditions.
* Search results should be displayed without unnecessary delay.
* The system should support multiple users accessing the system simultaneously.

### NFR-02: Security

* User passwords shall be stored securely using appropriate password hashing techniques.
* Users shall only be able to access features permitted by their roles.
* Sensitive user information shall not be accessible to unauthorized users.
* The system shall validate user input to reduce security risks.
* User sessions shall be handled securely.

### NFR-03: Usability

* The system shall provide a simple and user-friendly interface.
* Navigation between major features shall be clear and consistent.
* Important actions shall provide appropriate success or error messages.
* The system should require minimal technical knowledge from users.

### NFR-04: Reliability

* The system should operate reliably during university working hours and major club activities.
* The system shall handle invalid user input without crashing.
* The system should maintain data consistency when multiple users perform operations simultaneously.

### NFR-05: Availability

* The system should be available whenever students and club administrators need to access it.
* Planned maintenance should be communicated to users in advance.
* The system should recover properly after temporary service interruptions.

### NFR-06: Maintainability

* The software shall use a modular architecture so that individual components can be modified without significantly affecting other components.
* Source code shall be organized and documented appropriately.
* New clubs, features, or user roles should be addable with minimal changes to existing functionality.

### NFR-07: Scalability

* The system should support an increasing number of students, clubs, members, and events.
* The database design should allow additional records without significant performance degradation.
* The system should be capable of supporting additional university clubs in the future.

### NFR-08: Compatibility

* The system should work correctly on commonly used modern web browsers such as Chrome, Firefox, Edge, and Safari.
* The user interface should be usable on desktop, tablet, and mobile devices.

### NFR-09: Data Integrity

* The system shall maintain accurate and consistent user, club, membership, and event information.
* Important database operations shall be validated before data is stored.
* Duplicate or invalid records should be prevented where applicable.

### NFR-10: Backup and Recovery

* Important system data should be backed up regularly.
* The system should provide a recovery mechanism in case of data loss or system failure.
* Backup data shall be protected from unauthorized access.

## 3.3 Requirement Priority

The requirements can be prioritized as follows:

| Priority   | Description                                                    |
| ---------- | -------------------------------------------------------------- |
| **High**   | Essential for the basic operation of the system                |
| **Medium** | Important but the system can operate without it initially      |
| **Low**    | Additional feature that can be implemented in a future version |

The core features such as user authentication, club browsing, membership management, club management, event management, and administrative control should be treated as **High Priority** requirements.

## 3.4 Summary

The University Club Management System shall provide a centralized platform for students, club administrators, and system administrators to manage university clubs and their activities. The system will support user authentication, club discovery, membership management, event registration, announcements, notifications, and administrative functions.

The functional requirements define the services that the system must provide, while the non-functional requirements ensure that the system is secure, reliable, usable, performant, maintainable, and scalable.
