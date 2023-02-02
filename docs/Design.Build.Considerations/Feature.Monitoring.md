## Feature: Monitoring

### 1 Introduction

Monitoring is required for security purposes. It allows incident analyses and enables security
monitoring against (unintentional) misuse by SOC/CALVIN. We will use monitoring that is similar
to how KES/BRBA/etc. are being monitored. For VIEP, a new Failure Modes and Effects
Analysis (FMEA) will need to be performed to identify usecases for logging to CALVIN.

### 2 Benefit

- As a blue team member, I want to be notified when exceptional user activity is
observable in VIEP.
- As an incident researcher, I want to review a log that describes events and data as
identified in the FMEA
  - Example events that are likely to be logged:
    - Log-in attempts
    - Creating new VIEP users
    - Creating new BRBA users
    - Changing passwords
    - Changing account details (roles/rights)
    - Reset 2FA

### 3 Technical Requirements

Events are logged to logfile & RabbitMQ queue, from where they are connected through a kafka stream to metabase.
![](images/Monitoring.Kafka.Stream.png)

### 4 Design Requirements

No design, there will not be a front-end to this feature

### 5 How to Test

1. Perform actions that need to be logged, see if logging is send from application in correct format.
   - Check with calvin team: connection and alerts

[Go back to overview](index.md#30-features)
