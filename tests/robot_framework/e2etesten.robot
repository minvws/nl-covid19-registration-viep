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
Force Tags      E2E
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

${base_url}       https://viep.acc.brba.nl
${username}       %{VIEP_USERNAME}        
${password}       %{VIEP_PASSWORD}
${otp_secret}     %{OTP_SECRET_VIEP}
${kvk_hoofdvestiging_ikea}    33166333
${string}     id=newButton

* Test Cases *
Add new User to Screening
    [Tags]    newFlow    screening
    Set number of new's
    Fill doctors form
    Get number of new's
    Should Be Equal As Integers    ${newBefore +1}    ${newAfter}
    
Screening Rejected flow
    [Tags]  rejectedflow    screening
    Fill doctors form
    Set number of rejections 
    Reject the first new user
    Get number of rejections
    Should Be Equal As Integers     ${rejectionBefore +1}    ${RejectedAfter} 

Move to first screening
    [Tags]    firstFlow    screening
    Set number of first
    Get number of first
    Should Be Equal As Integers     ${firstBefore +1}    ${firstAfter}

Move to second screening  
    [Tags]    secondFlow    screening
    Set number of second
    Accept and check for moving to second form 
    Get number of second
    Should Be Equal As Integers    ${secondBefore +1}    ${secondAfter}
    
Screening Approved flow
    [Tags]    approved    screening
    Set number of approved
    Approve the first user in second screening 
    Get number of approved
    Should Be Equal As Integers    ${approvedBefore +1}    ${approvedAfter}

| * Test Case *                                     |                              | * role *         |  * html_message *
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

# Get current new screenings
#     Go To  ${base_url}/screening/overview
#     Get Text   .button:nth-of-type(1)

# Check screening
#   Go To  ${base_url}/screening/overview
#   Get Text   //body  *=  nuri.bayram@me.com
#   Get Text   //body  *=  New (1)

Sync HPK code
  Go To  https://hpkcode.nl
  ${hpkcode_text}      Get Text      body
  ${hkpcode_count}     Get Count             ${hpkcode_text}  product_name
  Go To                ${base_url}/vaccineBatches
  ${vaccinebatches_count}  Get Text  \#vaccine-batches-overview>div.pagination>p>span:nth-child(3)
  Should Be True  ${vaccinebatches_count}>=${hkpcode_count}  hpkcode count on hpkcode.nl is ${hkpcode_count}, vaccinebatches_count is ${vaccinebatches_count}, it can not be less than hpkcode count


Import HPK csv
  Go To  ${base_url}/vaccineBatches/importCsv
  Wait Until Network Is Idle
  Upload File By Selector   id=fileSelect   ${EXECDIR}/public/hpk_codes.csv  #lot nummer moet uniek zijn
  Wait Until Network Is Idle
  Click  "Importeer"
  Get Text   //body  *=  Nieuwe vaccinatie batch(es) aangemaakt

* Keywords *
VIEP Suite Setup
    Login With Admin

Login With Admin
    New Browser     chromium    headless=${headless}     args=["--ignore-certificate-errors"]
    New Page    ${base_url}
    Set Browser Timeout  30s
    Fill Text   id=email        ${username}
    Fill Text   id=password     ${password}
    Click       " Inloggen "
    ${otp}      get otp         ${otp_secret}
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
    # Click      id=upload_amp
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
    # Click      id=upload_amp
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

Fill in the aanmelden form as organisation
    Go To    https://aanmelden.acc.brba.nl/instelling
    Fill text   id=company  companyName
    Select Options By   id=category  value  Bloedbank
    Fill text   id=commerce_number  ${kvk_hoofdvestiging_ikea}
    Fill text   id=zipcode  1054BW
    Fill text   id=house_number  74
    Fill text   id=phone  0612345678
    Fill text   id=signatory_name  ondertekende
    Fill text   id=signatory_email  signatory_email@example.com
    Fill text   id=signatory_phone  0612345678
    Fill text   id=contact-0-name  Contact name
    Fill text   id=contact-0-function  Contact function
    Fill text   id=expected_vaccinations  1
    Click       id=submitForm
    Get Text    //body  *=  Bevestig aanvraag
    Take Screenshot     fullPage=True
    ${ActivationCode}  Get Text  id=organisationActivationCode
    Set Suite Variable    ${ActivationCode}
    # I can confirm the form

Fill doctors form 
    Go To    https://aanmelden.acc.brba.nl/arts
    Fill text   id=name  John
    Fill text   id=bsn    123456789
    Fill text   id=email  ${username}
    Fill text   id=phone  0612345678
    Fill text   id=expected_vaccinations  1
    Fill text   id=delivery_name  del_name
    Fill text   id=delivery_zipcode  1054BW
    Fill text   id=delivery_house_number  74
    Click       id=type-no-otp
    Fill text   id=practice_name  practice_name
    Fill text   id=commerce_number  ${kvk_hoofdvestiging_ikea}
    Fill text   id=zipcode  1054BW
    Fill text   id=house_number  74
    Fill text   id=practice_phone  0612345678
    debug
    Click       id=submit
    Get Text    //body  *=  Bevestig aanvraag
    Click       "Bevestig aanvraag" 
    Get Text    //body  *=  Uw aanvraag is succesvol ingediend.

