# Design & build considerations VIEP

###### V1.0 16/11/

## 1.0 Introduction

This document describes what considerations have been considered in designing and building
VIEP. VIEP, also known as Veelzijdig Inzetbaar Eindgebruikers Portaal, has been developed to
support the operation and administration of the healthcare provider facing applications
developed at RDO. RDO is the organization responsible for developing software to support
government (agencies) in mitigating (the effects of) the Covid-19 pandemic.

This document has been drafted based on discussions between:

- ##### The tech lead, (crypto) architect, PO and several other members of the development team.
- ##### Members of the security team.

The requirements and features in this document have been formulated so that they are
implementable and can be used to generate acceptance criteria and tests. They are not meant
to prescribe development approaches or architecture decisions; these are left to the developers.
Above all, this document has one goal: To support the development team in designing and
prioritizing VIEP.

This is a dynamic document as new insights will be generated through building and testing and
the operating context may evolve. To provide insight in this dynamic process, it is preferred to
strike-out text (after v1.0) that becomes irrelevant instead of deleting information.
User stories can be created to specify and substantiate features.

## 1.1 Goal of VIEP

VIEPs main users are:

- ##### The operations team who maintain BRBA
- ##### The security team who ensure safe/secure use of BRBA.
- ##### Supporting personnel who help support operations (e.g. print codes and handle courier)

BRBA is an app that enables healthcare providers to register administered COVID-
vaccinations. Registration of these vaccinations is required for the provision of certificates for
citizens. In addition, the generated metadata contributes to monitoring of vaccine campaigns.

BRBA is used by healthcare providers, who assume responsibility for the declarations that they
make and who need to process sensitive personal data to perform their tasks. Therefore, it is
essential that the software they use is secure, but also that access to this software is managed
and monitored.


VIEPs main goal is to manage and monitor secure user access to these applications. To support
this goal, VIEP has three main features:

1. Screening process support, to be used mainly by the security team
2. User administration (e.g. create, reset, delete) to be used by administrative/ops
   personnel
3. Register vaccine batch information (e.g. HPK-codes)

In addition, users need to manage their own VIEP account (change password, change name,
etc), all CRUD actions need to be monitored andstaffusers need to create new VIEP accounts
and reset VIEP user 2FA’s.

## 2.0 General prerequisites

Before describing the desired features, we state several prerequisites to which the design of VIEP should concur.

### 2.1. Functionality
- We aim for one, modular application that can be used to support BRBA. Modular in the sense that it can be reused for user management of other similar apps (e.g. HKVI).
- VIEP should replace the current (2022/11/02) back-office application (KEIKO), except for the dashboard functionality
- VIEP should eliminate the use of maintaining multiple user databases
- VIEP should be build to enable automation in user management (e.g. automatic disabling of BRBA accounts)

### 2.2. Useability
- VIEP should leverage manon-open to support the front-end
- Because of the internal target user, the app does not need to comply with extensive accessibly demands.
- UX of VIEP should support users who are less technically advanced
- VIEP is designed in Dutch
- VIEP should be as accessible to users as possible, keeping in mind the (more important) security demands. This includes support for all major web-browsers. Accessibility for mobile is not required.
- VIEP UX design should be tested by main users before release.
- Navigation to features should be possible from the top-bar (similar to other VLA’s and KES)

### 2.3. Security & Privacy
- Privacy by design
  - App should comply with GDPR (AVG)
  - It should not be possible for VIEP users to see vaccination data entered into BRBA
  - Wherever possible, it should be the intention to avoid exposing BRBA user data
  - It must be possible to assign different roles - and thereby rights - to VIEP users
- Security by design
  - Personal data from BRBA users and vaccinated civilians should be stored securely/encrypted.
  - Before launch app will be PEN-tested
  - VIEP must be accessed with certificate **and** 2FA
- Where medical information is involved, appropriate logging should be implemented.

## 3.0 Features

1. [Screening](Feature.Screening.md)
1. [User administration](Feature.User.Administration.md)
1. [Monitoring](Feature.Monitoring.md)
1. [Viep Users](Feature.Viep.Users.md)
1. [HPK-Batch updates](Feature.HPK.Batch.md)
1. [User account self-management](Feature.User.Account.md)
1. [Home screen](Feature.Home.Screen.md)
