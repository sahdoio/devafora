# Variables
DC=docker compose --file docker-compose.yml --env-file .env
DC_TEST=docker compose --file docker-compose.yml --env-file ./src/.env.testing

.PHONY: go up setup down sh grum hooks test paratest test-report logs db-migrate db-migrate-test db-seed db-rollback db-reset db-restore horizon log clear wayfinder

%:
	@:

go:
	make hooks
	make down
	make up
	sleep 2
	make setup
	make db-migrate
	make wayfinder
	make vite

go-test:
	make down
	docker volume rm -f devafora-db-test-volume
	make up
	sleep 2
	make setup
	make db-migrate-test

up:
	$(DC) up -d --build

setup:
	$(DC) exec devafora composer install
	$(DC) exec devafora-nodejs npm ci

# Generate Wayfinder TS types in the php container (node container has no PHP)
wayfinder:
	$(DC) exec devafora php artisan wayfinder:generate --with-form

down:
	$(DC) down

sh:
	$(DC) exec devafora bash

node-sh:
	$(DC) exec devafora-nodejs sh

grum: ## Checagens do pre-commit: Pint, PHPStan e testes em paralelo (GrumPHP)
	@$(DC) ps --status running --services | grep -qx devafora || { echo "Container devafora parado: rode make up (ou git commit --no-verify para pular)."; exit 1; }
	$(DC) exec -T -e GIT_CONFIG_COUNT=1 -e GIT_CONFIG_KEY_0=safe.directory -e GIT_CONFIG_VALUE_0='*' \
		devafora sh -c 'vendor/bin/grumphp run --no-interaction < /dev/null'

hooks: ## Ativa os hooks versionados (.githooks): o pre-commit roda make grum
	git config core.hooksPath .githooks
	@echo "Hooks ativos: .githooks/pre-commit"

test:
	docker exec -it devafora php artisan test $(wordlist 2, $(words $(MAKECMDGOALS)), $(MAKECMDGOALS)) --coverage

paratest:
	$(DC) exec devafora php artisan test --coverage --parallel --processes=10 $(wordlist 2, $(words $(MAKECMDGOALS)), $(MAKECMDGOALS))

test-coverage:
	$(DC) exec devafora php artisan test --coverage-html=coverage $(wordlist 2, $(words $(MAKECMDGOALS)), $(MAKECMDGOALS))

db-migrate:
	$(DC) exec devafora php artisan migrate

db-migrate-test:
	$(DC_TEST) exec devafora php artisan migrate --env=testing

db-seed:
	$(DC) exec devafora php artisan db:seed

db-rollback:
	$(DC) exec devafora php artisan migrate:rollback

db-reset:
	make db-rollback
	make db-migrate
	make db-seed

# Restore a mysqldump file into the docker MySQL (devafora-db), keeping the file:
#   make db-restore storage/app/private/backups/2026-12-13-forge/devafora-mysql.sql
# CREATE DATABASE/USE lines are dropped so the dump lands in the local database.
db-restore:
	@test -f "$(word 2,$(MAKECMDGOALS))" || { echo "Usage: make db-restore path/to/dump.sql"; exit 1; }
	sed -e '/^CREATE DATABASE/d' -e '/^USE /d' "$(word 2,$(MAKECMDGOALS))" | $(DC) exec -T devafora-db sh -c 'mysql -uroot -p"$$MYSQL_ROOT_PASSWORD" "$$MYSQL_DATABASE"'
	$(DC) exec devafora php artisan migrate --force

horizon:
	$(DC) exec devafora php artisan horizon

clear:
	$(DC) exec devafora php artisan cache:clear
	$(DC) exec devafora php artisan view:clear
	$(DC) exec devafora php artisan route:clear
	$(DC) exec devafora php artisan config:clear
	$(DC) exec devafora php artisan optimize:clear

vite:
	$(DC) exec devafora-nodejs npm run dev

logs:
	$(DC) logs -f -n 10

log:
	$(DC) exec devafora tail -f storage/logs/laravel.log -n 0
