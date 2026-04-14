#!/usr/bin/env bash

php bin/console crm:util:database:truncates

php bin/console d:m:m -n

php bin/console d:f:l -n

