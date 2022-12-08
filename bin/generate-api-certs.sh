#!/bin/bash

# Generates SSL certificates with custom CA for use on harrie4

# Generate CA cert + key
if [ !-f ca.crt ]; then
    echo "Generating CA cert"
    openssl genrsa -out ca.key 2048
    openssl req -x509 -new -nodes -key ca.key -subj "/CN=harrie4.ca/C=NL/L=Amsterdam" -days 10000 -out ca.crt
fi

for node in harrie3 harrie6 harrie13 harrie15; do
    echo "Generating API certificate for $node"
    openssl req -nodes -newkey rsa:2048 -keyout $node.key -out $node.csr -subj "/C=NL/L=Amsterdam/CN=$node.api"
    openssl x509 -req -in $node.csr -CA ca.crt -CAkey ca.key -CAcreateserial -out $node.crt -days 10000
    openssl pkcs12 -export -in $node.crt -inkey $node.key -out $node.p12 -passout pass:
done
