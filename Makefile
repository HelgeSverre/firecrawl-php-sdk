# Color definitions
COLOR_RESET   = \033[0m
COLOR_GREEN   = \033[32m
COLOR_YELLOW  = \033[33m
COLOR_BLUE    = \033[34m
COLOR_CYAN    = \033[36m

.PHONY: help build test coverage type-coverage clean analyse

help:
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  $(COLOR_CYAN)%-20s$(COLOR_RESET) %s\n", $$1, $$2}' $(MAKEFILE_LIST)

build: ## Build Docker image
	@echo "$(COLOR_BLUE)Building Docker image...$(COLOR_RESET)"
	@docker-compose build

test: ## Run tests in Docker
	@echo "$(COLOR_BLUE)Running tests in Docker...$(COLOR_RESET)"
	@docker-compose run --rm runner

coverage: ## Run tests with coverage report (HTML + text)
	@echo "$(COLOR_BLUE)Running tests with coverage report...$(COLOR_RESET)"
	@docker-compose run --rm runner composer coverage
	@echo "$(COLOR_GREEN)Coverage report generated:$(COLOR_RESET)"
	@echo "  $(COLOR_CYAN)HTML:$(COLOR_RESET) coverage/index.html"
	@echo "  $(COLOR_CYAN)Text:$(COLOR_RESET) coverage/coverage.txt"

type-coverage: ## Run type coverage analysis
	@echo "$(COLOR_BLUE)Running type coverage analysis...$(COLOR_RESET)"
	@docker-compose run --rm runner composer type-coverage

clean: ## Clean up Docker containers, coverage, and cache files
	@echo "$(COLOR_YELLOW)Cleaning up Docker containers, coverage, and cache files...$(COLOR_RESET)"
	@docker-compose down -v
	@rm -rf coverage/ .phpunit.cache .pest/
	@echo "$(COLOR_GREEN)Cleanup complete!$(COLOR_RESET)"

analyse: ## Run static analysis
	@echo "$(COLOR_BLUE)Running static analysis...$(COLOR_RESET)"
	@docker-compose run --rm runner composer analyse

