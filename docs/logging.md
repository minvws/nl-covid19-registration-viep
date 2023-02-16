# Logging

We use the following events in VIEP:

| Event                             | `event_code` (string)   | Routing key (prefixed with `[app].[env].`[^1])   |
|-----------------------------------|-------------------------|--------------------------------------------------|
| Sign in                           | `091111`                | `user_login`                                     |
| Failed sign in                    | `091111`                | `user_login`                                     |
| Sign out                          | `092222`                | `user_logout`                                    |
| TwoFactor authentication failed   | `093333`                | `user_login_two_factor_failed`                   |
| --------------------------------- | ----------------------- | ------------------------------------------------ |
| Create user event                 | `090002`                | `user_created`                                   |
| Reset credentials                 | `090003`                | `reset_credentials`                              |
| AMP upload                        | `090006`                | `amp_upload`                                     |
| Change account data               | `900101`                | `account_change`                                 |
| Change roles                      | `900102`                | `account_change`                                 |
| (De)activate user                 | `900104`                | `activate_account`                               |
| Address update                    | `900106`                | `account_change`                                 |
| --------------------------------- | ----------------------- | ------------------------------------------------ |
| Create/edit/delete notification   | `094001`                | `general_notification`                           |
| --------------------------------- | ----------------------- | ------------------------------------------------ |
| Create organisation               | `090012`                | `organisation_created`                           |
| Update organisation               | `090013`                | `organisation_changed`                           |
| --------------------------------- | ----------------------- | ------------------------------------------------ |
| Accept/Reject account job         | `094201`                | `account_job`                                    |
| --------------------------------- | ----------------------- | ------------------------------------------------ |
| Screening request flow update     | `094301`                | `screening`                                      |
| --------------------------------- | ----------------------- | ------------------------------------------------ |

[^1]: The routing key is the same as the `event_code` but with dots instead of underscores.

# Event details

### AMP upload (090006)

Triggered when something is uploaded to AMP

```json
```

### Sign in (091111)

Triggered when a user signs in with the correct email/password combination and valid OTP code.

