## Feature: HPK-Batch updates

### 1 Introduction

This feature allows VIEP users (who have the Batch importing role) to add/import new batch numbers
that can be used by BRBA users. This feature allows new codes to be retrieved from a website or
added manually through a CSV.

### 2 Benefit

1. As a user, I want to see an overview of all batch numbers currently in use.
   ![](images/HPK.Batch.Overview.jpeg)
1. As a user i want to add new batch numbers that have been added to hpkcode.nl
  - Receive list of possible new batches to implement by comparing HPKcode.nl to existing batches in db.
  - Tick boxes of new batches to be imported
  - Select ‘import’ button
  - Receive prompt to input any notes (e.g. new vaccine type added) or refer to ticket number
    ![](images/HPK.Batch.Create.jpeg)
1. As a user, I want to add new batch numbers through CSV
  - Click button, upload file
  - Receive prompt to input any notes (e.g. new vaccine type added) or refer to ticket
    number
1. As a user, i want to see an overview of all notes made during imports in a log (dated and user
   mentioned).
  - Add possibility to add notes
    - Can leverage logging module

### 3 Technical Requirements

1. Needs to be able to access table with imported batches
1. Needs to check HPKcode.nl API
1. Needs to validate CSV before uploading
1. Needs to be accessible to all VIEP users who have the ‘batch import’ role

### 4 Design Requirements

1. Accessible directly from top ribbon

### 5 How to Test

1. Test new batch from hpkcode.nl
1. Test import via csv
1. Test adding notes to log

[Go back to overview](index.md#30-features)
