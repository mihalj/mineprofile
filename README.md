# MineProfile

A small PHP site for Minecraft account profiles. The page at `/u/username` copies the layout of remainthankful.com/u/serpuline: name, role, join date, country, social links, badges, friends and recent activity. Skin upload works by drag and drop, like NameMC.

## Run

Needs PHP 7.4 or newer.

    php -S 127.0.0.1:8000 router.php

Open http://127.0.0.1:8000/u/serpuline

On Apache, put the folder in the web root. The `.htaccess` file sends `/u/name` to `index.php`.

## Features

- Home page: search players, list players, create an account.
- Profile page: skin preview with front and back, badges, friends, activity.
- Drag and drop a skin PNG (64x64 or 64x32, max 128 KB) on the dashed box. The server checks the file and saves it to `data/skins/`.

## Data

- `data/accounts.json` holds the accounts.
- `data/skins/` holds uploaded skins.
- The web server needs write access to `data/`.

## Limits

This is a demo. There is no login, so anyone can upload a skin to any account. Add login before you put it online for real users.

It is not connected to Mojang or Microsoft.
