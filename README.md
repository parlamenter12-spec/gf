# Project Workflow

This project is now tracked with Git and uses a simple development workflow.

## Git setup

- `git config --global user.name "Your Name"`
- `git config --global user.email "you@example.com"`

You already have a local identity configured for this repository.

## Branch strategy

- `main` — stable production-ready code
- `dev` — active development and feature work

Commit often. Keep changes small and review before merging.

## Environment variables

Do not commit real secrets.

1. Copy `.env.example` to `.env`
2. Fill in the real values
3. Keep `.env` local only

The repository already ignores `.env` and other local files.

## Recommended workflow

1. Edit code in VS Code
2. `git add .`
3. `git commit -m "Describe your change"`
4. `git push` to remote when configured

## Next steps

- Add a remote repository: `git remote add origin <url>`
- Use `dev` for changes and merge to `main` when stable
- Do not edit production files directly
- Consider using VS Code Remote SSH for server work