```json
{
  "user_id": 1,
  "request": {
    "user_id": 1,
    "user_email": "user@example.org",
    "user_roles": [
      "USER"
    ]
  },
  "created_at": "2023-02-10T09:51:01.486172Z",
  "event_code": "091111",
  "action_code": "E",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Failed sign in (091111)

Triggered when either the email address or password is incorrect. The `failed_reason` field will be set to `invalid_email` or `invalid_password`
respectively.

```json
{
  "user_id": null,
  "request": {
    "user_id": null,
    "user_roles": null,
    "user_email": "notexists@example.org",
    "partial_password_hash": "b37ac2763ce1c700"
  },
  "created_at": "2023-02-10T09:46:06.283288Z",
  "event_code": "091111",
  "action_code": "E",
  "allowed_admin_view": false,
  "failed": true,
  "failed_reason": "invalid_email",
  "email": null
}
```

`partial_password_hash` are the first 16 bytes of the SHA256 of the actual password used to sign in. This way we can see if a user is trying 
the same, or different passwords.


### Sign out (092222)

Triggered when a user signs out.

```json
{
  "user_id": 1,
  "request": [],
  "created_at": "2023-02-10T09:53:00.226445Z",
  "event_code": "092222",
  "action_code": "E",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Two factor authentication failed (093333)

Triggered when the two factor authentication code is incorrect. Note that when this event is triggered, the user has supplied correct
email/password combination, but the sign-in (091111) event is ONLY triggered when the OTP code is also correct.

```json
{
  "user_id": 1,
  "request": [],
  "created_at": "2023-02-10T09:48:58.985836Z",
  "event_code": "093333",
  "action_code": "E",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Create user event (090002)

Triggered when a new user has been created.

```json
{
  "user_id": "26",
  "request": {
    "type": "viep",
    "user_id": "29",
    "source": "Viep"
  },
  "created_at": "2023-02-15T09:57:24.240860Z",
  "event_code": "090002",
  "action_code": "C",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

`request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### Reset credentials  (090003)

Triggered when a user has requested a password or 2fa token reset.

```json
{
  "user_id": 1,
  "request": {
    "user_id": 1,
    "user_email": "
```

`request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### AMP upload (090006)

Triggered when something has been uploaded to AMP.

```json
{
  "user_id": "26",
  "request": {
    "user_id": "28",
    "success": true,
    "ampcode": "90210-1HYSB1E4B1J",
    "table": "users",
    "source": "Viep"
  },
  "created_at": "2023-02-15T09:56:00.865557Z",
  "event_code": "090006",
  "action_code": "C",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Change account data (900101)

Triggered when account data has been changed.

```json
{
  "user_id": "26",
  "request": {
    "user_id": "11",
    "type": "viep",
    "source": "Viep",
    "name": "john doe"
  },
  "created_at": "2023-02-15T09:59:16.097044Z",
  "event_code": "900101",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

`request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### Change roles (900102)

Triggered when account roles have changed for a user.

```json
{
  "user_id": "26",
  "request": {
    "user_id": "11",
    "roles": [
      "BRBA_USER_MANAGEMENT",
      "BRBA_PASSWORD_RESET",
      "GENERAL_NOTIFICATIONS_MANAGEMENT"
    ],
    "type": "viep",
    "source": "Viep"
  },
  "created_at": "2023-02-15T10:02:02.041997Z",
  "event_code": "900102",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

`request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### (De)activate user  (900104)

Triggered when a user is either activated or deactivated.

```json
{
  "user_id": "26",
  "request": {
    "user_id": "11",
    "active": 0,
    "type": "viep",
    "source": "Viep"
  },
  "created_at": "2023-02-15T10:02:32.738536Z",
  "event_code": "090004",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

- `activated` is either `true` or `false`, depending on the new state of the user.
- `request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### Address update (900106)

Triggered when the users delivery address has been updated.

```json
{
  "user_id": "26",
  "request": {
    "type": "viep",
    "user_id": "11",
    "source": "Viep"
  },
  "created_at": "2023-02-15T10:03:12.321034Z",
  "event_code": "900106",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

`request.type` is either `viep` or `brba`, depending on the type of user we are changing.

### Create/edit/delete notification (094001)

Triggered when a notification has been created, updated or deleted.

```json
{
  "user_id": "26",
  "request": {
    "created": true,
    "general_notification_id": 1,
    "source": "Viep"
  },
  "created_at": "2023-02-15T10:17:41.141166Z",
  "event_code": "094001",
  "action_code": "C",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

If a notification has been created, `request.created` is true. If a notification has been deleted, `request.deleted` is true. If a notification has
been updated, `request.updated` is true.

### Create organisation (090012)

Triggered when a new organisation has been created

```json
{
  "user_id": "26",
  "request": {
    "source": "Viep",
    "name": "acme inc",
    "agb_code": "AGB001"
  },
  "created_at": "2023-02-15T10:25:12.288248Z",
  "event_code": "090012",
  "action_code": "C",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Update organisation (090013)

Triggered when an organisation has been updated

```json
{
  "user_id": "26",
  "request": {
    "source": "Viep",
    "name": "acme inc",
    "agb_code": "AGB022"
  },
  "created_at": "2023-02-15T10:25:12.288248Z",
  "event_code": "090013",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

### Accept/Reject account job (094201)

Triggered when either accepting or rejecting an account job

```json
{
  "user_id": "26",
  "request": {
    "source": "Viep",
    "rejected": true,
    "id": "1",
    "type": "password_reset"
  },
  "created_at": "2023-02-15T10:25:12.288248Z",
  "event_code": "094201",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```

Either `request.accepted` or `request.rejected` is true, depending on the action taken.

### Screening flow (094301)

Triggered when a screening is moved into a new state.

```json
{
  "user_id": "26",
  "request": {
    "screening_id": 1,
    "old_state": "first",
    "new_state": "second",
    "source": "Viep"
  },
  "created_at": "2023-02-15T10:49:32.341184Z",
  "event_code": "094301",
  "action_code": "U",
  "allowed_admin_view": false,
  "failed": false,
  "failed_reason": null,
  "email": "user@example.org"
}
```
