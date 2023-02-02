* Settings *
Library     Browser
Library     Collections
Library     DebugLibrary
Library     OperatingSystem
Library     OTP
Library     PostgreSQLDB
Library     Process
Library     String

Force Tags      CI
Suite Setup     VIEP Suite Setup
Suite Teardown  VIEP Suite Teardown

* Variables *
&{role_ids}  admin=admin_role
...     specimen=specimen_role
...     registrator=registrator_role
...     extra_hire=extra_hire_role
...     hpk=hpk_role
...     screening=screening_role
...     auditor=auditor_role

${base_url}   localhost:8001

* Test Cases *
Create a notification
    [Tags]  notifications
    Go To        ${base_url}/general-notifications/create
    Fill text  id=title  TitleNL
    Fill text  id=description  description-nl
    Fill text  id=internal_note  internal_note
    Click  id=category_malfunction
    Click  id=notification_class_explanation
    Click  id=needs_confirmation
    Click  id=is_enabled
    Click  "Verzend"
    # Get Text   //body  *=  Notificatie aangemaakt.  Error: notificatie aanmaken niet gelukt
    Get Text   //body  *=  TitleNL  Error: notificatie niet zichtbaar op de pagina  

# Deactivate a notification (still needs to be made visible)
Deactivate a notification
  [Tags]  notifications
  Click  css=.ro-icon-on-off
  debug
  Get Text   //body  *=  Gedeactiveerd  Error: notificatie niet zichtbaar op de pagina

# Edit a notification

Delete a notification
    [Tags]  notifications
    Click  css=.ro-icon-close
    debug
    Get Text   //body  *=  Geen notificaties gevonden  Error: er zijn ingeschakelde notificaties gevonden

| * Test Case *                                     |                              | * role *         |  * html_message *
| Register viep user with norole                    | Register VIEP User With Role | norole           |  You can not create a user without roles
| Register viep user with admin                     | Register VIEP User With Role | admin            |  New user created
| Register viep user with viep user management      | Register VIEP User With Role | specimen         |  New user created
| Register viep user with brba user management      | Register VIEP User With Role | registrator      |  New user created
| Register viep user with brba password reset       | Register VIEP User With Role | extra_hire       |  You cannot create a user with only supporting roles
| Register viep user with notification management   | Register VIEP User With Role | hpk              |  New user created
| Register viep user with screening                 | Register VIEP User With Role | screening        |  New user created 

# a user without role can be created and they can register vaccinations
| Register brba user with norole                  | Register BRBA User With Role | norole             |  New user created 
| Register brba user with admin                   | Register BRBA User With Role | admin              |  New user created
| Register brba user with auditor                 | Register BRBA User With Role | auditor            |  New user created 

Sync HPK code
  [Tags]  Test
  Go To  https://hpkcode.nl
  ${hpkcode_text}      Get Text      body
  ${hkpcode_count}     Get Count             ${hpkcode_text}  product_name
  Go To                ${base_url}/vaccineBatches
  debug
  ${vaccinebatches_count}  Get Text  \#vaccine-batches-overview>div.pagination>p>span:nth-child(3)
  Should Be True  ${hkpcode_count}==${vaccinebatches_count}  hpkcode count on hpkcode.nl is ${hkpcode_count}, vaccinebatches_count is ${vaccinebatches_count}, they should be equal
  
Import HPK csv
  [Tags]  Test2
  Go To  ${base_url}/vaccineBatches/importCsv
  Wait Until Network Is Idle
  Upload File By Selector   id=fileSelect   ${EXECDIR}/public/hpk_codes.csv
  Wait Until Network Is Idle
  Click  "Importeer"
  Get Text   //body  *=  Nieuwe vaccinatie batch(es) aangemaakt
  
* Keywords *
VIEP Suite Setup
    Create VIEP Admin User
    # Connect To Database
    Login With Admin

