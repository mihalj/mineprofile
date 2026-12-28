# MineMC

A PHP site for Minecraft player profiles, in the style of NameMC. Names, skins and heads come from Mojang and mc-heads.net. Activity sections from remainthankful.com/u/serpuline are kept (friends, recently saw, performed).

## Run

Needs PHP 7.4 or newer, with the curl extension (or allow_url_fopen) for Mojang lookups.

    php -S 127.0.0.1:8000 router.php

Then open http://127.0.0.1:8000/index.php

On FastPanel or any host, put the files in the site folder and open index.php. All links use `index.php?p=...`, so it works in the root and in any subfolder.

## Routes

- `index.php` - home: search, player list, create account.
- `index.php?p=search&q=name` - search. Works for local names and Mojang names.
- `index.php?p=u&name=serpuline` - profile.
- `index.php?p=api-skin` - skin upload endpoint (POST).

## Mojang API

- Name to UUID: `api.minecraftservices.com/minecraft/profile/lookup/name/{name}` (fallback `api.mojang.com/users/profiles/minecraft/{name}`).
- UUID to skin and cape: `sessionserver.mojang.com/session/minecraft/profile/{uuid}`, decode the base64 textures.
- Results are cached in `data/cache/` for 30 minutes.
- Any Java player name opens a profile, even without a local account. Uploaded skins take priority over the Mojang skin.

## mc-heads.net

- Heads are shown with `https://mc-heads.net/avatar/{name}/{size}` and bodies with `/body/{name}/{size}`.
- Profile has a Player Head panel with the head, the body, and copy buttons for the image URLs.

## Drag and drop skin

Drop a skin PNG on the dashed box under the 3D viewer. The file must be 64x64 or 64x32 and at most 128 KB. PHP checks the file again and saves it to `data/skins/`.

## Data and permissions

- `data/accounts.json` holds the accounts. `data/.htaccess` blocks it on Apache.
- `data/skins/` holds uploaded skins.
- `data/cache/` holds Mojang lookup cache.
- `data/` must be writable by PHP.

The UUID of a player without a Mojang account is made from the name (md5), so it is stable but not a real UUID.

## Limits

This is a demo. There is no login, so anyone can upload a skin to any account. Add login before real use. It is not connected to Mojang or Microsoft.
