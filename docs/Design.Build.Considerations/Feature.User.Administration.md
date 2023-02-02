## Feature: User administration

### 1 Introduction

In VIEP, the ops team should be able to manage the users of BRBA. 
They should be able to (1) add, (2) view and (3) edit the details of these users. 
In addition, support personnel can download PDF’s here to be provided to new accounts and 
notify delivery of new requests. Finally, ops can manually change and add users.

### 2 Benefit

#### 1. As an admin, I want to see an overview of all the “brba user”.
  - Accessible through top-ribbon “brba users”
  - Table columns: status (printed or ready), Full name (first and sur), e-mail),
    organization
  - As an admin, I want to be able to search brba users (name, status, e-mail)
  - As an admin, I want to quickly access actions for specific users:
    - Download pdf to print (as in picture)
      - Before printing, give the user an option to notify courier of
         shipment.(see 6b for csv transfer) ![](images/User.Administration.Download.PDF.png)
    - Reset log-in (next to “download pdf to print”)
      - This should reset credentials and generate a new PDF to create
         account. PDF needs to be downloaded and sent to user (via
         proces above)
      - Resetting an account should prompt/require a user to input a
         helpdesk ticket number (to be logged to user logging overview)
    - De-activate account (next to “reset log-in”)
      - User needs to be notified through e-mail.
      - De-activating an account should prompt/require a user to input a helpdesk ticket number (to be logged to user logging overview)
        ![](images/User.Administration.Deactivate.Account.jpeg)
      ``` But with only details (not edit) ```

#### 2. As an admin, I want to see a detail view of a user account and edit details
- See all fields as in the picture below.
- Edits should be saved to DB, including changing organizations.
  - Each edit should prompt a request to input helpdesk ticket and any notes
  related to the change before saving.
- See a history of changes made to this specific user at the bottom of this page
(including helpdesk ticket numbers and notes as inputted by user).
- Make any additional notes to be added to the user logbook
 ![](images/User.Administration.User.Details.jpeg) \
 ``` But without the admin and auditor role checkboxes ```

#### 3. As an admin, I want to manually add a ‘brba user’.
- Same fields as above
- Saving a new brba user should prompt a user to input helpdesk ticket nr and any other information to be added to user logbook.
- Do we want to make it possible to add location responsible and location at once?

#### 4. As an admin, I want to add and edit locations
- Fields: name & AGB code

#### 5. As support, I want to download & print all enrolment PDF and send to brba user through courier
- Click one button to download all available PDF’s & send CSV to courier with sending information.
  ![](images/User.Administration.Download.Button.png)
- Info send through sftp:

| Field            | Value                      |
|------------------|----------------------------|
| orderReference   | 9550-BRBA1HK3CF737QB       |
| orderDate        | 26-09-22                   |
| deliveryName2    | Anne Jan Brouwer           |
| deliveryEmail    | aj.brouwer@minvws.nl       |
| deliveryTel      | 0611716838                 |
| deliveryAddress  | Parnassusplein             |
| deliveryHouseNbr | 5                          |
| deliveryPostcode | 2511VX                     |
| deliveryCity     | Den Haag                   |
| opdrachtgever    | Ministerie van VWS         |
| orderContact     | Ministerie van VWS         |
| orderType        | DEL ID CHECK               |
| customerID       | 9550                       |
| status           | VAA                        |
| quantity         | 1                          |
| authorisation    | Machtiging niet toegestaan |

### 3 Technical Requirements

1. Should connect to BRBA user & organisation table
1. There needs to be SFTP-connection to AMP to notify for shipments
1. No API connections?
1. Any deployment environments/variables?
1. All VIEP roles can access this feature

### 4 Design Requirements

1. Design is similar to current design, but with more ‘quick access buttons’
1. We can decide whether we want to have ‘location overview’ (user story 4) accessible directly from the top ribbon, or only accessible through button inside “location administration”
1. Notifications are sent to users if:
    - log-in credentials have been reset. “What is the copy?”
    - Account has been deactivated. “What is the copy?”
1. For the “location responsible” and “location” detail views it would be good to add a
logbook specific to that user. And give a VIEP user the possibility to add notes (and
automatically log user and date). Similar to notes in the screening process:
![](images/User.Administration.Notes.jpeg) \
Would be good to leverage this logging capability across VIEP

### 5 How to Test

1. Test all features above (organising, creating, editing accounts)
1. Test connection with AMP
1. Test account reset and deactivation
1. Test notifications are received

[Go back to overview](index.md#30-features)