Create VIEP Admin User
    ${migrate_command}  Set Variable  php artisan migrate:fresh --seed
    Run Process      ${migrate_command}  shell=True  alias=migrate
    ${stdout}        ${stderr}      Get Process Result  migrate  stdout=True  stderr=True
    Should Be Empty  ${stderr}      Error migrating database: ${stderr}
    ${command}       Set Variable   php artisan user:admin 'admin@email.com' 'admin' 'admin'
    Run Process      ${command}     shell=True  alias=create_admin
    ${stdout}        ${stderr}      Get Process Result  create_admin  stdout=True  stderr=True
    Should Be Empty  ${stderr}      Error creating admin: ${stderr}
    ${otp_code}      Get Regexp Matches  ${stdout}  [A-Z0-9]{16}
    Should Not Be Empty  ${otp_code}  No otp code found in: ${stdout}
    Set Suite Variable   ${otp_code}  ${otp_code[0]}

Login With Admin
    New Browser     chromium    headless=${headless}     args=["--ignore-certificate-errors"]
    New Page    ${base_url}
    Fill Text   id=email        admin@email.com
    Fill Text   id=password     admin
    Click       " Inloggen "
    ${otp}      get otp         ${otp_code}
    Fill Text   id=code         ${otp}
    Click       " Inloggen "

VIEP Suite Teardown
    ${BROWSER_LOGS}     Close Page
    Close Browser
    Log         ${BROWSER_LOGS}
    ${LOG_FILE}  List Directory  storage/logs   *.log  True
    IF  ${LOG_FILE}
        ${LARAVEL_LOGS}     Get File    storage/logs/laravel.log
        Log     ${LARAVEL_LOGS}
        Copy File           storage/logs/laravel.log    ${OUTPUT DIR}
    END

Connect To Database
    ${ENV_FILE}         Get File    .env
    ${DB_PORT_LINE}     Get Lines Containing String  ${ENV_FILE}  DB_PORT
    ${DB_HOST_LINE}     Get Lines Containing String  ${ENV_FILE}  DB_HOST
    # Connect To Postgresql   ci_db_test  postgres  postgres  ${DB_HOST_LINE.split("=")[1]}  dbport=${DB_PORT_LINE.split("=")[1]}
    Connect To Postgresql   viep_db  postgres  postgres  ${DB_HOST_LINE.split("=")[1]}  dbport=${DB_PORT_LINE.split("=")[1]}


Register VIEP User With Role
    [Arguments]  ${role}  ${html_message}=Nieuwe gebruiker aangemaakt  ${user_email}=default@example.com
    Go To  ${base_url}/users/viep/create
        IF  "${user_email}"=="default@example.com"  
      ${user_email}   Set Variable  ${role}@example.com
    END  
    Fill text  id=name      ${role}
    Fill text  id=email     ${user_email}
    Fill text  id=location  Amsterdam
    Fill text  id=street    Vondelstraat
    Fill text  id=housenr   74
    Fill text  id=zipcode   1054BW
    Fill text  id=city      Amsterdam
    Fill text  id=phone     0612345678
    IF  "${role}"!="norole"
        Click      id=${role_ids["${role}"]}
    END
    Click      "Verzenden" 
    Get Text   //body  *=  ${html_message}  Geen correcte melding gevonden na aanmaken van nieuwe gebruiker met rol: ${role}

Register BRBA User With Role
    [Arguments]  ${role}  ${html_message}=Nieuwe gebruiker aangemaakt  ${user_email}=default@example.com
    Go To  ${base_url}/users/brba/create
        IF  "${user_email}"=="default@example.com"  
      ${user_email}   Set Variable  ${role}@example.com
    END  
    Fill text  id=name      ${role}
    Fill text  id=email     ${user_email}
    Fill text  id=location  Amsterdam
    Fill text  id=street    Vondelstraat
    Fill text  id=housenr   74
    Fill text  id=zipcode   1054BW
    Fill text  id=city      Amsterdam
    Fill text  id=phone     0612345678
    IF  "${role}"!="norole"
        Click      id=${role_ids["${role}"]}
    END
    Click      "Verzenden" 
    debug
    Get Text   //body  *=  ${html_message}  Geen correcte melding gevonden na aanmaken van nieuwe gebruiker met rol: ${role}