Reject the first new user
   Click    id=newButton
   Click     xpath=//tr[1]/td/a[text()=" Details"]
   Fill Text    id=rejection-reason    Rejected
   Click        "Verzoek weigeren"
   Click    css=[href="https://viep.acc.brba.nl/screening/overview"]

Accept and check for moving to second form
    Click    id=firstButton
    Click    xpath=//*[@id="main-content"]/article/div/div[2]/table/tbody/tr[1]/td[7]/a
    Select Options By     css=#screening-table > tbody:nth-child(2) > tr:nth-child(1) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(2) > tr:nth-child(2) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(2) > tr:nth-child(3) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(2) > tr:nth-child(4) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(2) > tr:nth-child(5) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(4) > tr:nth-child(1) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(4) > tr:nth-child(2) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(4) > tr:nth-child(3) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(4) > tr:nth-child(4) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(1) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(2) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(3) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(4) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(5) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(6) > td:nth-child(3) > select          index    1
    Select Options By     css=#screening-table > tbody:nth-child(6) > tr:nth-child(7) > td:nth-child(3) > select          index    1
    Fill Text    xpath=//*[@id="screening-table-form"]/textarea    Approved
    Click    css=button[name="check_update"]
    Click    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[1]/td[1]/input[2]
    Click    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[2]/td[1]/input[2]
    Click    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[3]/td[1]/input[2]
    Click    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[4]/td[1]/input[2]
    Click    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[5]/td[1]/input[2]
    Fill Text    xpath=//*[@id="screening-todo-form"]/table/tbody/tr[6]/td[2]/input    MOVE
    Click    css=button[name="todo_update"]
    Click    "Verzoek voor tweede screening accepteren"


Set number of rejections
    Go To     ${base_url}/screening/overview/
    ${Number_Rejection}   Get Text    id=rejectedButton
    ${Rejection_before}    Get Substring    ${Number_Rejection}    11  13
    ${Rejection_before_as_integer}    Convert To Integer    ${Rejection_before}
    Set Suite Variable    ${rejectionBefore}  ${Rejection_before_as_integer}
      

Get number of rejections  
    ${Number_Rejection_after}   Get Text      id=rejectedButton
    ${Rejected_after}    Get Substring    ${Number_Rejection_after}    11    13
    Set Suite Variable  ${RejectedAfter}  ${Rejected_after}


Set number of new's
    Go To         ${base_url}/screening/overview/
    ${nbefore}     Get Text     id=newButton
    ${new_as_string}      Get Substring    ${nbefore}    7    9 
    ${new_before_int}      Convert To Integer    ${new_as_string}
    Set Suite Variable    ${newBefore}      ${new_before_int}  

Get number of new's
    Go To      ${base_url}/screening/overview/
    ${nafter}    Get Text    id=newButton
    ${new_after}    Get Substring    ${nafter}    7    9
    Set Suite Variable    ${new_after}    ${newAfter}
    
Set number of first
    Go To     ${base_url}/screening/overview/
    ${1st_Before}    Get Text    id=firstButton
    ${num_b}    Get Substring    ${1st_Before}    8    10
    ${1st_Before_as_int}    Convert To Integer    ${num_b}
    Set Suite Variable        ${firstBefore}     ${1st_Before_as_int}

Get number of first
    Click     id=newButton
    Click     xpath=//tr[1]/td/a[text()=" Details"]
    Click     css=[value="Verzoek naar eerste screening verplaatsen"]
    Click    "Screenings"
    ${num_a}    Get Text    id=firstButton
    ${1st_after}    Get Substring    ${num_a}    8    10
    Set Suite Variable        ${firstAfter}        ${1st_after}

Set number of second
    Go To     ${base_url}/screening/overview/
    ${2nd_Before}    Get Text    id=secondButton
    ${numm}    Get Substring    ${2nd_Before}    8    10
    ${2nd_Before_as_int}    Convert To Integer    ${numm}
    Set Suite Variable    ${secondBefore}       ${2nd_Before_as_int} 

Get number of second
    Go To     ${base_url}/screening/overview/
    ${2nd_aft}    Get Text      id=secondButton  
    ${2nd_After}    Get Substring    ${2nd_aft}    8    10
    Set Suite Variable    ${secondAfter}    ${2nd_After}

Set number of approved
    Go To     ${base_url}/screening/overview/
    ${Approve_b}    Get Text    id=approvedButton
    ${ApproveS}    Get Substring    ${Approve_b}    13    15
    ${Approve_as_int}    Convert To Integer    ${ApproveS}
    Set Suite Variable    ${approvedBefore}     ${Approve_as_int}  

Approve the first user in second screening 
    Click        id=secondButton
    debug
    Click        xpath=//*[@id="main-content"]/article/div/div[2]/table/tbody/tr[1]/td[7]/a
    Click        "Screening goedkeuren"

Get number of approved
    Go To     ${base_url}/screening/overview/  
    ${Approved_aftS}    Get Text    id=approvedButton
    ${Approved_after}    Get Substring    ${Approved_aftS}    13    15
    Set Suite Variable    ${approvedAfter}    ${Approved_after}
