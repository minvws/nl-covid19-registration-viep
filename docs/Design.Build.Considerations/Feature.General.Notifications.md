## Feature: Manage general notifications

### 1 Introduction
A feature that lets VIEP users create, modify and delete notifications that show up. A very similar feature exists in KES today (see screenshots).

### 2 Benefit

1. As a VIEP user, I want to set a notification to be shown to all BRBA users. I want to enter the content of the notification (Title and content, NL and ENG) and set an optional date to start showing the notification and an end date.I also want to select a notification type:
   - Toelichting
   - Waarschuwing
   - Foutmelding
1. As a VIEP user, I want to see all current- and deactivated general notifications and, in a separate view and acces some quick actions. I also want to be able to delete the notification.

### 3 Technical Requirements

1. Needs to be connected to ‘notifications’ table
1. Only accessible for VIEP users

### 4 Design Requirements

1. One screen that shows overview in the form of a table. Show notifications ordered on when the notification started showing. Use quick-actions as shown in screenshot. This should also include deactivated notifications (at the bottom) with a ‘status’ deactivated.
![](images/General.Notifications.Enabled.Notifications.png)
1. One screen that lets users input all important parameters.
![](images/General.Notifications.Create.Form.png)
![](images/General.Notifications.Create.Form2.png)

Different types of notifications:
![](images/General.Notifications.Explanation.png)
![](images/General.Notifications.Warning.png)
![](images/General.Notifications.Error.png)

### 5 How to Test

1. Create new notification (all types). Shows up in BRBA and in overview
1. Edit notification (content/title/clickable)
1. Deactivate notification
1. Delete notification (doesn’t show up in deactivated notifications)
