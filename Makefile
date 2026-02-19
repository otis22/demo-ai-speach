# Локальный запуск тестов: поднимает окружение (app + Selenium Chrome) и запускает тесты в контейнере.
# Образ test-runner: PHP, composer, расширения (Dockerfile.test). В CI тесты через composer — .gitlab-ci.yml.

COMPOSE = docker compose -f docker-compose.yml -f docker-compose.test-local.yml
NETWORK = demo-ai-speach_default
SELENIUM_URL = http://selenium:4444/wd/hub
TEST_IMAGE = demo-ai-speach-test-runner
TEST_CMD = composer install --no-progress --no-interaction --ignore-platform-reqs && composer run smoke && composer run e2e

.PHONY: test smoke e2e up wait test-run down build-test

build-test:
	docker build -f Dockerfile.test -t $(TEST_IMAGE) .

test: build-test up wait test-run

up:
	$(COMPOSE) up -d

wait:
	@echo "Waiting for app and Selenium..."
	@for i in $$(seq 1 90); do \
		docker run --rm --network $(NETWORK) curlimages/curl:latest curl -sf -o /dev/null http://nginx/ && \
		docker run --rm --network $(NETWORK) curlimages/curl:latest curl -sf -o /dev/null http://selenium:4444/status && break; \
		sleep 2; \
	done

test-run:
	docker run --rm --network $(NETWORK) \
		-v "$$(pwd)":/app -w /app \
		-e BASE_URL=http://nginx \
		-e SELENOID_URL=$(SELENIUM_URL) \
		$(TEST_IMAGE) sh -c "$(TEST_CMD)"

smoke: build-test up wait
	docker run --rm --network $(NETWORK) \
		-v "$$(pwd)":/app -w /app \
		-e BASE_URL=http://nginx \
		-e SELENOID_URL=$(SELENIUM_URL) \
		$(TEST_IMAGE) sh -c "composer install --no-progress --no-interaction --ignore-platform-reqs && composer run smoke"

e2e: build-test up wait
	docker run --rm --network $(NETWORK) \
		-v "$$(pwd)":/app -w /app \
		-e BASE_URL=http://nginx \
		-e SELENOID_URL=$(SELENIUM_URL) \
		$(TEST_IMAGE) sh -c "composer install --no-progress --no-interaction --ignore-platform-reqs && composer run e2e"

down:
	$(COMPOSE) down -v
