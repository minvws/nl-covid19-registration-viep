# VIEP (Harrie-13)

**V**eelzijdig **I**nzetbaar **E**indgebruikers **P**ortaal
nl-covid19-registration-viep

VIEP, also known as Veelzijdig Inzetbaar Eindgebruikers Portaal, has been developed to
support the operation and administration of the healthcare provider facing applications
developed at RDO. RDO is the organization responsible for developing software to support
government (agencies) in mitigating (the effects of) the Covid-19 pandemic.

### [Design and Build considerations](docs/Design.Build.Considerations/index.md)

## Install

After creating a local git checkout of this repository, getting this project up
and running is a matter of:

1. Start the Docker container
2. Generate SSL certificates
3. Install the PHP dependencies
4. Set up the application
5. Create the database
6. Connect to API

### TL;DR:

If you already know how all of this works, this should be all the information
you need:

```sh
# For development, nl-covid19-registration-internal-api is a must have
git clone git@github.com:minvws/nl-covid19-registration-internal-api.git
# For development, nl-covid19-registration-web can be a nice to have
git clone git@github.com:minvws/nl-covid19-registration-web.git

# Create a local git checkout of this repository
git clone git@github.com:minvws/nl-covid19-registration-viep.git  nl-covid19-registration-viep && cd $_

# 1. Start the Docker container
cp .env.example .env
docker-compose up

# 2. Generate SSL certificates
docker-compose exec nl-covid19-registration-viep bash ./bin/generate-crypto.sh 'nl-covid19-registration-viep.localdev' 'ssl/'

# 3. Install the PHP dependencies
docker-compose exec nl-covid19-registration-viep composer install

# 4. Set up the application
docker-compose exec nl-covid19-registration-viep php artisan key:generate

# 5. Create the database
docker-compose exec nl-covid19-registration-viep php artisan migrate

# 6. Connect to API
To connect to the API (nl-covid19-registration-internal-api) you must set the H4_API_URL variable and also set the according H4_API_CERT and H4_API_SSL_KEY
```

## Usage

The application offers user management for users of BRBA as well as screening of these users and HPK Code management (nl-covid19-registration-web)

## Development

This application has been developed in Laravel, please see the [Laravel docs][laravel-docs]
for Laravel specific details.

### Users

Before logging in and using the application, an account needs to be created
using the `artisan user:admin` command. For example:

```sh
docker-compose exec nl-covid19-registration-viep php artisan user:admin 'user@example.com' 'User Name' 'P@s$W0rD'
```

A variation on the above for creating a pdf users:
```sh
docker-compose exec nl-covid19-registration-viep php artisan user:pdf {email} {name} {password}
```

This will output a string that contains a code that needs to be provided to a
2FA one-time password generator.

The string looks like this:
```
otpauth://totp/INGE3:{password}?secret=A1B2C3D4E5F6G7h8&issuer=INGE3&algorithm=SHA1&digits=6&period=30
```

The value of `secret` is to be used as input for your 2FA one-time password generator.

If an actual image is needed (for instance to scan the QR code from a mobile device),
the output from this command can be piped to something like [qrencode](https://github.com/fukuchi/libqrencode/)
and output on the screen (in this case using `display`)

```sh
docker-compose exec nl-covid19-registration-viep php artisan user:admin 'user@example.com' 'User Name' 'P@s$W0rD' \
  | qrencode -o- \
  | display
```

<sup>Depending on the OS and other system details, other applications than `qrencode` and `display` might have to be used.</sup>

### Docker compose

- Before running `docker-compose up`, be sure to create and edit a `.env` file .

- Whenever something changes in the docker setup, don't forget to re-build the
  containers:
  ```sh
  docker-compose exec nl-covid19-registration-viep up --build --remove-orphans
  ```

- A script that checks the develop environment is run when `docker-compose up` is run.
  This script will report any problems and try to make suggestions on how to resolve things.
  These suggestions can usually be run inside the Docker container (using `docker-compose exec nl-covid19-registration-viep some-command`).

- Docker-compose might show this warning:
  ```WARNING: The [...] variable is not set. Defaulting to a blank string.```
  This is caused when a `.env` file has not been created or when the `.env` file
  is missing a variable used in the docker(-compose) file.

- Docker-compose might show this error:
  ```
  ERROR: for [...] Cannot create container for service [...]: Conflict. The container name "[...]" is already in use by container "abcdefg01234567890abcdefg01234567890abcdefg01234567890abcdefg012". You have to remove (or rename) that container to be able to reuse that name.
  ``` 
  This is caused by a container with the same name already being created by nl-covid19-registration-web. To resolve, run `docker container rm [...]` for the container mentioned in the message.

[laravel-docs]: https://laravel.com/docs/8.x

## Licensing

The source code of this NL COVID19 Registration WEB Portal is released under the [EUPL license](./LICENSES/EUPL-1.2.txt).
The documentation is released under the [CC0 license](./LICENSES/CC0-1.0.txt).
The EUPL 1.2 and the CC0 do not apply to photos, videos, infographics, fonts or other forms of media.

Please see the [REUSE.toml](./REUSE.toml) file for more details, which follows the [Reuse specfication](https://reuse.software/spec/).
