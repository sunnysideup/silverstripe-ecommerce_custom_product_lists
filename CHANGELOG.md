# Changelog

## [Unreleased] — from 47fdd60 to ac0218f (2026-11-29)

### Added
- **Public custom list pages.** A new "Product Custom Lists Page" type (only one can exist) displays a custom list to site visitors. Lists can be marked "Publicly available" and get their own URL segment, editable in the CMS. Visitors can search within a list.
- **Change history for each list.** Every list now keeps a read-only log of what was done to it (products added or removed, categories or lists applied, restrictions applied, manual codes). Repeating the same change updates the existing entry rather than adding a duplicate. History is deleted along with the list.
- **"Must also be in" rules for custom lists.** A list can now be restricted to products that are also in selected categories or in other custom lists. Each rule has a "keep applying on every save" option, otherwise it is applied once.
- **Usage and "recently edited" information.** Lists show whether they are used anywhere and where, and whether they were edited in the last 6 months. These appear in the list columns and on a new Usage tab.
- **CSV export with a meaningful filename.** The "Products to be shown" grid exports a CSV named after the list and the date and time.
- A custom icon for the new page type.

### Changed
- **Redesigned CMS editing for custom lists.** The fields are organised into "Add Products", "Must also be present in", "Remove Products", "Usage" and "History" tabs. Categories and lists are chosen using grids with search, and products to remove are picked from the list's current products. Labels and help text are clearer.
- Lists can only be deleted if they are not locked, not used elsewhere and not edited recently. Previously, deletion followed the product category permissions.
- Adding products from categories or other lists is now handled in one consistent process, which also de-duplicates codes. Blank or empty codes are cleaned out. An empty list now matches no products, where it could previously match products with blank codes.
- The list title is no longer force-made unique or changed automatically on save. Uniqueness is now handled by a shared trait from the ecommerce module.
- Search and filters on custom list actions now use title, started, stopped and list titles.
- Added type declarations to config and method signatures.
- `composer.json` now requires `sunnysideup/ecommerce` at `5.x-dev` instead of `*`, and exposes `app/client/images`.

### Fixed
- The "add from codes" link no longer prints raw debug output of the codes. It also no longer passes the input through SQL escaping.
- Fixed an InjectorNotFoundException (per the commit log).
- Fixed an issue with creating custom lists (per the commit log).

### Security
- Creating a list via the "add from codes" link now requires a valid security token (CSRF protection). Links without one show a confirmation form that submits the token. Non-string or empty input is rejected.

### Dependencies
- `sunnysideup/ecommerce`: constraint changed from `*` to `5.x-dev`. No lock file delta was supplied.

### ⚠️ Review carefully
- **Database changes:** `CustomProductList` gets new columns (`URLSegment`, `PubliclyAvailable`, `KeepRemovingFromCategories`, `KeepRemovingFromMustAlsoBeInCustomProductLists`). It also gets a **unique index on `URLSegment`**, a new many-many table for "must also be in" lists, and a new `CustomProductListChange` table. Run `dev/build`. Existing rows start with empty URL segments, which are filled in on save. The unique index could fail or conflict if many rows are blank, so check before deploying.
- **Behaviour change on save:** lists with "must also be in" rules remove products that don't match. This is data-destructive for the list's code string. Rules not marked "keep" are cleared after being applied once.
- **Permissions:** the delete rules for custom lists have changed and are stricter.
- **Security flow:** the "add from codes" link now needs a CSRF token or a confirmation click. Any bookmarks or integrations that relied on creating lists via a plain GET request will now show a form instead.
- **Public exposure:** the new page serves list contents to the public for lists with PubliclyAvailable set. Check which lists are flagged.
- **Removed behaviour:** the automatic title-uniqueness logic, plus the `addProductsFromCategories` and `addProductsFromOtherLists` methods, are removed. Their protected methods are replaced by `syncProductsFromRelations`.
- **Dependency:** `sunnysideup/ecommerce` is pinned to the `5.x-dev` development branch, which is unstable.
