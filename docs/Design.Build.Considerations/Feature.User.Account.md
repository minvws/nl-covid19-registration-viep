## Feature: User account self-management

### 1 Introduction

With this feature, users can change their password and register backup tokens for their 2fa authentication.
Login, changing my account. Registering backup tokens for 2fa.

A short summary that shall cover the following:

1. What the feature is and what will you achieve from it
1. Who is the user and which needs will be fulfilled
1. Why the feature needs to be built
1. Any metric that will be used to measure the achievement or the fulfilment of the feature

### 2 Benefit

1. As a VIEP user, I want to change my password
1. As a VIEP user, I want to register backup tokens for 2fa authentication.

### 3 Technical Requirements

1. Link to VIEP users table
1. Username policy for now:
   - Het moet tenminste 14 karakters lang zijn.
   - Mag niet gelijk zijn aan of lijken op jouw naam of mailadres.
   - Mag geen veelvoorkomend wachtwoord zijn.
   - Mag niet enkel uit nummers bestaan.

### 4 Design Requirements

Accessed through clicking on the user name in top ribbon.
![](images/User.Top.Menu.png)
![](images/User.Password.Reset.png)

### 5 How to Test

1. Change password, test various password requirements
1. Register backup tokens

[Go back to overview](index.md#30-features)
