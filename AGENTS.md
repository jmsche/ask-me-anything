# AGENTS.md

Instructions for AI agents working in this repository.

## Database migrations

- Create database migrations by running `symfony console doctrine:migrations:diff`
- Remove the default comments
- Fill the description

## Commands

- Run Symfony commands with `symfony console ...` (not `php bin/console ...`).
- Run PHP commands with `symfony php ...` (not `php ...`).
- Run Composer with `symfony composer ...` (not `composer ...`).
- Run `symfony server:status` if you need to check the website in a browser, it will tell if the server is running and a URL to access it.

## Testing

- Run tests with `symfony php vendor/bin/phpunit ...` (not `php bin/phpunit ...`).
- There's no need to set `APP_ENV=test` when running tests.
- When adding tests or fixing existing tests, if you need to run the entire test suite, ask the user.

## Updating the project

When the user asks you to update the project:

- Run `symfony composer update`
- Check the latest version of Biome
- If needed, update it in both `biome.json` and `config/packages/kocal_biome_js.yaml`
- Run linting and tests using `task ci`
- Update recipes using `symfony composer recipes:update`
- If Symfony is updated, name the commit `Upgrade Symfony to [SfVersion] & other vendors`,
  where `[SfVersion]` is the new Symfony version (e.g. `8.1.0`), even if it is a new patch version
- Run `npx actions-up` to update GitHub Actions if necessary
- Merge all update commits together
