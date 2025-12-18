DC_DEV = docker compose -f docker-compose.yml -f docker-compose.dev.yml

up: do-up

down:
	$(DC_DEV) down --remove-orphans

do-up:
	$(DC_DEV) up -d --remove-orphans

sh:
	$(DC_DEV) exec php bash

fixtures:
	$(DC_DEV) exec php php bin/console doctrine:fixtures:load
