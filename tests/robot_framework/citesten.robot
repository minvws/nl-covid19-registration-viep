* Settings *
Library     Browser
Library     Collections
Library     DebugLibrary
Library     OperatingSystem
Library     OTP
Library     PostgreSQLDB
Library     Process
Library     String
Library     RPA.PDF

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

${base_url}   localhost:8000

* Test Cases *
Create new organization
    [Tags]  org
    Go To     http://localhost:8000/brba/organisation
    debug
    Click    "Nieuwe organisatie aanmaken"
    Fill Text    id=label    org1
    Fill Text    id=agb_code    Test123
    Click    "Aanmaken"
    Get Text   //body  *=  Created organisation


Create a notification
    [Tags]  notifications
    Go To        ${base_url}/general-notifications/create
    Fill text  id=title-nl  TitelNL
    Fill text  id=description-nl  Omschrijving-NL
    Fill text  id=title-en  TitleEN
    Fill text  id=description-en  Description-EN
    Fill text  id=internal_note  internal_note
    Click  id=category_malfunction
    Click  id=notification_class_explanation
    Click  id=needs_confirmation
    Click  id=is_enabled
    Click  "Verzend"
    # Get Text   //body  *=  Notificatie aangemaakt.  Error: notificatie aanmaken niet gelukt
    Get Text   //body  *=  TitelNL  Error: notificatie niet zichtbaar op de pagina  

# Deactivate a notification (still needs to be made visible)
Deactivate a notification
  [Tags]  notifications
  Click  css=.ro-icon-on-off  
  Get Text   //body  *=  Gedeactiveerd  Error: notificatie niet zichtbaar op de pagina

# Edit a notification

Delete a notification
    [Tags]  notifications 
    Click  css=.ro-icon-close
    Get Text   //body  *=  Geen notificaties gevonden  Error: er zijn ingeschakelde notificaties gevonden

Download and verify pdf after creating brba user
    # When Register BRBA User With Role  norole  user created
    [Tags]  pdf
    When Register BRBA User With Role  norole  Nieuwe gebruiker aangemaakt
    Then I download and verify the pdf
    


| * Test Cases *                                    |                              | * role *         |  * html_message *
| Register viep user with norole                    | Register VIEP User With Role | norole           |  U kunt geen gebruiker aanmaken zonder rollen
| Register viep user with admin                     | Register VIEP User With Role | admin            |  Nieuwe gebruiker aangemaakt
| Register viep user with viep user management      | Register VIEP User With Role | specimen         |  Nieuwe gebruiker aangemaakt
| Register viep user with brba user management      | Register VIEP User With Role | registrator      |  Nieuwe gebruiker aangemaakt
| Register viep user with brba password reset       | Register VIEP User With Role | extra_hire       |  U kunt geen gebruiker aanmaken met alleen ondersteunende rollen
| Register viep user with notification management   | Register VIEP User With Role | hpk              |  Nieuwe gebruiker aangemaakt
| Register viep user with screening                 | Register VIEP User With Role | screening        |  Nieuwe gebruiker aangemaakt

# a user without role can be created and they can register vaccinations
| Register brba user with norole                  | Register BRBA User With Role | norole             |  Nieuwe gebruiker aangemaakt
| Register brba user with admin                   | Register BRBA User With Role | admin              |  Nieuwe gebruiker aangemaakt

Sync HPK code
  [Tags]  Test
  Go To  https://hpkcode.nl
  ${hpkcode_text}      Get Text      body
  ${hkpcode_count}     Get Count             ${hpkcode_text}  product_name
  Go To                ${base_url}/vaccineBatches
  ${vaccinebatches_count}  Get Text  \#vaccine-batches-overview>div.pagination>p>span:nth-child(3)
  Should Be True  ${hkpcode_count}==${vaccinebatches_count}  hpkcode count on hpkcode.nl is ${hkpcode_count}, vaccinebatches_count is ${vaccinebatches_count}, they should be equal
  
Import HPK csv
  [Tags]  csv
  Go To  ${base_url}/vaccineBatches/importCsv
  Wait Until Network Is Idle
  Upload File By Selector   id=fileSelect   ${EXECDIR}/public/hpk_codes.csv
  Wait Until Network Is Idle
  Click  "Importeer"
  Get Text   //body  *=  Nieuwe vaccinatie batch(es) aangemaakt
  
* Keywords *
VIEP Suite Setup
    Create VIEP Admin User
    Connect To Database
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
    ${otp_code}      Get Regexp Matches  ${stdout}  [A-Z0-9]{32}
    Should Not Be Empty  ${otp_code}  No otp code found in: ${stdout}
    Set Suite Variable   ${otp_code}  ${otp_code[0]}

Login With Admin
    New Browser     firefox    headless=${headless}     args=["--ignore-certificate-errors"]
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
    debug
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
      ${random_number}    Generate random string    4    0123456789  
      ${user_email}   Set Variable  ${role}${random_number}@example.com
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
    Fill text  id=create-remark  some comment
    Click      "Verzenden" 
    Get Text   //body  *=    ${html_message}  Geen correcte melding gevonden na aanmaken van nieuwe gebruiker met rol: ${role}
    Get Text   //body  *=    Naam
    Get Text   //body  *=    E-mailadres
    Get Text   //body  *=    Initieel wachtwoord
    Get Text   //body  *=    QR Code
    Get Text   //body  *=    2 factor herstelcodes
    Get Text   //body  *=    Document afdrukken
    Get Text   //body  *=    PDF downloaden

I download and verify the pdf    
    ${pdf_location}     Set Variable    ${OUTPUT DIR}/bewijs.pdf
    ${dl_promise}       Promise To Wait For Download    ${pdf_location}
    Click               .ro-icon-download
    ${file_obj}         Wait For        ${dl_promise}
    ${message}          Evaluate        "\\033[31mFailed to download the pdf!\\033[0m"
    File Should Exist   ${pdf_location}     ${message}, no .pdf found on location: ${pdf_location}
    ${pdf_string}       Get Text From PDF   ${pdf_location}
    ${pdf_string}       Evaluate   " ".join($pdf_string.values())
    Should Contain      ${pdf_string}       Pagina 3/3
    Should Contain      ${pdf_string}       Nederland
    Should Contain      ${pdf_string}       Scan deze QR-code in een authenticator app
    Should Contain      ${pdf_string}       Email
    Should Contain      ${pdf_string}       Wachtwoord
    # ${MATCHES}   Get Regexp Matches      ${pdf_string}       4251-[A-Za-z0-9]+                                
    # Should Not Be Empty  ${MATCHES[0]}     No amp code found in print document!
