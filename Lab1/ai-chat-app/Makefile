.PHONY: help install dev build serve migrate fresh tinker test

help:
	@echo "Available commands:"
	@echo "  make install    - Install all dependencies"
	@echo "  make dev        - Start development server with hot reload"
	@echo "  make build      - Build assets for production"
	@echo "  make serve      - Start Laravel development server"
	@echo "  make migrate    - Run database migrations"
	@echo "  make fresh      - Fresh migration (destructive!)"
	@echo "  make tinker     - Open Laravel tinker shell"
	@echo "  make test       - Run tests"
	@echo "  make clean      - Clean cache and logs"

install:
	composer install
	npm install

dev:
	npm run dev

build:
	npm run build

serve:
	php artisan serve

migrate:
	php artisan migrate

fresh:
	php artisan migrate:fresh

tinker:
	php artisan tinker

test:
	php artisan test

clean:
	php artisan cache:clear
	php artisan config:clear
	rm -rf storage/logs/*.log

setup:
	cp .env.example .env
	php artisan key:generate
	touch database/database.sqlite
	php artisan migrate
	npm install
	npm run build
	@echo "Setup complete! Run 'make serve' and 'make dev' to start."
