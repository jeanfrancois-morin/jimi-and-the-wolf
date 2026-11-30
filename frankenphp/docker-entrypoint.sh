#!/bin/sh
set -e

if [ "$1" = 'frankenphp' ] && [ -d /etc/mkcert ]; then
	# Local HTTPS: when the mkcert authority is mounted (compose.override.yaml, MKCERT_CAROOT),
	# Caddy signs its local certificates with it, so browsers that trust mkcert accept them.
	# Otherwise the snippet is removed and Caddy keeps its own generated authority.
	mkdir -p /etc/frankenphp/caddy.d
	CADDY_LOCAL_CA=/data/caddy/pki/authorities/local
	MKCERT_ROOT=
	if [ -f /etc/mkcert/rootCA.pem ] && [ -f /etc/mkcert/rootCA-key.pem ]; then
		MKCERT_ROOT=/etc/mkcert/rootCA.pem
		cat >/etc/frankenphp/caddy.d/mkcert.caddy <<'CADDY'
pki {
	ca local {
		root {
			cert /etc/mkcert/rootCA.pem
			key /etc/mkcert/rootCA-key.pem
		}
		# mkcert roots have pathlen:0: they cannot sign an intermediate, so they sign leaves directly.
		intermediate {
			cert /etc/mkcert/rootCA.pem
			key /etc/mkcert/rootCA-key.pem
		}
	}
}
CADDY
	else
		rm -f /etc/frankenphp/caddy.d/mkcert.caddy
	fi
	# Caddy reuses the intermediate and certificates stored in its data volume even when the root
	# changes: drop them whenever the root in use differs from the last start.
	if [ -d "$CADDY_LOCAL_CA" ]; then
		if [ -n "$MKCERT_ROOT" ] && cmp -s "$MKCERT_ROOT" "$CADDY_LOCAL_CA/mkcert-root.pem"; then
			:
		elif [ -z "$MKCERT_ROOT" ] && [ ! -f "$CADDY_LOCAL_CA/mkcert-root.pem" ]; then
			:
		else
			rm -f "$CADDY_LOCAL_CA/intermediate.crt" "$CADDY_LOCAL_CA/intermediate.key" "$CADDY_LOCAL_CA/mkcert-root.pem"
			rm -rf /data/caddy/certificates/local
		fi
	fi
	if [ -n "$MKCERT_ROOT" ]; then
		mkdir -p "$CADDY_LOCAL_CA"
		cp "$MKCERT_ROOT" "$CADDY_LOCAL_CA/mkcert-root.pem"
	fi
fi

if [ "$1" = 'frankenphp' ] || [ "$1" = 'php' ] || [ "$1" = 'bin/console' ]; then

	if [ -z "$(ls -A 'vendor/' 2>/dev/null)" ]; then
		composer install --prefer-dist --no-progress --no-interaction
	fi

	# Display information about the current project
	# Or about an error in project initialization
	php bin/console -V

	if grep -q ^DATABASE_URL= .env; then
		echo 'Waiting for database to be ready...'
		ATTEMPTS_LEFT_TO_REACH_DATABASE=60
		# Creating the target database (idempotent) also waits for the server: on an existing
		# volume, the database chosen by DATABASE_NAME may not exist yet (story 1.2).
		until [ $ATTEMPTS_LEFT_TO_REACH_DATABASE -eq 0 ] || DATABASE_ERROR=$(php bin/console doctrine:database:create --if-not-exists -q 2>&1); do
			if [ $? -eq 255 ]; then
				# If the Doctrine command exits with 255, an unrecoverable error occurred
				ATTEMPTS_LEFT_TO_REACH_DATABASE=0
				break
			fi
			sleep 1
			ATTEMPTS_LEFT_TO_REACH_DATABASE=$((ATTEMPTS_LEFT_TO_REACH_DATABASE - 1))
			echo "Still waiting for database to be ready... Or maybe the database is not reachable. $ATTEMPTS_LEFT_TO_REACH_DATABASE attempts left."
		done

		if [ $ATTEMPTS_LEFT_TO_REACH_DATABASE -eq 0 ]; then
			echo 'The database is not up or not reachable:'
			echo "$DATABASE_ERROR"
			exit 1
		else
			echo 'The database is now ready and reachable'
		fi

		# Migrations are never run at startup (AD-19): the deployment runs them
		# explicitly, locally run "bin/console doctrine:migrations:migrate".
	fi

	echo 'PHP app ready!'
fi

exec docker-php-entrypoint "$@"
