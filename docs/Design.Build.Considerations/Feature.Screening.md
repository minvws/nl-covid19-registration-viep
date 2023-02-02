## Feature: Screening process for new organisation admins

### 1 Introduction

VIEP should support the security team in their screening protocol. This includes a checklist for
first screening, second screening and an overview of completed screen requests. The app
should support the user in completing all the necessary steps of the screening protocol and let
users record that they’ve completed tasks.

### 2 Benefit

1. As a doctor who wants to become organisational admin with BRBA account, I want to
   apply for an account. (same as aanmelden.brba.nl)
   - The output of this form should be the input for the screening process described below.

1. As a user, I want to see an overview (table) of all screening requests (primary, secondary-
   _and_ closed), as entered in aanmelden.brba.nl
   - Table columns: created at, name, e-mail, organization, status, last updated. # tests expected.
   - As a user, I want to search through screening requests (primary, secondary & closed) using e-mail, name, organisation and status.
   - As a user, I want to filter this overview based on status (incoming. First screening in progress, second screening in progress, approved, denied)

1. As a user, I want to see each screening request in detail.
   - Including one section with all entered data (without the ID and ‘external ID’ features used now and without requiring to click extra to open details)
   - Including one section that provides information about when screening was last updated (and by whom)
1. As a user, I want to be supported to perform a screening
   - Check details of screening request (both personal and organization).
     - Fields personal: name, e-mail, phone, gender, name receiver, street receiver, house number receiver, postal code receiver, city receiver...
     - Fields organisation: org name, names returned by kvk lookup, kvk number, postal code, street, number, city, country
       ![](images/Screening.Request.Overview.jpeg)
     ###### But without the empty column (BIG), and just 1 comment field if not agreed instead of comment box per field
   - Make notes to record insights , see notes made before (with timestamp)
     ![](images/Screening.General.Note.jpeg)
   - Record that certain check-actions have been performed. (checkbox for actions)
   - Select checkbox to confirm or diconfirm personal or organisational checklist. When not confirmed: open input box to make note (to appear in log history at bottom of page)
   - Select next action (save and exit, deny, approve and move to secondary check).
     -  Only allow ‘approval’ if necessary check-boxes have been checked.
     -  If denied, select reason (e.g. duplicate tot other)
   - If deny is selected, change status to closed
   - If approve is selected: change status to ‘first screening done’
1. Perform secondary screening (same as US 4), select next action (save and exit, move back to primary screening, approve, deny)
   - If approve is selected, I expect the request to be set to ‘second screening finished’ AND that a new “location responsible” is added to the user management table AND a PDF is created with a username (e-mail), auto-generated password & QR code for 2FA.

### 3 Technical Requirements

1. Should connect to BRBA user & organisation table
1. Should connect to BRBA account screening table
1. Needs to connect to KVK api to autocomplete organisational details
1. Please create environment variable that determines: how ‘many eyes’ are needed before
   check is completed (1screening, 2 screenings, etc.) and the term to automatically reset
   screening.
1. Any deployment environments/variables?
1. Can this be accessed by all roles? Or just security?

### 4 Design Requirements

1. UX: similar as KEIKO current, but in 1 table
    ![](images/Design.UX.jpeg)
###### UX like this, but add filter, change order
1. Would be nice if the screening button on the top ribbon can show a small label with the
    number of open screening requests (nice to have)

### 5 How to Test

1. Test performing a first and second screening including saving, approving and denying.
   - Test whether user is created after full screening completion
   - Test whether status accurately changes with approvals disapprovals.
1. Test connection with aanmelden.brba.nl form
1. Test notifications that result from actions (e.g. label)

[Go back to overview](index.md#30-features)
