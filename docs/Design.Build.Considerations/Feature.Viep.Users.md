## Feature: VIEP users

### 1 Introduction

This feature allows VIEP staff to manage the users of VIEP itself. 
It lets staff add new users (based on email requests manually inputted by ops), 
changing usernames and passwords and reset 2FA’s of existing users.

### 2 Benefit

1. As a staff admin, I want to see an overview of VIEP users.
   - Available columns: number, username, first name, surname, e-mail, 2FA on/off,
     requested at, created at.
   - Search by name, username and e-mail
   - Access quick-action buttons: reset 2FA
1. As a staff admin, i want to change or deactivate VIEP user accounts
   - Can be done through quick-acces buttons in table or via detail view.
     ![](images/Viep.User.Overview.jpeg)

### 3 Technical Requirements

1. Should be connected to VIEP user database
1. Should receive new account requests to be approved by staff
1. This feature should only be accessible to VIEP users with the STAFF role

### 4 Design Requirements

Design can stay close to current design, but add fields mentioned in user story 1

### 5 How to Test

1. Create new user
1. Reset 2FA
1. Edit user details
1. Deactivate user

[Go back to overview](index.md#30-features)
