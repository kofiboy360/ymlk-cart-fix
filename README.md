# YMLK Cart Fix

Stops items disappearing from the WooCommerce cart when several add-to-cart requests happen at once: each shopper's cart changes are processed one at a time.

Developed by [YMLK Technologies](https://ymlktechnologies.com).

## Install

Download the latest zip from `dist/` and upload it in **WordPress → Plugins → Add New → Upload Plugin**.

## Automatic updates

Every site with this plugin reads `update.json` from this public repository and shows new versions on its Plugins page like any other update.

## Releasing a new version

1. Change the code in `ymlk-cart-fix/` and raise the version in the plugin header and in the `init()` call.
2. Build `dist/ymlk-cart-fix-<version>.zip` (the zip contains the `ymlk-cart-fix/` folder).
3. Update `update.json` and push to `main`.
