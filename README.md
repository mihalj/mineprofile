# MineMC

A PHP site for Minecraft player profiles, in the style of NameMC. It keeps the activity sections from remainthankful.com/u/serpuline (friends, recently saw, performed).

## Run

Needs PHP 7.4 or newer.

    php -S 127.0.0.1:8000 router.php

Open http://127.0.0.1:8000/u/serpuline

On Apache or FastPanel, put the files in the site root. The `.htaccess` file sends `/u/name` and `/search` to `index.php`.

## Pages

- `/` home: search box, player list, create account form.
- `/search?q=name` search results. If the name exists, it opens the profile.
- `/u/name` profile: 3D skin viewer (spin and drag to turn), Download Skin, UUID with copy, Views, Name History table, Information, Friends, Badges, Recently saw, Performed.

## Drag and drop skin

Drop a skin PNG on the dashed box under the viewer. The file must be 64x64 or 64x32 and at most 128 KB. PHP checks the file again and saves it to `data/skins/`.

## Data

- `data/accounts.json` holds the accounts.
- `data/skins/` holds uploaded skins. It must be writable by PHP.

The UUID is made from the name (md5), so it is stable but not a real Mojang UUID.

## Limits

This is a demo. There is no login, so anyone can upload a skin to any account. Add login before real use. It is not connected to Mojang or Microsoft.
